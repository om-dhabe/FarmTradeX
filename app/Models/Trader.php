<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Auth\MustVerifyEmail as MustVerifyEmailTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Trader extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, SoftDeletes, Notifiable, MustVerifyEmailTrait;

    protected $fillable = [
        'trader_id',
        'first_name',
        'middle_name',
        'last_name',
        'trader_name',
        'email',
        'password',
        'mobile_no_cc',
        'mobile_no',
        'whatsapp_no_cc',
        'whatsapp_no',
        'address',
        'country_id',
        'state_id',
        'city_id',
        'city',
        'pincode',
        'organization_name',
        'person_name',
        'gst_number',
        'business_constitution',
        'nature_of_business',
        'user_type',
        'profile_status',
        'profile_completion_status',
        'profile_completion_data',
        'admin_comments',
        'status_remark',
        'is_approved',
        'approved_by',
        'approved_at',
        'profile_completed_at',
        'profile_approved_at',
        'is_active',
        'profile_image',
        'rating',
        'email_verified',
        'mobile_no_verified',
        'whatsapp_no_verified',
        'email_verified_at',
        'mobile_verified_at',
        'user_verified_at',
        'last_login',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'is_approved' => 'boolean',
        'is_active' => 'boolean',
        'email_verified' => 'boolean',
        'mobile_no_verified' => 'boolean',
        'whatsapp_no_verified' => 'boolean',
        'mobile_no_cc' => 'integer',
        'whatsapp_no_cc' => 'integer',
        'profile_status' => 'integer',
        'profile_completion_data' => 'array',
        'rating' => 'decimal:2',
        'email_verified_at' => 'datetime',
        'mobile_verified_at' => 'datetime',
        'approved_at' => 'datetime',
        'profile_completed_at' => 'datetime',
        'profile_approved_at' => 'datetime',
        'user_verified_at' => 'datetime',
        'last_login' => 'datetime',
    ];

    protected $dates = ['deleted_at'];

    // User Type Constants
    const TYPE_ADMIN = 1;
    const TYPE_SELLER = 2;
    const TYPE_BUYER = 3;
    const TYPE_NON_GST = 4;  // Buyer/Seller without GST registration
    const TYPE_BOTH = 5;      // Both Buyer & Seller

    // Status Constants
    const STATUS_PENDING = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';
    const STATUS_SUSPENDED = 'suspended';

    // Profile Status Constants (for registration workflow)
    const PROFILE_PENDING = 0;          // Just registered
    const PROFILE_EMAIL_VERIFIED = 1;   // Email confirmed
    const PROFILE_MOBILE_VERIFIED = 2;  // Mobile OTP verified
    const PROFILE_DOCS_SUBMITTED = 3;   // Documents uploaded
    const PROFILE_UNDER_REVIEW = 4;     // Admin reviewing
    const PROFILE_APPROVED = 5;         // Approved by admin
    const PROFILE_REJECTED = 6;         // Rejected with remarks
    const PROFILE_SUSPENDED = 7;        // Suspended by admin

    // New Profile Completion Status Constants
    const COMPLETION_INCOMPLETE = 'incomplete';
    const COMPLETION_PENDING_APPROVAL = 'pending_approval';
    const COMPLETION_APPROVED = 'approved';
    const COMPLETION_REJECTED = 'rejected';

    // Business Constitution Constants
    const CONSTITUTION_PROPRIETOR = 1;
    const CONSTITUTION_PARTNERSHIP = 2;
    const CONSTITUTION_COOPERATIVE = 3;
    const CONSTITUTION_FARMER_CLUSTER = 4;
    const CONSTITUTION_PRIVATE_LTD = 5;
    const CONSTITUTION_PUBLIC_LTD = 6;
    const CONSTITUTION_LLC = 7;
    const CONSTITUTION_SPC = 8; // Single Person Company

    // Nature of Business Constants
    const NATURE_WHOLESALE_TRADER = 1;
    const NATURE_COMMODITY_BROKER = 2;
    const NATURE_MANDI_BROKER = 3;
    const NATURE_DISTRIBUTOR = 4;
    const NATURE_AGENCY = 5;
    const NATURE_EXPORTER = 6;
    const NATURE_IMPORTER = 7;
    const NATURE_MANUFACTURER = 8;
    const NATURE_MILL_OWNER = 9;
    const NATURE_PROCESSOR = 10;
    const NATURE_REPRESENTATIVE = 11;
    const NATURE_FARMER_CLUSTER = 12;

    public static function getUserTypes()
    {
        return [
            self::TYPE_BUYER => 'Buyer',
            self::TYPE_SELLER => 'Seller',
            self::TYPE_NON_GST => 'Non-GST Registered',
            self::TYPE_BOTH => 'Buyer & Seller',
        ];
    }

    public static function getProfileStatuses()
    {
        return [
            self::PROFILE_PENDING => 'Pending Registration',
            self::PROFILE_EMAIL_VERIFIED => 'Email Verified',
            self::PROFILE_MOBILE_VERIFIED => 'Mobile Verified',
            self::PROFILE_DOCS_SUBMITTED => 'Documents Submitted',
            self::PROFILE_UNDER_REVIEW => 'Under Review',
            self::PROFILE_APPROVED => 'Approved',
            self::PROFILE_REJECTED => 'Rejected',
            self::PROFILE_SUSPENDED => 'Suspended',
        ];
    }

    public static function getStatusOptions()
    {
        return [
            self::STATUS_PENDING => 'Pending Approval',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_REJECTED => 'Rejected',
            self::STATUS_SUSPENDED => 'Suspended',
        ];
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(AdminUser::class, 'approved_by');
    }

    public function bankDetails()
    {
        return $this->hasOne(BankDetail::class);
    }

    public function statutoryDetails()
    {
        return $this->hasOne(StatutoryDetail::class);
    }

    public function documents()
    {
        return $this->hasMany(TraderDocument::class);
    }

    public function verifiedDocuments()
    {
        return $this->hasMany(TraderDocument::class)->verified();
    }

    public function pendingDocuments()
    {
        return $this->hasMany(TraderDocument::class)->pending();
    }

    public function bankAccounts()
    {
        return $this->hasMany(TraderBankAccount::class);
    }

    public function defaultBankAccount()
    {
        return $this->hasOne(TraderBankAccount::class)->where('is_default', true)->approved();
    }

    public function notices()
    {
        return $this->hasMany(Notice::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function activeSubscription()
    {
        return $this->hasOne(Subscription::class)->active();
    }

    public function proformaInvoices()
    {
        return $this->hasMany(ProformaInvoice::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'buyer_id');
    }

    public function traderOrders()
    {
        return $this->hasMany(TraderOrder::class, 'trader_id');
    }

    /**
     * Get the trader's addresses (for buyers who are traders).
     */
    public function addresses()
    {
        return $this->hasMany(BuyerAddress::class, 'user_id');
    }

    /**
     * Get default shipping address.
     */
    public function defaultShippingAddress()
    {
        return $this->hasOne(BuyerAddress::class, 'user_id')
            ->where('type', 'shipping')
            ->where('is_default', true);
    }

    /**
     * Get default billing address.
     */
    public function defaultBillingAddress()
    {
        return $this->hasOne(BuyerAddress::class, 'user_id')
            ->where('type', 'billing')
            ->where('is_default', true);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->whereNull('deleted_at');
    }

    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    public function scopePending($query)
    {
        return $query->where('is_approved', false);
    }

    public function scopeVerified($query)
    {
        return $query->whereNotNull('email_verified_at');
    }

    public function scopeByUserType($query, $userType)
    {
        return $query->where('user_type', $userType);
    }

    public function scopeBuyers($query)
    {
        return $query->whereIn('user_type', [self::TYPE_BUYER, self::TYPE_BOTH]);
    }

    public function scopeSellers($query)
    {
        return $query->whereIn('user_type', [self::TYPE_SELLER, self::TYPE_BOTH]);
    }

    public function scopeGstRegistered($query)
    {
        return $query->where('user_type', '!=', self::TYPE_NON_GST)
            ->whereNotNull('gst_number');
    }

    public function scopeNonGst($query)
    {
        return $query->where('user_type', self::TYPE_NON_GST);
    }

    public function scopeByProfileStatus($query, $status)
    {
        return $query->where('profile_status', $status);
    }

    // Accessors
    public function getBusinessNameAttribute()
    {
        return $this->organization_name ?: $this->trader_name;
    }

    public function getNameAttribute()
    {
        return $this->person_name ?: $this->first_name . ' ' . $this->last_name;
    }

    public function getFullAddressAttribute()
    {
        $address = $this->address;
        if ($this->city) {
            $address .= ', ' . $this->city->city_name;
        }
        if ($this->state) {
            $address .= ', ' . $this->state->state_name;
        }
        if ($this->country) {
            $address .= ', ' . $this->country->country_name;
        }
        if ($this->pincode) {
            $address .= ' - ' . $this->pincode;
        }
        return $address;
    }

    public function getStatusAttribute()
    {
        if (!$this->is_active) {
            return self::STATUS_SUSPENDED;
        }

        if ($this->is_approved || $this->profile_status == self::PROFILE_APPROVED) {
            return self::STATUS_APPROVED;
        }

        if ($this->profile_status == self::PROFILE_REJECTED) {
            return self::STATUS_REJECTED;
        }

        return self::STATUS_PENDING;
    }

    public function getStatusLabelAttribute()
    {
        $statuses = self::getStatusOptions();
        return $statuses[$this->status] ?? 'Unknown';
    }

    // Helper methods
    public function isApproved()
    {
        return $this->is_approved;
    }

    public function isActive()
    {
        return $this->is_active;
    }

    public function isPending()
    {
        return !$this->is_approved && $this->is_active;
    }

    public function isSuspended()
    {
        return !$this->is_active;
    }

    public function isEmailVerified()
    {
        return !is_null($this->email_verified_at);
    }

    public function isMobileVerified()
    {
        return !is_null($this->mobile_verified_at);
    }

    public function isBuyer()
    {
        return in_array($this->user_type, [self::TYPE_BUYER, self::TYPE_BOTH]);
    }

    public function isSeller()
    {
        return in_array($this->user_type, [self::TYPE_SELLER, self::TYPE_BOTH]);
    }

    public function isGstRegistered()
    {
        return $this->user_type != self::TYPE_NON_GST && !empty($this->gst_number);
    }

    public function requiresGstVerification()
    {
        return $this->user_type != self::TYPE_NON_GST;
    }

    public function getUserTypeNameAttribute()
    {
        $types = self::getUserTypes();
        return $types[$this->user_type] ?? 'Unknown';
    }

    public function getProfileStatusNameAttribute()
    {
        $statuses = self::getProfileStatuses();
        return $statuses[$this->profile_status] ?? 'Unknown';
    }

    public function approve($adminUserId = null)
    {
        $this->update([
            'is_approved' => true,
            'approved_by' => $adminUserId,
            'approved_at' => now(),
            'profile_status' => self::PROFILE_APPROVED,
        ]);
    }

    public function suspend()
    {
        $this->update(['is_active' => false]);
    }

    public function activate()
    {
        $this->update(['is_active' => true]);
    }

    // Profile Completion Methods
    public function isProfileComplete()
    {
        return $this->profile_completion_status === self::COMPLETION_APPROVED || 
               ($this->is_approved && $this->profile_completion_status !== self::COMPLETION_REJECTED);
    }

    public function isProfileIncomplete()
    {
        return $this->profile_completion_status === self::COMPLETION_INCOMPLETE || 
               is_null($this->profile_completion_status);
    }

    public function isProfilePendingApproval()
    {
        return $this->profile_completion_status === self::COMPLETION_PENDING_APPROVAL;
    }

    public function isProfileRejected()
    {
        return $this->profile_completion_status === self::COMPLETION_REJECTED;
    }

    public function canAccessDashboard()
    {
        // Check if profile is complete OR if user is approved (for backward compatibility)
        return ($this->isProfileComplete() || $this->is_approved) && $this->isActive();
    }

    public function needsProfileCompletion()
    {
        return $this->isProfileIncomplete() || $this->isProfileRejected();
    }

    // Static methods
    public static function getActiveTraders()
    {
        return self::active()->approved()->get();
    }

    public static function getPendingTraders()
    {
        return self::pending()->active()->get();
    }

    public static function generateTraderId()
    {
        $lastTrader = self::withTrashed()->orderBy('id', 'desc')->first();
        $lastId = $lastTrader ? $lastTrader->id : 0;
        return 'TR' . str_pad($lastId + 1, 6, '0', STR_PAD_LEFT);
    }

    // Boot method
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($trader) {
            if (empty($trader->trader_id)) {
                $trader->trader_id = self::generateTraderId();
            }
        });
    }
}
