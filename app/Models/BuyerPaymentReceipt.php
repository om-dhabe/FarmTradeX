<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class BuyerPaymentReceipt extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'provisional_po_id',
        'order_id',
        'buyer_id',
        'receipt_number',
        'receipt_date',
        'received_amount',
        'order_subtotal',
        'commission_rate',
        'commission_amount',
        'net_payable',
        'payment_mode',
        'reference_number',
        'bank_name',
        'instrument_date',
        'verification_status',
        'verified_by',
        'verified_at',
        'verification_remarks',
        'remarks',
        'attachment_path',
        'created_by',
        'submitted_by',
        'submitted_at',
    ];

    protected $casts = [
        'receipt_date' => 'date',
        'received_amount' => 'decimal:2',
        'order_subtotal' => 'decimal:2',
        'commission_rate' => 'decimal:2',
        'commission_amount' => 'decimal:2',
        'net_payable' => 'decimal:2',
        'instrument_date' => 'date',
        'verified_at' => 'datetime',
        'submitted_at' => 'datetime',
    ];

    /**
     * Verification status constants
     */
    public const STATUS_PENDING = 'pending';
    public const STATUS_VERIFIED = 'verified';
    public const STATUS_REJECTED = 'rejected';

    /**
     * Payment mode constants
     */
    public const MODE_BANK_TRANSFER = 'bank_transfer';
    public const MODE_NEFT = 'neft';
    public const MODE_RTGS = 'rtgs';
    public const MODE_IMPS = 'imps';
    public const MODE_CHEQUE = 'cheque';
    public const MODE_DD = 'demand_draft';
    public const MODE_UPI = 'upi';
    public const MODE_CASH = 'cash';

    /**
     * Get the provisional PO this payment is for
     */
    public function provisionalPo(): BelongsTo
    {
        return $this->belongsTo(ProvisionalPO::class, 'provisional_po_id');
    }

    /**
     * Get the order (after PO conversion)
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    /**
     * Get the buyer who made the payment
     */
    public function buyer(): BelongsTo
    {
        return $this->belongsTo(Trader::class, 'buyer_id');
    }

    /**
     * Get the buyer who submitted the payment proof
     */
    public function submittedBy(): BelongsTo
    {
        return $this->belongsTo(Trader::class, 'submitted_by');
    }

    /**
     * Get the admin who verified the payment
     */
    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(AdminUser::class, 'verified_by');
    }

    /**
     * Get the admin who created the receipt
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(AdminUser::class, 'created_by');
    }

    /**
     * Generate unique receipt number
     * Format: BR-YYYYMMDD-XXXXX
     */
    public static function generateReceiptNumber(): string
    {
        $date = now()->format('Ymd');
        $lastReceipt = static::whereDate('created_at', now()->toDateString())
            ->orderBy('id', 'desc')
            ->first();

        $sequence = $lastReceipt ? (intval(substr($lastReceipt->receipt_number, -5)) + 1) : 1;

        return 'BR-' . $date . '-' . str_pad($sequence, 5, '0', STR_PAD_LEFT);
    }

    /**
     * Calculate commission based on subcategory margin
     */
    public function calculateCommission(float $orderSubtotal, float $commissionRate): void
    {
        $this->order_subtotal = $orderSubtotal;
        $this->commission_rate = $commissionRate;
        $this->commission_amount = round($orderSubtotal * ($commissionRate / 100), 2);
        $this->net_payable = round($orderSubtotal - $this->commission_amount, 2);
    }

    /**
     * Check if payment is pending verification
     */
    public function isPending(): bool
    {
        return $this->verification_status === self::STATUS_PENDING;
    }

    /**
     * Check if payment is verified
     */
    public function isVerified(): bool
    {
        return $this->verification_status === self::STATUS_VERIFIED;
    }

    /**
     * Check if payment is rejected
     */
    public function isRejected(): bool
    {
        return $this->verification_status === self::STATUS_REJECTED;
    }

    /**
     * Mark payment as verified
     */
    public function markAsVerified(int $adminId, string $remarks = null): void
    {
        $this->verification_status = self::STATUS_VERIFIED;
        $this->verified_by = $adminId;
        $this->verified_at = now();
        $this->verification_remarks = $remarks;
        $this->save();
    }

    /**
     * Mark payment as rejected
     */
    public function markAsRejected(int $adminId, string $reason): void
    {
        $this->verification_status = self::STATUS_REJECTED;
        $this->verified_by = $adminId;
        $this->verified_at = now();
        $this->verification_remarks = $reason;
        $this->save();
    }

    /**
     * Get payment proof URL
     */
    public function getAttachmentUrlAttribute(): ?string
    {
        if (!$this->attachment_path) {
            return null;
        }

        return asset('storage/' . $this->attachment_path);
    }

    /**
     * Get verification status badge color
     */
    public function getStatusBadgeAttribute(): string
    {
        return match ($this->verification_status) {
            self::STATUS_PENDING => 'warning',
            self::STATUS_VERIFIED => 'success',
            self::STATUS_REJECTED => 'danger',
            default => 'secondary',
        };
    }

    /**
     * Get verification status label
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->verification_status) {
            self::STATUS_PENDING => 'Pending Verification',
            self::STATUS_VERIFIED => 'Verified',
            self::STATUS_REJECTED => 'Rejected',
            default => 'Unknown',
        };
    }

    /**
     * Scope for pending receipts
     */
    public function scopePending($query)
    {
        return $query->where('verification_status', self::STATUS_PENDING);
    }

    /**
     * Scope for verified receipts
     */
    public function scopeVerified($query)
    {
        return $query->where('verification_status', self::STATUS_VERIFIED);
    }

    /**
     * Scope for rejected receipts
     */
    public function scopeRejected($query)
    {
        return $query->where('verification_status', self::STATUS_REJECTED);
    }

    /**
     * Scope for buyer's receipts
     */
    public function scopeForBuyer($query, int $buyerId)
    {
        return $query->where('buyer_id', $buyerId);
    }

    /**
     * Scope for PO's receipts
     */
    public function scopeForProvisionalPo($query, int $poId)
    {
        return $query->where('provisional_po_id', $poId);
    }
}
