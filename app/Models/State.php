<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class State extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'country_id',
        'state_name',
        'state_code',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    protected $dates = ['deleted_at'];

    // Relationships
    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function cities()
    {
        return $this->hasMany(City::class)->orderBy('city_name');
    }

    public function activeCities()
    {
        return $this->hasMany(City::class)->where('active', true)->orderBy('city_name');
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

    public function scopeByCountry($query, $countryId)
    {
        return $query->where('country_id', $countryId);
    }

    // Static methods
    public static function getActiveStates($countryId = null)
    {
        $query = self::active()->orderBy('state_name');

        if ($countryId) {
            $query->byCountry($countryId);
        }

        return $query->get();
    }

    public static function getStatesList($countryId = null)
    {
        $query = self::active()->orderBy('state_name');

        if ($countryId) {
            $query->byCountry($countryId);
        }

        return $query->pluck('state_name', 'id');
    }

    // Accessors
    public function getNameAttribute()
    {
        return $this->state_name;
    }
}
