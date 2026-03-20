<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemStockMovement extends Model
{
    protected $fillable = [
        'product_id',
        'movement_type',
        'quantity',
        'stock_before',
        'stock_after',
        'reference_type',
        'reference_id',
        'performed_by',
        'performed_by_type',
        'remarks',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'stock_before' => 'decimal:2',
        'stock_after' => 'decimal:2',
        'performed_by' => 'integer',
    ];

    /**
     * Get the product this movement belongs to.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the user who performed this movement (polymorphic).
     */
    public function performer()
    {
        if ($this->performed_by_type === 'admin') {
            return $this->belongsTo(AdminUser::class, 'performed_by');
        } elseif ($this->performed_by_type === 'trader') {
            return $this->belongsTo(Trader::class, 'performed_by');
        }
        return null;
    }

    /**
     * Get the reference entity (polymorphic).
     */
    public function reference()
    {
        if ($this->reference_type && $this->reference_id) {
            $modelClass = "App\\Models\\{$this->reference_type}";
            if (class_exists($modelClass)) {
                return $modelClass::find($this->reference_id);
            }
        }
        return null;
    }

    /**
     * Scope for specific product.
     */
    public function scopeForProduct($query, $productId)
    {
        return $query->where('product_id', $productId);
    }

    /**
     * Scope for specific movement type.
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('movement_type', $type);
    }

    /**
     * Scope for date range.
     */
    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    /**
     * Get movement type label.
     */
    public function getMovementTypeLabelAttribute(): string
    {
        return match($this->movement_type) {
            'initial_stock' => 'Initial Stock',
            'purchase' => 'Purchase',
            'sale' => 'Sale',
            'reserved' => 'Reserved',
            'unreserved' => 'Unreserved',
            'adjustment' => 'Manual Adjustment',
            'return' => 'Return',
            'damaged' => 'Damaged/Lost',
            'transfer' => 'Transfer',
            default => 'Unknown',
        };
    }

    /**
     * Get movement type badge class.
     */
    public function getMovementTypeBadgeAttribute(): string
    {
        return match($this->movement_type) {
            'initial_stock', 'purchase', 'return' => 'success',
            'sale', 'damaged' => 'danger',
            'reserved' => 'warning',
            'unreserved' => 'info',
            'adjustment', 'transfer' => 'primary',
            default => 'secondary',
        };
    }

    /**
     * Check if movement increased stock.
     */
    public function isIncrease(): bool
    {
        return $this->quantity > 0;
    }

    /**
     * Check if movement decreased stock.
     */
    public function isDecrease(): bool
    {
        return $this->quantity < 0;
    }
}
