<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'type',
        'group',
        'label',
        'description',
        'validation_rules',
        'options',
        'input_type',
        'display_order',
        'is_public',
        'is_editable',
        'requires_cache_clear',
        'updated_by',
    ];

    protected $casts = [
        'validation_rules' => 'array',
        'options' => 'array',
        'display_order' => 'integer',
        'is_public' => 'boolean',
        'is_editable' => 'boolean',
        'requires_cache_clear' => 'boolean',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        // Clear cache when setting is updated
        static::saved(function ($setting) {
            if ($setting->requires_cache_clear) {
                Cache::forget('settings');
                Cache::forget("setting.{$setting->key}");
            }
        });

        static::deleted(function ($setting) {
            Cache::forget('settings');
            Cache::forget("setting.{$setting->key}");
        });
    }

    /**
     * Get setting value with proper type casting.
     */
    public function getTypedValue()
    {
        if (is_null($this->value)) {
            return null;
        }

        return match($this->type) {
            'boolean' => filter_var($this->value, FILTER_VALIDATE_BOOLEAN),
            'number', 'integer' => is_numeric($this->value) ? (int) $this->value : 0,
            'float', 'decimal' => is_numeric($this->value) ? (float) $this->value : 0.0,
            'json', 'array' => json_decode($this->value, true),
            default => $this->value,
        };
    }

    /**
     * Set value with proper type handling.
     */
    public function setTypedValue($value): void
    {
        $this->value = match($this->type) {
            'boolean' => $value ? '1' : '0',
            'json', 'array' => is_array($value) ? json_encode($value) : $value,
            default => (string) $value,
        };
    }

    /**
     * Scope for specific group.
     */
    public function scopeInGroup($query, string $group)
    {
        return $query->where('group', $group)->orderBy('display_order');
    }

    /**
     * Scope for public settings.
     */
    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    /**
     * Scope for editable settings.
     */
    public function scopeEditable($query)
    {
        return $query->where('is_editable', true);
    }

    /**
     * Get all settings grouped by group.
     */
    public static function getAllGrouped()
    {
        return Cache::remember('settings.grouped', 3600, function () {
            return self::orderBy('group')->orderBy('display_order')->get()->groupBy('group');
        });
    }

    /**
     * Get setting value by key (static helper).
     */
    public static function get(string $key, $default = null)
    {
        $setting = Cache::remember("setting.{$key}", 3600, function () use ($key) {
            return self::where('key', $key)->first();
        });

        return $setting ? $setting->getTypedValue() : $default;
    }

    /**
     * Set setting value by key (static helper).
     */
    public static function set(string $key, $value, ?int $updatedBy = null): bool
    {
        $setting = self::where('key', $key)->first();

        if (!$setting) {
            return false;
        }

        $setting->setTypedValue($value);
        $setting->updated_by = $updatedBy;
        return $setting->save();
    }

    /**
     * Check if setting exists.
     */
    public static function has(string $key): bool
    {
        return self::where('key', $key)->exists();
    }

    /**
     * Get admin who last updated this setting.
     */
    public function updater()
    {
        return $this->belongsTo(AdminUser::class, 'updated_by');
    }
}
