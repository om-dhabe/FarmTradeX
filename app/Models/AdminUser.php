<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class AdminUser extends Authenticatable
{
    use HasFactory, SoftDeletes, Notifiable;

    protected $table = 'admin_users';

    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'mobile_no_cc',
        'mobile_no',
        'email',
        'password',
        'confirmation_password',
        'profile_image',
        'email_verified',
        'mobile_no_verified',
        'is_active',
        'last_login_at',
        'last_login_ip',
        'reports',
        'approval',
        'trading',
        'users',
        'masters',
        'payments',
        'created_by',
        'updated_by',
    ];

    protected $hidden = [
        'password',
        'confirmation_password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'email_verified' => 'boolean',
        'mobile_no_verified' => 'boolean',
        'is_active' => 'boolean',
        'reports' => 'boolean',
        'approval' => 'boolean',
        'trading' => 'boolean',
        'users' => 'boolean',
        'masters' => 'boolean',
        'payments' => 'boolean',
        'password' => 'hashed',
    ];

    protected $dates = ['deleted_at'];

    // Relationships
    public function country()
    {
        return $this->belongsTo(Country::class, 'mobile_no_cc');
    }

    public function createdBy()
    {
        return $this->belongsTo(AdminUser::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(AdminUser::class, 'updated_by');
    }

    // Accessors
    public function getNameAttribute()
    {
        return trim($this->first_name . ' ' . $this->middle_name . ' ' . $this->last_name);
    }

    public function getFullNameAttribute()
    {
        return trim($this->first_name . ' ' . $this->middle_name . ' ' . $this->last_name);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->whereNull('deleted_at');
    }

    public function scopeVerified($query)
    {
        return $query->where('email_verified', true);
    }

    // Permission helper methods
    public function hasPermission($permission)
    {
        return $this->$permission == true;
    }

    public function canAccessReports()
    {
        return $this->reports;
    }

    public function canManageApprovals()
    {
        return $this->approval;
    }

    public function canManageTrading()
    {
        return $this->trading;
    }

    public function canManageUsers()
    {
        return $this->users;
    }

    public function canManageMasters()
    {
        return $this->masters;
    }

    public function canManagePayments()
    {
        return $this->payments;
    }
}