<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_name',
        'category_slug',
        'description',
        'image',
        'active',
        'order',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'active' => 'boolean',
        'order' => 'integer',
    ];

    protected $dates = ['deleted_at'];

    // Relationships
    public function subCategories()
    {
        return $this->hasMany(SubCategory::class)->orderBy('order');
    }

    public function activeSubCategories()
    {
        return $this->hasMany(SubCategory::class)->where('active', true)->orderBy('order');
    }

    public function createdBy()
    {
        return $this->belongsTo(AdminUser::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(AdminUser::class, 'updated_by');
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('active', true)->whereNull('deleted_at');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderBy('category_name');
    }

    // Mutators
    public function setCategoryNameAttribute($value)
    {
        $this->attributes['category_name'] = $value;
        $this->attributes['category_slug'] = Str::slug($value);
    }

    // Helper methods
    public function getSubCategoriesCount()
    {
        return $this->subCategories()->count();
    }

    public function getActiveSubCategoriesCount()
    {
        return $this->activeSubCategories()->count();
    }

    // Static methods
    public static function getActiveCategories()
    {
        return self::active()->ordered()->get();
    }

    public static function getCategoriesList()
    {
        return self::active()->ordered()->pluck('category_name', 'id');
    }
}