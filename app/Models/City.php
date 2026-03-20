<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class City extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'state_id',
        'city_name',
        'city_code',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    protected $dates = ['deleted_at'];

    // Relationships
    public function state()
    {
        return $this->belongsTo(State::class);
    }

    public function country()
    {
        return $this->hasOneThrough(
            Country::class,
            State::class,
            'id',
            'id',
            'state_id',
            'country_id'
        );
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

    public function scopeByState($query, $stateId)
    {
        return $query->where('state_id', $stateId);
    }

    public function scopeByCountry($query, $countryId)
    {
        return $query->whereHas('state', function ($q) use ($countryId) {
            $q->where('country_id', $countryId);
        });
    }

    // Accessors
    public function getFullNameAttribute()
    {
        return $this->city_name . ', ' . $this->state->state_name . ', ' . $this->state->country->country_name;
    }

    public function getNameAttribute()
    {
        return $this->city_name;
    }

    // Static methods
    public static function getActiveCities($stateId = null)
    {
        $query = self::active()->orderBy('city_name');

        if ($stateId) {
            $query->byState($stateId);
        }

        return $query->get();
    }

    public static function getCitiesList($stateId = null)
    {
        $query = self::active()->orderBy('city_name');

        if ($stateId) {
            $query->byState($stateId);
        }

        return $query->pluck('city_name', 'id');
    }

    public static function getCitiesWithStateCountry()
    {
        return self::active()->with(['state.country'])->orderBy('city_name')->get()->pluck('full_name', 'id');
    }
}
