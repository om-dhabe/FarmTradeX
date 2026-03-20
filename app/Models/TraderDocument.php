<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class TraderDocument extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'trader_id',
        'document_type',
        'document_number',
        'document_name',
        'file_path',
        'file_name',
        'file_type',
        'file_size',
        'verification_status',
        'rejection_reason',
        'admin_remarks',
        'verified_by',
        'verified_at',
        'uploaded_by',
        'uploaded_from_ip',
        'is_active',
        'expiry_date',
        'metadata',
    ];

    protected $casts = [
        'verification_status' => 'integer',
        'is_active' => 'boolean',
        'verified_at' => 'datetime',
        'expiry_date' => 'date',
        'metadata' => 'array',
        'file_size' => 'integer',
    ];

    protected $dates = ['deleted_at'];

    // Document Type Constants
    const DOC_PAN_CARD = 'pan_card';
    const DOC_GST_CERTIFICATE = 'gst_certificate';
    const DOC_AADHAAR_CARD = 'aadhaar_card';
    const DOC_CANCELLED_CHEQUE = 'cancelled_cheque';
    const DOC_BUSINESS_PROOF = 'business_proof';
    const DOC_INCORPORATION_CERT = 'incorporation_certificate';
    const DOC_PARTNERSHIP_DEED = 'partnership_deed';
    const DOC_FSSAI_LICENSE = 'fssai_license';
    const DOC_APMC_LICENSE = 'apmc_license';
    const DOC_IEC_CERTIFICATE = 'iec_certificate';
    const DOC_KISAN_CARD = 'kisan_card';
    const DOC_ADDRESS_PROOF = 'address_proof';
    const DOC_BANK_STATEMENT = 'bank_statement';
    const DOC_OTHER = 'other';

    // Verification Status Constants
    const STATUS_PENDING = 0;
    const STATUS_VERIFIED = 1;
    const STATUS_REJECTED = 2;

    /**
     * Get all document types
     */
    public static function getDocumentTypes()
    {
        return [
            self::DOC_PAN_CARD => 'PAN Card',
            self::DOC_GST_CERTIFICATE => 'GST Certificate',
            self::DOC_AADHAAR_CARD => 'Aadhaar Card',
            self::DOC_CANCELLED_CHEQUE => 'Cancelled Cheque',
            self::DOC_BUSINESS_PROOF => 'Business Proof',
            self::DOC_INCORPORATION_CERT => 'Incorporation Certificate',
            self::DOC_PARTNERSHIP_DEED => 'Partnership Deed',
            self::DOC_FSSAI_LICENSE => 'FSSAI License',
            self::DOC_APMC_LICENSE => 'APMC License',
            self::DOC_IEC_CERTIFICATE => 'Import Export Code',
            self::DOC_KISAN_CARD => 'Kisan Credit Card',
            self::DOC_ADDRESS_PROOF => 'Address Proof',
            self::DOC_BANK_STATEMENT => 'Bank Statement',
            self::DOC_OTHER => 'Other Document',
        ];
    }

    /**
     * Get required documents for trader type
     */
    public static function getRequiredDocuments($traderType)
    {
        $required = [
            self::DOC_PAN_CARD,
            self::DOC_AADHAAR_CARD,
            self::DOC_CANCELLED_CHEQUE,
        ];

        // Add GST for GST registered traders
        if ($traderType != Trader::TYPE_NON_GST) {
            $required[] = self::DOC_GST_CERTIFICATE;
        }

        return $required;
    }

    /**
     * Get verification status options
     */
    public static function getVerificationStatuses()
    {
        return [
            self::STATUS_PENDING => 'Uploaded - Pending Review',
            self::STATUS_VERIFIED => 'Verified',
            self::STATUS_REJECTED => 'Rejected',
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

    public function uploadedBy()
    {
        return $this->belongsTo(Trader::class, 'uploaded_by');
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

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->whereNull('deleted_at');
    }

    public function scopeByType($query, $documentType)
    {
        return $query->where('document_type', $documentType);
    }

    public function scopeExpiringSoon($query, $days = 30)
    {
        return $query->whereNotNull('expiry_date')
            ->whereBetween('expiry_date', [now(), now()->addDays($days)]);
    }

    public function scopeExpired($query)
    {
        return $query->whereNotNull('expiry_date')
            ->where('expiry_date', '<', now());
    }

    // Accessors
    public function getDocumentTypeNameAttribute()
    {
        $types = self::getDocumentTypes();
        return $types[$this->document_type] ?? $this->document_type;
    }

    public function getVerificationStatusNameAttribute()
    {
        $statuses = self::getVerificationStatuses();
        return $statuses[$this->verification_status] ?? 'Unknown';
    }

    public function getFileSizeFormattedAttribute()
    {
        if (!$this->file_size) {
            return 'Unknown';
        }

        $bytes = $this->file_size;
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        }
        return $bytes . ' bytes';
    }

    public function getFileUrlAttribute()
    {
        if ($this->file_path && Storage::disk('public')->exists($this->file_path)) {
            return Storage::disk('public')->url($this->file_path);
        }
        return null;
    }

    public function getIsExpiredAttribute()
    {
        return $this->expiry_date && $this->expiry_date->isPast();
    }

    public function getIsExpiringSoonAttribute()
    {
        if (!$this->expiry_date) {
            return false;
        }
        return $this->expiry_date->isFuture() && $this->expiry_date->diffInDays() <= 30;
    }

    // Helper Methods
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

    public function verify($adminUserId = null, $remarks = null)
    {
        $this->update([
            'verification_status' => self::STATUS_VERIFIED,
            'verified_by' => $adminUserId,
            'verified_at' => now(),
            'admin_remarks' => $remarks,
            'rejection_reason' => null,
        ]);
    }

    public function reject($reason, $adminUserId = null)
    {
        $this->update([
            'verification_status' => self::STATUS_REJECTED,
            'rejection_reason' => $reason,
            'verified_by' => $adminUserId,
            'verified_at' => now(),
        ]);
    }

    public function resetVerification()
    {
        $this->update([
            'verification_status' => self::STATUS_PENDING,
            'verified_by' => null,
            'verified_at' => null,
            'rejection_reason' => null,
            'admin_remarks' => null,
        ]);
    }

    /**
     * Delete document file from storage
     */
    public function deleteFile()
    {
        if ($this->file_path && Storage::disk('public')->exists($this->file_path)) {
            Storage::disk('public')->delete($this->file_path);
        }
    }

    /**
     * Boot method - auto delete file on model delete
     */
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($document) {
            $document->deleteFile();
        });
    }
}
