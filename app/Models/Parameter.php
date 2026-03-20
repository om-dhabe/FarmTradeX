<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Parameter extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'parameter_name',
        'parameter_slug',
        'description',
        'data_type',
        'options',
        'is_required',
        'active',
        'order',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_required' => 'boolean',
        'active' => 'boolean',
        'order' => 'integer',
        'options' => 'array',
    ];

    protected $dates = ['deleted_at'];

    // Constants for parameter types
    const TYPE_TEXT = 'text';
    const TYPE_NUMBER = 'number';
    const TYPE_DROPDOWN = 'dropdown';
    const TYPE_CHECKBOX = 'checkbox';
    const TYPE_RADIO = 'radio';
    const TYPE_ALPHANUMERIC = 'alphanumeric'; // [NEW] Added Alphanumeric type
    const TYPE_TEXTAREA = 'textarea';
    const TYPE_DATE = 'date';

    public static function getParameterTypes()
    {
        return [
            self::TYPE_TEXT => 'Text',
            self::TYPE_NUMBER => 'Number (allows %)',
            self::TYPE_ALPHANUMERIC => 'Alphanumeric',
            self::TYPE_DROPDOWN => 'Dropdown',
            self::TYPE_CHECKBOX => 'Checkbox',
            self::TYPE_RADIO => 'Radio Button',
            self::TYPE_TEXTAREA => 'Textarea',
            self::TYPE_DATE => 'Date',
        ];
    }

    // Relationships
    public function subCategories()
    {
        return $this->belongsToMany(SubCategory::class, 'sub_category_parameter')
                    ->withPivot('mandatory_flag', 'order')
                    ->withTimestamps();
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
        return $query->orderBy('order')->orderBy('parameter_name');
    }

    public function scopeRequired($query)
    {
        return $query->where('is_required', true);
    }

    // Accessors
    public function getParameterTypeNameAttribute()
    {
        $types = self::getParameterTypes();
        return $types[$this->data_type] ?? $this->data_type;
    }

    // Helper methods
    public function isDropdown()
    {
        return $this->data_type === self::TYPE_DROPDOWN;
    }

    public function isRequired()
    {
        return $this->is_required;
    }

    // Static methods
    public static function getActiveParameters()
    {
        return self::active()->ordered()->get();
    }

    public static function getParametersList()
    {
        return self::active()->ordered()->pluck('parameter_name', 'id');
    }
}
