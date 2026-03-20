<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'business_name',
        'gst_number',
        'email',
        'phone',
        'mobile',
        'whatsapp',
        'password',
        'profile_image_path',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the buyer's addresses.
     */
    public function addresses()
    {
        return $this->hasMany(BuyerAddress::class);
    }

    /**
     * Get the buyer's bank details.
     */
    public function bankDetails()
    {
        return $this->hasMany(BuyerBankDetail::class);
    }

    /**
     * Get default shipping address.
     */
    public function defaultShippingAddress()
    {
        return $this->hasOne(BuyerAddress::class)
            ->where('type', 'shipping')
            ->where('is_default', true);
    }

    /**
     * Get default billing address.
     */
    public function defaultBillingAddress()
    {
        return $this->hasOne(BuyerAddress::class)
            ->where('type', 'billing')
            ->where('is_default', true);
    }

    /**
     * Get default bank detail.
     */
    public function defaultBankDetail()
    {
        return $this->hasOne(BuyerBankDetail::class)
            ->where('is_default', true);
    }

    /**
     * Get profile image URL.
     */
    public function getProfileImageUrlAttribute(): string
    {
        if ($this->profile_image_path) {
            return asset('storage/' . $this->profile_image_path);
        }

        return asset('images/default-avatar.png');
    }
}
