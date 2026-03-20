<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProvisionalPOItem extends Model
{
    use HasFactory;

    protected $table = 'provisional_po_items';

    protected $fillable = [
        'provisional_po_id',
        'trader_id',
        'product_id',
        'inventory_id',
        'product_name',
        'product_code',
        'product_specifications',
        'inventory_display_name',
        'quantity',
        'unit_price',
        'subtotal',
        'tax_rate',
        'tax_amount',
        'total',
        'notes',
        'trader_details',
    ];

    protected $casts = [
        'product_specifications' => 'array',
        'trader_details' => 'array',
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    /**
     * Get the provisional PO this item belongs to
     */
    public function provisionalPo(): BelongsTo
    {
        return $this->belongsTo(ProvisionalPO::class, 'provisional_po_id');
    }

    /**
     * Get the trader (supplier) for this item
     */
    public function trader(): BelongsTo
    {
        return $this->belongsTo(Trader::class, 'trader_id');
    }

    /**
     * Get the product
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the inventory item
     */
    public function inventory(): BelongsTo
    {
        return $this->belongsTo(ProductInventory::class, 'inventory_id');
    }

    /**
     * Calculate line total
     */
    public function calculateTotal(): float
    {
        $subtotal = $this->quantity * $this->unit_price;
        $taxAmount = $subtotal * ($this->tax_rate / 100);
        return $subtotal + $taxAmount;
    }

    /**
     * Get formatted price
     */
    public function getFormattedPriceAttribute(): string
    {
        return '₹' . number_format($this->unit_price, 2);
    }

    /**
     * Get formatted subtotal
     */
    public function getFormattedSubtotalAttribute(): string
    {
        return '₹' . number_format($this->subtotal, 2);
    }

    /**
     * Get formatted total
     */
    public function getFormattedTotalAttribute(): string
    {
        return '₹' . number_format($this->total, 2);
    }

    /**
     * Scope for items by trader
     */
    public function scopeForTrader($query, int $traderId)
    {
        return $query->where('trader_id', $traderId);
    }

    /**
     * Scope for items by product
     */
    public function scopeForProduct($query, int $productId)
    {
        return $query->where('product_id', $productId);
    }
}
