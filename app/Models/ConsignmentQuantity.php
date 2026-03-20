<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ConsignmentQuantity extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'consignment_id',
        'quantity',
        'uom',
        'quantity_label',
        'net_weight',
        'description',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'net_weight' => 'decimal:2',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Get the consignment type.
     */
    public function consignment()
    {
        return $this->belongsTo(Consignment::class);
    }

    /**
     * Get all product inventory items using this quantity.
     */
    public function inventoryItems()
    {
        return $this->hasMany(ProductInventory::class);
    }

    /**
     * Scope to filter active quantities.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    /**
     * Scope to filter by consignment.
     */
    public function scopeByConsignment($query, $consignmentId)
    {
        return $query->where('consignment_id', $consignmentId);
    }

    /**
     * Get formatted display with consignment name.
     */
    public function getFullDisplayAttribute(): string
    {
        $consignmentName = $this->consignment->consignment_name ?? 'Unknown';
        return "{$consignmentName} - {$this->quantity_label}";
    }

    /**
     * Auto-generate quantity label if not provided.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($quantity) {
            if (empty($quantity->quantity_label)) {
                $quantity->quantity_label = $quantity->quantity . ' ' . ucfirst($quantity->uom);
            }
        });
    }
}
