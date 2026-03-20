<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Country extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'country_name',
        'country_code',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    protected $dates = ['deleted_at'];

    // Relationships
    public function states()
    {
        return $this->hasMany(State::class)->orderBy('state_name');
    }

    public function activeStates()
    {
        return $this->hasMany(State::class)->where('active', true)->orderBy('state_name');
    }

    public function traders()
    {
        return $this->hasMany(Trader::class);
    }

    public function adminUsers()
    {
        return $this->hasMany(AdminUser::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('active', true)->whereNull('deleted_at');
    }

    // Static methods
    public static function getActiveCountries()
    {
        return self::active()->orderBy('country_name')->get();
    }

    public static function getCountriesList()
    {
        return self::active()->orderBy('country_name')->pluck('country_name', 'id');
    }

    // Accessors
    public function getNameAttribute()
    {
        return $this->country_name;
    }
}
