<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class ProductInventory extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'product_inventory';

    protected $fillable = [
        'product_id',
        'consignment_id',
        'consignment_ids',
        'consignment_quantity_id',
        'package_type_id',
        'package_description',
        'custom_quantity',
        'custom_quantity_label',
        'available_quantity',
        'reserved_quantity',
        'sold_quantity',
        'min_stock_alert',
        'net_weight',
        'uom',
        'uoms',
        'format_type',
        // Pricing & Tax (moved from products table)
        'price_per_uom',
        'tax_rate',
        'applicable_tax',
        // Order quantity constraints (moved from products table)
        'min_order_quantity',
        'max_order_quantity',
        // Stock tracking controls (moved from products table)
        'track_inventory',
        'auto_disable_on_zero',
        // Regular format fields
        'sub_total',
        'gross_value',
        'gst_percentage',
        'gst_amount',
        'freight',
        'insurance',
        'misc_charges',
        'total',
        'discount',
        'net_amount',
        // Mandi format fields
        'sorting_charges',
        'packing_charges',
        'handling_charges',
        'loading_charges',
        'mandi_tax',
        'primary_commission',
        'secondary_commission',
        // Cost tracking
        'cost_per_uom',
        'final_price',
        'is_in_stock',
        'restocked_at',
        'stock_notes',
        // Validity & Status
        'valid_from',
        'valid_until',
        'status', // active, inactive, expired
    ];

    protected $casts = [
        'available_quantity' => 'decimal:2',
        'reserved_quantity' => 'integer',
        'sold_quantity' => 'integer',
        'min_stock_alert' => 'integer',
        'net_weight' => 'decimal:2',
        'custom_quantity' => 'decimal:2',
        'consignment_ids' => 'array',
        'uoms' => 'array',
        // Pricing & Tax
        'price_per_uom' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'applicable_tax' => 'decimal:2',
        // Order constraints
        'min_order_quantity' => 'decimal:2',
        'max_order_quantity' => 'decimal:2',
        // Stock tracking
        'track_inventory' => 'boolean',
        'auto_disable_on_zero' => 'boolean',
        // Regular format fields
        'sub_total' => 'decimal:2',
        'gross_value' => 'decimal:2',
        'gst_percentage' => 'decimal:2',
        'gst_amount' => 'decimal:2',
        'freight' => 'decimal:2',
        'insurance' => 'decimal:2',
        'misc_charges' => 'decimal:2',
        'total' => 'decimal:2',
        'discount' => 'decimal:2',
        'net_amount' => 'decimal:2',
        // Mandi format fields
        'sorting_charges' => 'decimal:2',
        'packing_charges' => 'decimal:2',
        'handling_charges' => 'decimal:2',
        'loading_charges' => 'decimal:2',
        'mandi_tax' => 'decimal:2',
        'primary_commission' => 'decimal:2',
        'secondary_commission' => 'decimal:2',
        // Cost tracking
        'cost_per_uom' => 'decimal:2',
        'final_price' => 'decimal:2',
        'is_in_stock' => 'boolean',
        'restocked_at' => 'date',
        'valid_from' => 'datetime',
        'valid_until' => 'datetime',
    ];

    /**
     * Check if stock is available (without reserving).
     */
    public function hasStock(float $quantity): bool
    {
        return ($this->available_quantity - $this->reserved_quantity) >= $quantity;
    }

    /**
     * Get the consignment (package type).
     */
    public function consignment()
    {
        return $this->belongsTo(Consignment::class);
    }

    /**
     * Get the consignment quantity.
     */
    public function consignmentQuantity()
    {
        return $this->belongsTo(ConsignmentQuantity::class);
    }

    /**
     * Get the product.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Calculate final price for regular format.
     */
    public function calculateRegularPrice(): float
    {
        $subtotal = (float) $this->sub_total;
        $gst = (float) $this->gst_amount;
        $freight = (float) $this->freight;
        $insurance = (float) $this->insurance;
        $misc = (float) $this->misc_charges;
        $discount = (float) $this->discount;

        // Gross value = subtotal + freight + insurance + misc
        $grossValue = $subtotal + $freight + $insurance + $misc;

        // Total = gross value + GST
        $total = $grossValue + $gst;

        // Net amount = total - discount
        $netAmount = $total - $discount;

        return round($netAmount, 2);
    }

    /**
     * Calculate final price for mandi format.
     */
    public function calculateMandiPrice(): float
    {
        $subtotal = (float) $this->sub_total;
        $gst = (float) $this->gst_amount;
        $discount = (float) $this->discount;

        $sorting = (float) $this->sorting_charges;
        $packing = (float) $this->packing_charges;
        $handling = (float) $this->handling_charges;
        $loading = (float) $this->loading_charges;
        $mandiTax = (float) $this->mandi_tax;
        $primaryCommission = (float) $this->primary_commission;
        $secondaryCommission = (float) $this->secondary_commission;

        // Total = subtotal + gst + mandi charges
        $total = $subtotal + $gst + $sorting + $packing + $handling + $loading +
            $mandiTax + $primaryCommission + $secondaryCommission;

        // Net amount = total - discount
        return round($total - $discount, 2);
    }

    /**
     * Calculate and update final price based on product format.
     */
    public function isRegularFormat(): bool
    {
        return $this->format_type === 'regular';
    }

    public function isMandiFormat(): bool
    {
        return $this->format_type === 'mandi';
    }

    /**
     * Calculate and update final price based on product format.
     */
    public function updateFinalPrice(): void
    {
        if ($this->isRegularFormat()) {
            $this->final_price = $this->calculateRegularPrice();
        } elseif ($this->isMandiFormat()) {
            $this->final_price = $this->calculateMandiPrice();
        } else {
            // Default to product format or regular if not set
            if ($this->product && $this->product->format_type === 'mandi') {
                $this->final_price = $this->calculateMandiPrice();
            } else {
                $this->final_price = $this->calculateRegularPrice();
            }
        }
        $this->save();
    }

    /**
     * Get the net payable amount (base price including charges but BEFORE tax).
     * This is used as the unit price in cart, and tax is calculated separately.
     * For regular format: includes freight, insurance, misc charges, minus discount
     * For mandi format: includes all mandi charges
     */
    public function getNetPayableAmountAttribute(): float
    {
        // If we have explicit pricing fields set (regular format)
        if ($this->sub_total) {
            $subtotal = (float) $this->sub_total;
            $freight = (float) $this->freight;
            $insurance = (float) $this->insurance;
            $misc = (float) $this->misc_charges;
            $discount = (float) $this->discount;

            // Base amount = subtotal + freight + insurance + misc - discount
            // (GST/tax will be calculated separately in cart)
            return round($subtotal + $freight + $insurance + $misc - $discount, 2);
        }

        // If we have final_price calculated, use it
        if ($this->final_price && $this->final_price > 0) {
            return (float) $this->final_price;
        }

        // If we have net_amount set, use it
        if ($this->net_amount && $this->net_amount > 0) {
            return (float) $this->net_amount;
        }

        // Fallback to price_per_uom (base price before tax)
        return (float) ($this->price_per_uom ?? 0);
    }

    /**
     * Scope to filter by in-stock items.
     */
    public function scopeInStock($query)
    {
        return $query->where('is_in_stock', true)->where('available_quantity', '>', 0);
    }

    /**
     * Scope to filter by low stock items.
     */
    public function scopeLowStock($query)
    {
        return $query->whereRaw('available_quantity <= min_stock_alert');
    }

    /**
     * Check if order quantity is valid.
     */
    public function isValidOrderQuantity(float $quantity): bool
    {
        // Check minimum
        if ($quantity < $this->min_order_quantity) {
            return false;
        }

        // Check maximum (if set)
        if ($this->max_order_quantity && $quantity > $this->max_order_quantity) {
            return false;
        }

        return true;
    }

    /**
     * Get order quantity validation message.
     */
    public function getOrderQuantityMessage(float $quantity): ?string
    {
        if ($quantity < $this->min_order_quantity) {
            return "Minimum order quantity is {$this->min_order_quantity} {$this->uom}";
        }

        if ($this->max_order_quantity && $quantity > $this->max_order_quantity) {
            return "Maximum order quantity is {$this->max_order_quantity} {$this->uom}";
        }

        return null;
    }

    /**
     * Calculate tax amount based on price and tax rate.
     */
    public function calculateTax(float $price = null): float
    {
        $basePrice = $price ?? $this->price_per_uom;
        return round(($basePrice * $this->tax_rate) / 100, 2);
    }

    /**
     * Get price including tax.
     */
    public function getPriceWithTax(float $quantity = 1): float
    {
        $subtotal = $this->price_per_uom * $quantity;
        $tax = $this->calculateTax($subtotal);
        return round($subtotal + $tax, 2);
    }

    /**
     * Check if should auto-disable when out of stock.
     */
    public function shouldAutoDisable(): bool
    {
        return $this->auto_disable_on_zero && $this->available_quantity <= 0;
    }

    /**
     * Auto-disable if conditions are met.
     */
    public function checkAndAutoDisable(): void
    {
        if ($this->shouldAutoDisable()) {
            $this->is_in_stock = false;
            $this->save();
        }
    }

    /**
     * Reserve stock for an order (with row-level locking to prevent race conditions).
     *
     * @param float $quantity
     * @return bool
     */
    public function reserveStock(float $quantity): bool
    {
        // Check if inventory tracking is enabled
        if (!$this->track_inventory) {
            return true; // Allow order without tracking
        }

        // Use database transaction with row-level locking
        return DB::transaction(function () use ($quantity) {
            // Lock the row for update (prevents concurrent modifications)
            $inventory = static::where('id', $this->id)
                ->lockForUpdate()
                ->first();

            if (!$inventory) {
                return false;
            }

            // Validate order quantity
            if (!$inventory->isValidOrderQuantity($quantity)) {
                return false;
            }

            // Check availability
            $available = $inventory->available_quantity - $inventory->reserved_quantity;
            if ($available < $quantity) {
                return false;
            }

            // Reserve the stock
            $inventory->available_quantity -= $quantity;
            $inventory->reserved_quantity += $quantity;
            $inventory->is_in_stock = $inventory->available_quantity > 0;

            // Auto-disable if configured
            $inventory->checkAndAutoDisable();

            return $inventory->save();
        });
    }

    /**
     * Release reserved stock (e.g., order cancelled).
     */
    public function releaseStock(float $quantity): bool
    {
        if (!$this->track_inventory) {
            return true;
        }

        if ($this->reserved_quantity < $quantity) {
            return false;
        }

        $this->reserved_quantity -= $quantity;
        $this->available_quantity += $quantity;
        $this->is_in_stock = true;

        return $this->save();
    }

    /**
     * Complete sale (move from reserved to sold).
     */
    public function completeSale(float $quantity): bool
    {
        if (!$this->track_inventory) {
            $this->sold_quantity += $quantity;
            return $this->save();
        }

        if ($this->reserved_quantity < $quantity) {
            return false;
        }

        $this->reserved_quantity -= $quantity;
        $this->sold_quantity += $quantity;

        return $this->save();
    }

    /**
     * Restock inventory.
     */
    public function restock(float $quantity): void
    {
        $this->available_quantity += $quantity;
        $this->is_in_stock = true;
        $this->restocked_at = now();
        $this->save();
    }

    /**
     * Get stock status label.
     */
    public function getStockStatusAttribute(): string
    {
        if (!$this->is_in_stock || $this->available_quantity <= 0) {
            return 'Out of Stock';
        }

        if ($this->available_quantity <= $this->min_stock_alert) {
            return 'Low Stock';
        }

        return 'In Stock';
    }

    /**
     * Get stock status badge class.
     */
    public function getStockBadgeAttribute(): string
    {
        if (!$this->is_in_stock || $this->available_quantity <= 0) {
            return 'danger';
        }

        if ($this->available_quantity <= $this->min_stock_alert) {
            return 'warning';
        }

        return 'success';
    }

    /**
     * Get formatted display label for inventory item.
     */
    public function getDisplayLabelAttribute(): string
    {
        $label = $this->consignment->consignment_name ?? 'Unknown';
        $quantity = $this->consignmentQuantity->quantity_label ?? '';

        return "{$label} - {$quantity}";
    }

    /**
     * Get unified quantity label (custom or predefined).
     * This accessor provides a single point to retrieve the quantity label
     * regardless of whether it's a custom or predefined quantity.
     */
    public function getQuantityLabelAttribute(): string
    {
        // If custom quantity is set, return custom label
        if ($this->custom_quantity && $this->custom_quantity_label) {
            return $this->custom_quantity_label;
        }

        // Otherwise, return predefined quantity label
        if ($this->consignmentQuantity) {
            return $this->consignmentQuantity->quantity_label ?? '';
        }

        return 'N/A';
    }

    /**
     * Check if this inventory uses custom quantity.
     */
    public function isCustomQuantity(): bool
    {
        return !empty($this->custom_quantity);
    }

    /**
     * Get the quantity type (custom or predefined).
     */
    public function getQuantityTypeAttribute(): string
    {
        return $this->isCustomQuantity() ? 'Custom' : 'Predefined';
    }

    /**
     * Boot the model and add event listeners.
     */
    protected static function boot()
    {
        parent::boot();

        // Automatically set GST rate when creating/updating inventory
        static::creating(function ($inventory) {
            $inventory->setAutomaticGstRate();
        });

        static::updating(function ($inventory) {
            // Only update GST rate if product_id or subcategory changed
            if ($inventory->isDirty('product_id') || $inventory->product->isDirty('sub_category_id')) {
                $inventory->setAutomaticGstRate();
            }
        });
    }

    /**
     * Automatically set GST rate based on product's subcategory.
     */
    public function setAutomaticGstRate(): void
    {
        if ($this->product && $this->product->subCategory) {
            $this->tax_rate = $this->product->subCategory->gst_percentage ?? 0;
        } else {
            $this->tax_rate = 0;
        }
    }
    /**
     * Scope to filter by active status.
     */
    public function scopeActiveStatus($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope to filter by inactive status.
     */
    public function scopeInactiveStatus($query)
    {
        return $query->where('status', 'inactive');
    }

    /**
     * Calculate and set validity dates based on SubCategory rules.
     */
    public function calculateValidity(): void
    {
        $days = 7; // Default
        
        if ($this->relationLoaded('product') || $this->product) {
            // Re-check subCategory via product
            if ($this->product->subCategory) {
                 $days = $this->product->subCategory->inventory_validity_days ?? 7;
            }
        }

        $this->valid_from = now();
        $this->valid_until = now()->addDays($days);
        $this->status = 'active';
    }

    /**
     * Renew validity (Resubmit).
     */
    public function renewValidity(): void
    {
        $this->calculateValidity();
        $this->save();
    }

    /**
     * Expire the inventory.
     */
    public function expire(): void
    {
        $this->status = 'inactive';
        $this->save();
    }
}
