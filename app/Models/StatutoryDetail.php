<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StatutoryDetail extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'trader_id',
        'company_name',
        'company_address',
        'pan_number',
        'gst_number',
        'aadhaar_number',
        'tan_number',
        'cin_number',
        'msme_number',
        'import_export_code',
        'fssai_license',
        'other_licenses',
        'verification_status',
        'verified_by',
        'verified_at',
        'created_by',
        'updated_by',
        'rejection_reason',
    ];

    protected $casts = [
        'verification_status' => 'integer',
        'verified_at' => 'datetime',
        'other_licenses' => 'array',
    ];

    // Verification status constants (matching TraderDocument)
    const STATUS_PENDING = 0;
    const STATUS_VERIFIED = 1;
    const STATUS_REJECTED = 2;

    protected $dates = ['deleted_at'];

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
        return $query->where('verification_status', self::STATUS_VERIFIED);
    }

    public function scopePending($query)
    {
        return $query->where('verification_status', self::STATUS_PENDING);
    }

    public function scopeRejected($query)
    {
        return $query->where('verification_status', self::STATUS_REJECTED);
    }

    // Accessors
    public function getMaskedPanAttribute()
    {
        $pan = $this->pan_number;
        if (strlen($pan) >= 6) {
            return substr($pan, 0, 3) . 'XXXX' . substr($pan, -1);
        }
        return $pan;
    }

    public function getMaskedAadhaarAttribute()
    {
        $aadhaar = $this->aadhaar_number;
        if (strlen($aadhaar) >= 8) {
            return 'XXXX-XXXX-' . substr($aadhaar, -4);
        }
        return $aadhaar;
    }

    // Helper methods
    public function isVerified()
    {
        return $this->verification_status === self::STATUS_VERIFIED;
    }

    public function isPending()
    {
        return $this->verification_status === self::STATUS_PENDING;
    }

    public function isRejected()
    {
        return $this->verification_status === self::STATUS_REJECTED;
    }

    public function verify($adminUserId = null)
    {
        $this->update([
            'verification_status' => self::STATUS_VERIFIED,
            'verified_by' => $adminUserId,
            'verified_at' => now(),
        ]);
    }

    public function reject($reason = null, $adminUserId = null)
    {
        $this->update([
            'verification_status' => self::STATUS_REJECTED,
            'rejection_reason' => $reason,
            'verified_by' => $adminUserId,
            'verified_at' => now(),
        ]);
    }

    public function hasPan()
    {
        return !empty($this->pan_number);
    }

    public function hasGst()
    {
        return !empty($this->gst_number);
    }

    public function hasAadhaar()
    {
        return !empty($this->aadhaar_number);
    }

    public function hasImportExportCode()
    {
        return !empty($this->import_export_code);
    }

    public function hasFssaiLicense()
    {
        return !empty($this->fssai_license);
    }
}