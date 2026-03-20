<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BankDetail extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'trader_id',
        'bank_name',
        'account_holder_name',
        'account_number',
        'ifsc_code',
        'branch_name',
        'bank_address',
    'account_type',
    'account_verified',
    'approved_by',
    'approved_at',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'account_verified' => 'boolean',
        'approved_at' => 'datetime',
    ];

    protected $dates = ['deleted_at'];

    // Constants
    public const ACCOUNT_TYPE_SAVINGS = 'savings';
    public const ACCOUNT_TYPE_CURRENT = 'current';
    public const ACCOUNT_TYPE_CC = 'cc';
    public const ACCOUNT_TYPE_OD = 'od';

    public static function getAccountTypes()
    {
        return [
            self::ACCOUNT_TYPE_SAVINGS => 'Savings Account',
            self::ACCOUNT_TYPE_CURRENT => 'Current Account',
            self::ACCOUNT_TYPE_CC => 'Cash Credit',
            self::ACCOUNT_TYPE_OD => 'Overdraft',
        ];
    }

    // Relationships
    public function trader()
    {
        return $this->belongsTo(Trader::class);
    }

    public function verifiedBy()
    {
        return $this->belongsTo(AdminUser::class, 'verified_by');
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
    public function scopeVerified($query)
    {
        return $query->where('account_verified', true);
    }

    public function scopePending($query)
    {
        return $query->where('account_verified', false);
    }

    // Accessors
    public function getMaskedAccountNumberAttribute()
    {
        $accountNumber = $this->account_number;
        $length = strlen($accountNumber);

        if ($length <= 4) {
            return $accountNumber;
        }

        return 'XXXX-XXXX-' . substr($accountNumber, -4);
    }

    public function getAccountTypeNameAttribute()
    {
        $types = self::getAccountTypes();
        return $types[$this->account_type] ?? $this->account_type;
    }

    // Helper methods
    public function isVerified()
    {
        return $this->account_verified;
    }

    public function verify($adminUserId = null)
    {
        $this->update([
            'account_verified' => true,
            'approved_by' => $adminUserId,
            'approved_at' => now(),
        ]);
    }
}
