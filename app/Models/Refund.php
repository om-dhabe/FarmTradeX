<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Refund extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'order_id',
        'provisional_po_id',
        'buyer_id',
        'payment_transaction_id',
        'buyer_payment_receipt_id',
        'refund_number',
        'refund_date',
        'original_amount',
        'refund_amount',
        'penalty_amount',
        'processing_fee',
        'net_refund',
        'refund_type',
        'status',
        'refund_method',
        'refund_reference',
        'gateway_refund_id',
        'gateway_refund_response',
        'bank_detail_id',
        'requested_at',
        'approved_at',
        'processed_at',
        'completed_at',
        'requested_by',
        'approved_by',
        'processed_by',
        'refund_reason',
        'admin_remarks',
        'rejection_reason',
    ];

    protected $casts = [
        'refund_date' => 'date',
        'original_amount' => 'decimal:2',
        'refund_amount' => 'decimal:2',
        'penalty_amount' => 'decimal:2',
        'processing_fee' => 'decimal:2',
        'net_refund' => 'decimal:2',
        'gateway_refund_response' => 'array',
        'requested_at' => 'datetime',
        'approved_at' => 'datetime',
        'processed_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    // Refund type constants
    public const TYPE_FULL = 'full';
    public const TYPE_PARTIAL = 'partial';
    public const TYPE_CANCELLATION = 'cancellation';
    public const TYPE_FORCE_CLOSE = 'force_close';
    public const TYPE_GOODS_RETURN = 'goods_return';

    // Status constants
    public const STATUS_PENDING = 'pending';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_FAILED = 'failed';
    public const STATUS_REJECTED = 'rejected';

    // Refund method constants
    public const METHOD_GATEWAY_REVERSAL = 'gateway_reversal';
    public const METHOD_BANK_TRANSFER = 'bank_transfer';
    public const METHOD_NEFT = 'neft';
    public const METHOD_RTGS = 'rtgs';
    public const METHOD_IMPS = 'imps';
    public const METHOD_UPI = 'upi';
    public const METHOD_CHEQUE = 'cheque';

    /**
     * Get the order
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the provisional PO
     */
    public function provisionalPo(): BelongsTo
    {
        return $this->belongsTo(ProvisionalPO::class, 'provisional_po_id');
    }

    /**
     * Get the buyer
     */
    public function buyer(): BelongsTo
    {
        return $this->belongsTo(Trader::class, 'buyer_id');
    }

    /**
     * Get the original payment transaction
     */
    public function paymentTransaction(): BelongsTo
    {
        return $this->belongsTo(PaymentTransaction::class, 'payment_transaction_id');
    }

    /**
     * Get the original payment receipt
     */
    public function buyerPaymentReceipt(): BelongsTo
    {
        return $this->belongsTo(BuyerPaymentReceipt::class, 'buyer_payment_receipt_id');
    }

    /**
     * Get the buyer's bank detail for refund
     */
    public function bankDetail(): BelongsTo
    {
        return $this->belongsTo(BankDetail::class, 'bank_detail_id');
    }

    /**
     * Get who requested the refund
     */
    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(Trader::class, 'requested_by');
    }

    /**
     * Get admin who approved
     */
    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(AdminUser::class, 'approved_by');
    }

    /**
     * Get admin who processed
     */
    public function processedBy(): BelongsTo
    {
        return $this->belongsTo(AdminUser::class, 'processed_by');
    }

    /**
     * Generate unique refund number
     * Format: RF-YYYYMMDD-XXXXX
     */
    public static function generateRefundNumber(): string
    {
        $date = now()->format('Ymd');
        $lastRefund = static::whereDate('created_at', now()->toDateString())
            ->orderBy('id', 'desc')
            ->first();

        $sequence = $lastRefund ? (intval(substr($lastRefund->refund_number, -5)) + 1) : 1;

        return 'RF-' . $date . '-' . str_pad($sequence, 5, '0', STR_PAD_LEFT);
    }

    /**
     * Calculate net refund amount
     */
    public function calculateNetRefund(): void
    {
        $refundAmt = $this->refund_amount ?? 0;
        $penaltyAmt = $this->penalty_amount ?? 0;
        $processingAmt = $this->processing_fee ?? 0;

        $this->setAttribute('net_refund', round($refundAmt - $penaltyAmt - $processingAmt, 2));
    }

    /**
     * Mark as approved
     */
    public function markAsApproved(int $adminId, string $remarks = null): void
    {
        $this->status = self::STATUS_APPROVED;
        $this->approved_by = $adminId;
        $this->approved_at = now();
        if ($remarks) {
            $this->admin_remarks = $remarks;
        }
        $this->save();
    }

    /**
     * Mark as completed
     */
    public function markAsCompleted(string $refundReference = null): void
    {
        $this->status = self::STATUS_COMPLETED;
        $this->completed_at = now();
        if ($refundReference) {
            $this->refund_reference = $refundReference;
        }
        $this->save();
        
        // Dispatch refund processed event
        event(new \App\Events\RefundProcessed($this));
    }

    /**
     * Mark as rejected
     */
    public function markAsRejected(int $adminId, string $reason): void
    {
        $this->status = self::STATUS_REJECTED;
        $this->approved_by = $adminId;
        $this->approved_at = now();
        $this->rejection_reason = $reason;
        $this->save();
    }

    /**
     * Check if refund is pending
     */
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Check if refund is completed
     */
    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    /**
     * Get status badge color
     */
    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_COMPLETED => 'success',
            self::STATUS_APPROVED, self::STATUS_PROCESSING => 'info',
            self::STATUS_PENDING => 'warning',
            self::STATUS_FAILED, self::STATUS_REJECTED => 'danger',
            default => 'secondary',
        };
    }

    /**
     * Get status label
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'Pending',
            self::STATUS_PROCESSING => 'Processing',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_COMPLETED => 'Completed',
            self::STATUS_FAILED => 'Failed',
            self::STATUS_REJECTED => 'Rejected',
            default => 'Unknown',
        };
    }

    /**
     * Scope for pending refunds
     */
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    /**
     * Scope for approved refunds
     */
    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    /**
     * Scope for completed refunds
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    /**
     * Scope for buyer's refunds
     */
    public function scopeForBuyer($query, int $buyerId)
    {
        return $query->where('buyer_id', $buyerId);
    }
}
