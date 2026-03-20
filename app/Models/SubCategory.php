<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class SubCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'sub_categories';

    protected $fillable = [
        'category_id',
        'sub_category_name',
        'sub_category_slug',
        'description',
        'image',
        'active',
        'order',
        'gst_percentage',
        'our_margin',
        'inventory_validity_days', // Validity period in days
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'active' => 'boolean',
        'order' => 'integer',
        'gst_percentage' => 'decimal:2',
        'our_margin' => 'decimal:2',
        'inventory_validity_days' => 'integer',
    ];

    protected $dates = ['deleted_at'];

    // Relationships
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function parameters()
    {
        return $this->belongsToMany(Parameter::class, 'sub_category_parameter')
                    ->withPivot('mandatory_flag', 'order')
                    ->withTimestamps()
                    ->orderBy('sub_category_parameter.order');
    }

    public function activeParameters()
    {
        return $this->belongsToMany(Parameter::class, 'sub_category_parameter')
                    ->withPivot('mandatory_flag', 'order')
                    ->withTimestamps()
                    ->where('parameters.active', true)
                    ->whereNull('parameters.deleted_at')
                    ->orderBy('sub_category_parameter.order');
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
        return $this->hasMany(Product::class, 'sub_category_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('active', true)->whereNull('deleted_at');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderBy('sub_category_name');
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    // Mutators
    public function setSubCategoryNameAttribute($value)
    {
        $this->attributes['sub_category_name'] = $value;
        $this->attributes['sub_category_slug'] = Str::slug($value);
    }

    // Accessors
    public function getFullNameAttribute()
    {
        return $this->category->category_name . ' > ' . $this->sub_category_name;
    }

    // Helper methods
    public function getParametersCount()
    {
        return $this->parameters()->count();
    }

    public function getActiveParametersCount()
    {
        return $this->activeParameters()->count();
    }

    // Static methods
    public static function getActiveSubCategories($categoryId = null)
    {
        $query = self::active()->ordered();

        if ($categoryId) {
            $query->byCategory($categoryId);
        }

        return $query->get();
    }

    public static function getSubCategoriesList($categoryId = null)
    {
        $query = self::active()->ordered();

        if ($categoryId) {
            $query->byCategory($categoryId);
        }

        return $query->pluck('sub_category_name', 'id');
    }

    public static function getSubCategoriesWithCategory()
    {
        return self::active()->ordered()->with('category')->get()->pluck('full_name', 'id');
    }
}