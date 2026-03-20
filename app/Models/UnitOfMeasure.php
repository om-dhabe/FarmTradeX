<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UnitOfMeasure extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'units_of_measure';

    protected $fillable = [
        'unit_name',
        'unit_symbol',
        'unit_type',
        'conversion_factor',
        'base_unit_id',
        'active',
        'order',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'active' => 'boolean',
        'order' => 'integer',
        'conversion_factor' => 'decimal:6',
    ];

    protected $dates = ['deleted_at'];

    // Constants for unit types
    const TYPE_WEIGHT = 'weight';
    const TYPE_VOLUME = 'volume';
    const TYPE_COUNT = 'count';
    const TYPE_LENGTH = 'length';
    const TYPE_AREA = 'area';

    public static function getUnitTypes()
    {
        return [
            self::TYPE_WEIGHT => 'Weight',
            self::TYPE_VOLUME => 'Volume',
            self::TYPE_COUNT => 'Count/Piece',
            self::TYPE_LENGTH => 'Length',
            self::TYPE_AREA => 'Area',
        ];
    }

    // Relationships
    public function baseUnit()
    {
        return $this->belongsTo(UnitOfMeasure::class, 'base_unit_id');
    }

    public function derivedUnits()
    {
        return $this->hasMany(UnitOfMeasure::class, 'base_unit_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(AdminUser::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(AdminUser::class, 'updated_by');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('active', true)->whereNull('deleted_at');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderBy('unit_name');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('unit_type', $type);
    }

    // Accessors
    public function getDisplayNameAttribute()
    {
        return "{$this->unit_name} ({$this->unit_symbol})";
    }

    public function getUnitTypeNameAttribute()
    {
        $types = self::getUnitTypes();
        return $types[$this->unit_type] ?? $this->unit_type;
    }

    // Helper methods
    public function isBaseUnit()
    {
        return $this->base_unit_id === null;
    }

    public function hasDerivations()
    {
        return $this->derivedUnits()->count() > 0;
    }

    // Static methods
    public static function getActiveUnits()
    {
        return self::active()->ordered()->get();
    }

    public static function getUnitsList()
    {
        return self::active()->ordered()->pluck('display_name', 'id');
    }

    public static function getBaseUnits()
    {
        return self::active()->whereNull('base_unit_id')->ordered()->get();
    }

    public static function getUnitsByType($type)
    {
        return self::active()->byType($type)->ordered()->get();
    }
}
