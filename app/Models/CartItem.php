<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    protected $fillable = [
        'cart_id',
        'product_id',
        'inventory_id',
        'quantity',
        'price_at_addition',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'price_at_addition' => 'decimal:2',
    ];

    protected $appends = ['subtotal', 'tax_amount', 'total', 'inventory_display_name'];

    /**
     * Get the cart that owns the cart item.
     */
    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
    }

    /**
     * Get the product.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the inventory option.
     */
    public function inventory(): BelongsTo
    {
        return $this->belongsTo(ProductInventory::class, 'inventory_id');
    }

    /**
     * Calculate line item subtotal.
     * Note: price_at_addition contains the base price (before tax)
     */
    public function getSubtotalAttribute(): float
    {
        return round($this->quantity * $this->price_at_addition, 2);
    }

    /**
     * Calculate tax for this item.
     */
    public function getTaxAmountAttribute(): float
    {
        $taxRate = $this->inventory->tax_rate ?? 0;
        return round(($this->subtotal * $taxRate) / 100, 2);
    }

    /**
     * Calculate total (subtotal + tax).
     */
    public function getTotalAttribute(): float
    {
        return round($this->subtotal + $this->tax_amount, 2);
    }

    /**
     * Check if item is in stock.
     */
    public function isInStock(): bool
    {
        return $this->inventory && $this->inventory->available_quantity >= $this->quantity;
    }

    /**
     * Update quantity with validation.
     */
    public function updateQuantity(int $quantity): bool
    {
        // Validate against available stock
        if ($this->inventory && $quantity > $this->inventory->available_quantity) {
            return false;
        }

        // Validate against min order quantity
        if ($this->product->minimum_order && $quantity < $this->product->minimum_order) {
            return false;
        }

        $this->quantity = $quantity;
        return $this->save();
    }

    /**
     * Get display name for the inventory option.
     */
    public function getInventoryDisplayNameAttribute(): string
    {
        if (!$this->inventory) {
            return 'N/A';
        }

        $parts = [];

        if ($this->inventory->consignment) {
            $parts[] = $this->inventory->consignment->consignment_name;
        }

        if ($this->inventory->net_weight) {
            $parts[] = $this->inventory->net_weight . ' ' . ($this->inventory->uom ?? 'kg');
        } elseif ($this->inventory->uom) {
            $parts[] = $this->inventory->uom;
        }

        return !empty($parts) ? implode(' • ', $parts) : 'Standard';
    }

    /**
     * Scope: With full product and inventory details.
     */
    public function scopeWithDetails($query)
    {
        return $query->with([
            'product',
            'product.trader',
            'inventory',
            'inventory.consignment'
        ]);
    }
}
