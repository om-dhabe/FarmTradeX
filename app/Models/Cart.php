<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Cart extends Model
{
    protected $fillable = [
        'user_id',
        'session_id',
        'merged_at',
        'expires_at',
    ];

    protected $casts = [
        'merged_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    /**
     * Get the trader that owns the cart.
     */
    public function trader(): BelongsTo
    {
        return $this->belongsTo(Trader::class, 'user_id');
    }

    /**
     * Get the user that owns the cart. (deprecated - use trader instead)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(Trader::class, 'user_id');
    }

    /**
     * Get the cart items.
     */
    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * Get cart items grouped by trader.
     */
    public function itemsGroupedByTrader()
    {
        return $this->items()
            ->with(['product.trader', 'inventory.consignment'])
            ->get()
            ->groupBy(function ($item) {
                return $item->product->trader_id;
            });
    }

    /**
     * Find or create cart for authenticated user.
     */
    public static function findOrCreateForUser(int $userId): self
    {
        return self::firstOrCreate(
            ['user_id' => $userId],
            ['expires_at' => null] // User carts don't expire
        );
    }

    /**
     * Find or create cart by session ID.
     */
    public static function findOrCreateBySession(string $sessionId): self
    {
        return self::firstOrCreate(
            ['session_id' => $sessionId, 'user_id' => null],
            ['expires_at' => Carbon::now()->addDays(30)]
        );
    }

    /**
     * Merge guest cart into user cart.
     */
    public function mergeInto(self $targetCart): bool
    {
        DB::beginTransaction();

        try {
            foreach ($this->items as $guestItem) {
                // Check if item already exists in target cart
                $existingItem = $targetCart->items()
                    ->where('inventory_id', $guestItem->inventory_id)
                    ->first();

                if ($existingItem) {
                    // Update quantity (add guest quantity to existing)
                    $existingItem->quantity += $guestItem->quantity;
                    $existingItem->save();
                } else {
                    // Move item to target cart
                    $guestItem->cart_id = $targetCart->id;
                    $guestItem->save();
                }
            }

            // Mark this cart as merged
            $this->merged_at = Carbon::now();
            $this->save();

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Cart merge failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Calculate cart subtotal.
     */
    public function calculateSubtotal(): float
    {
        $detailedTotals = $this->calculateDetailedTotals();
        return $detailedTotals['grand_total']['subtotal'];
    }

    /**
     * Calculate tax amount (using inventory's tax rate).
     */
    public function calculateTax(): float
    {
        $detailedTotals = $this->calculateDetailedTotals();
        return $detailedTotals['grand_total']['tax'];
    }

    /**
     * Calculate total amount.
     */
    public function calculateTotal(): float
    {
        $detailedTotals = $this->calculateDetailedTotals();
        return $detailedTotals['grand_total']['total'];
    }

    /**
     * Calculate all totals and return as array.
     */
    public function calculateTotals(): array
    {
        return [
            'subtotal' => $this->calculateSubtotal(),
            'tax' => $this->calculateTax(),
            'total' => $this->calculateTotal(),
        ];
    }

    /**
     * Calculate detailed totals with breakdown for both regular and mandi formats.
     */
    public function calculateDetailedTotals(): array
    {
        $itemsGrouped = $this->items->groupBy(function ($item) {
            return $item->product->format_type ?? 'regular';
        });

        $breakdown = [
            'regular' => [
                'subtotal' => 0,
                'freight' => 0,
                'insurance' => 0,
                'misc_charges' => 0,
                'discount' => 0,
                'tax' => 0,
                'total' => 0,
            ],
            'mandi' => [
                'subtotal' => 0,
                'sorting_charges' => 0,
                'packing_charges' => 0,
                'handling_charges' => 0,
                'loading_charges' => 0,
                'mandi_tax' => 0,
                'primary_commission' => 0,
                'secondary_commission' => 0,
                'discount' => 0,
                'tax' => 0,
                'total' => 0,
            ],
            'grand_total' => [
                'subtotal' => 0,
                'additional_charges' => 0,
                'discount' => 0,
                'tax' => 0,
                'total' => 0,
            ]
        ];

        // Calculate regular format items
        if (isset($itemsGrouped['regular'])) {
            foreach ($itemsGrouped['regular'] as $item) {
                $inventory = $item->inventory;
                $quantity = $item->quantity;
                
                $itemSubtotal = ($inventory->sub_total ?? $inventory->price_per_uom ?? 0) * $quantity;
                $itemFreight = ($inventory->freight ?? 0) * $quantity;
                $itemInsurance = ($inventory->insurance ?? 0) * $quantity;
                $itemMisc = ($inventory->misc_charges ?? 0) * $quantity;
                $itemDiscount = ($inventory->discount ?? 0) * $quantity;
                $itemTax = $this->calculateItemTax($item);

                $breakdown['regular']['subtotal'] += $itemSubtotal;
                $breakdown['regular']['freight'] += $itemFreight;
                $breakdown['regular']['insurance'] += $itemInsurance;
                $breakdown['regular']['misc_charges'] += $itemMisc;
                $breakdown['regular']['discount'] += $itemDiscount;
                $breakdown['regular']['tax'] += $itemTax;
            }
            
            $breakdown['regular']['total'] = $breakdown['regular']['subtotal'] 
                + $breakdown['regular']['freight'] 
                + $breakdown['regular']['insurance'] 
                + $breakdown['regular']['misc_charges'] 
                - $breakdown['regular']['discount'] 
                + $breakdown['regular']['tax'];
        }

        // Calculate mandi format items
        if (isset($itemsGrouped['mandi'])) {
            foreach ($itemsGrouped['mandi'] as $item) {
                $inventory = $item->inventory;
                $quantity = $item->quantity;
                
                $itemSubtotal = ($inventory->sub_total ?? $inventory->price_per_uom ?? 0) * $quantity;
                $itemSorting = ($inventory->sorting_charges ?? 0) * $quantity;
                $itemPacking = ($inventory->packing_charges ?? 0) * $quantity;
                $itemHandling = ($inventory->handling_charges ?? 0) * $quantity;
                $itemLoading = ($inventory->loading_charges ?? 0) * $quantity;
                $itemMandiTax = ($inventory->mandi_tax ?? 0) * $quantity;
                $itemPrimaryComm = ($inventory->primary_commission ?? 0) * $quantity;
                $itemSecondaryComm = ($inventory->secondary_commission ?? 0) * $quantity;
                $itemDiscount = ($inventory->discount ?? 0) * $quantity;
                $itemTax = $this->calculateItemTax($item);

                $breakdown['mandi']['subtotal'] += $itemSubtotal;
                $breakdown['mandi']['sorting_charges'] += $itemSorting;
                $breakdown['mandi']['packing_charges'] += $itemPacking;
                $breakdown['mandi']['handling_charges'] += $itemHandling;
                $breakdown['mandi']['loading_charges'] += $itemLoading;
                $breakdown['mandi']['mandi_tax'] += $itemMandiTax;
                $breakdown['mandi']['primary_commission'] += $itemPrimaryComm;
                $breakdown['mandi']['secondary_commission'] += $itemSecondaryComm;
                $breakdown['mandi']['discount'] += $itemDiscount;
                $breakdown['mandi']['tax'] += $itemTax;
            }
            
            $breakdown['mandi']['total'] = $breakdown['mandi']['subtotal'] 
                + $breakdown['mandi']['sorting_charges'] 
                + $breakdown['mandi']['packing_charges'] 
                + $breakdown['mandi']['handling_charges'] 
                + $breakdown['mandi']['loading_charges'] 
                + $breakdown['mandi']['mandi_tax'] 
                + $breakdown['mandi']['primary_commission'] 
                + $breakdown['mandi']['secondary_commission'] 
                - $breakdown['mandi']['discount'] 
                + $breakdown['mandi']['tax'];
        }

        // Calculate grand totals
        $breakdown['grand_total']['subtotal'] = $breakdown['regular']['subtotal'] + $breakdown['mandi']['subtotal'];
        $breakdown['grand_total']['additional_charges'] = 
            ($breakdown['regular']['freight'] + $breakdown['regular']['insurance'] + $breakdown['regular']['misc_charges']) +
            ($breakdown['mandi']['sorting_charges'] + $breakdown['mandi']['packing_charges'] + $breakdown['mandi']['handling_charges'] + 
             $breakdown['mandi']['loading_charges'] + $breakdown['mandi']['mandi_tax'] + $breakdown['mandi']['primary_commission'] + 
             $breakdown['mandi']['secondary_commission']);
        $breakdown['grand_total']['discount'] = $breakdown['regular']['discount'] + $breakdown['mandi']['discount'];
        $breakdown['grand_total']['tax'] = $breakdown['regular']['tax'] + $breakdown['mandi']['tax'];
        $breakdown['grand_total']['total'] = $breakdown['regular']['total'] + $breakdown['mandi']['total'];

        return $breakdown;
    }

    /**
     * Calculate tax for a specific cart item.
     */
    private function calculateItemTax(CartItem $item): float
    {
        $inventory = $item->inventory;
        $quantity = $item->quantity;
        
        // Use the base price (before additional charges) for tax calculation
        $basePrice = $inventory->price_per_uom ?? 0;
        $taxableAmount = $basePrice * $quantity;
        
        $taxRate = $inventory->tax_rate ?? 0;
        return round(($taxableAmount * $taxRate) / 100, 2);
    }

    /**
     * Get total items count.
     */
    public function getTotalItemsCount(): int
    {
        return $this->items->sum('quantity');
    }

    /**
     * Check if cart is expired.
     */
    public function isExpired(): bool
    {
        if (!$this->expires_at) {
            return false; // User carts don't expire
        }

        return Carbon::now()->greaterThan($this->expires_at);
    }

    /**
     * Check if cart is empty.
     */
    public function isEmpty(): bool
    {
        return $this->items()->count() === 0;
    }

    /**
     * Clear all items from cart.
     */
    public function clear(): bool
    {
        return $this->items()->delete() > 0;
    }

    /**
     * Validate stock availability for all items.
     */
    public function validateStock(): array
    {
        $errors = [];

        foreach ($this->items as $item) {
            $inventory = $item->inventory;

            if (!$inventory) {
                $errors[] = "Product '{$item->product->product_name}' inventory not found.";
                continue;
            }

            if ($inventory->available_quantity < $item->quantity) {
                $errors[] = "'{$item->product->product_name}' has only {$inventory->available_quantity} units available, but you have {$item->quantity} in cart.";
            }

            // Check min order quantity
            if ($item->product->minimum_order && $item->quantity < $item->product->minimum_order) {
                $errors[] = "'{$item->product->product_name}' requires minimum order of {$item->product->minimum_order} units.";
            }
        }

        return $errors;
    }

    /**
     * Get unique trader IDs from cart items.
     */
    public function getTraderIds(): array
    {
        return $this->items()
            ->with('product')
            ->get()
            ->pluck('product.trader_id')
            ->unique()
            ->values()
            ->toArray();
    }

    /**
     * Cleanup expired guest carts (call via scheduler).
     */
    public static function cleanupExpired(): int
    {
        return self::where('expires_at', '<', Carbon::now())
            ->whereNotNull('session_id')
            ->delete();
    }

    /**
     * Scope: Active carts (not merged, not expired).
     */
    public function scopeActive($query)
    {
        return $query->whereNull('merged_at')
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', Carbon::now());
            });
    }

    /**
     * Scope: Guest carts.
     */
    public function scopeGuest($query)
    {
        return $query->whereNull('user_id')->whereNotNull('session_id');
    }

    /**
     * Scope: User carts.
     */
    public function scopeUser($query)
    {
        return $query->whereNotNull('user_id');
    }
}
