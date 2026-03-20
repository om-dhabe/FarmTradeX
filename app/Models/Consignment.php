<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Consignment extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'consignment_name',
        'consignment_code',
        'description',
        'icon',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Get all quantities for this consignment type.
     */
    public function quantities()
    {
        return $this->hasMany(ConsignmentQuantity::class)->orderBy('sort_order');
    }

    /**
     * Get all active quantities.
     */
    public function activeQuantities()
    {
        return $this->hasMany(ConsignmentQuantity::class)->where('is_active', true)->orderBy('sort_order');
    }

    /**
     * Get all product inventory items using this consignment.
     */
    public function inventoryItems()
    {
        return $this->hasMany(ProductInventory::class);
    }

    /**
     * Scope to filter active consignments.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    /**
     * Get formatted display name with icon.
     */
    public function getDisplayNameAttribute(): string
    {
        if ($this->icon) {
            return "<i class='{$this->icon}'></i> {$this->consignment_name}";
        }
        return $this->consignment_name;
    }
}
