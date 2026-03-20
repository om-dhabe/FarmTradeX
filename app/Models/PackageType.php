<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PackageType extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'package_name',
        'package_slug',
        'description',
        'standard_weight',
        'active',
        'order',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'standard_weight' => 'decimal:2',
        'active' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * Scope to filter active package types.
     */
    public function scopeActive($query)
    {
        return $query->where('active', true)->orderBy('order');
    }

    /**
     * Get all inventory items using this package type.
     */
    public function inventoryItems()
    {
        return $this->hasMany(ProductInventory::class);
    }

    /**
     * Get name attribute for compatibility
     */
    public function getNameAttribute()
    {
        return $this->package_name;
    }
}
