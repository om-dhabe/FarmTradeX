<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SupplierPaymentRecord extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'order_id',
        'trader_order_id',
        'trader_id',
        'bank_detail_id',
        'order_amount',
        'commission_percentage',
        'commission_amount',
        'net_payable',
        'payment_status',
        'payment_requested',
        'payment_requested_at',
        'payment_request_remarks',
        'admin_approved',
        'approved_by',
        'approved_at',
        'approval_remarks',
        'is_rejected',
        'rejected_by',
        'rejected_at',
        'rejection_reason',
        'hold_reason',
        'payment_due_date',
        'payment_date',
        'payment_reference',
        'payment_transaction_id',
        'utr_number',
        'payment_method',
        'payment_remarks',
        'goods_received_confirmed',
        'goods_received_date',
        'goods_receipt_notes',
        'processed_by',
        'processed_at',
    ];

    protected $casts = [
        'order_amount' => 'decimal:2',
        'commission_percentage' => 'decimal:2',
        'commission_amount' => 'decimal:2',
        'net_payable' => 'decimal:2',
        'payment_requested' => 'boolean',
        'payment_requested_at' => 'datetime',
        'admin_approved' => 'boolean',
        'approved_at' => 'datetime',
        'is_rejected' => 'boolean',
        'rejected_at' => 'datetime',
        'payment_due_date' => 'date',
        'payment_date' => 'date',
        'goods_received_confirmed' => 'boolean',
        'goods_received_date' => 'date',
        'processed_at' => 'datetime',
    ];

    // Payment status constants
    public const STATUS_PENDING = 'pending';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_PAID = 'paid';
    public const STATUS_ON_HOLD = 'on_hold';

    // Payment method constants
    public const METHOD_NEFT = 'neft';
    public const METHOD_RTGS = 'rtgs';
    public const METHOD_IMPS = 'imps';
    public const METHOD_UPI = 'upi';
    public const METHOD_CHEQUE = 'cheque';
    public const METHOD_ONLINE = 'online';

    /**
     * Get the order
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the trader order (supplier order)
     */
    public function traderOrder(): BelongsTo
    {
        return $this->belongsTo(TraderOrder::class, 'trader_order_id');
    }

    /**
     * Get the trader (supplier)
     */
    public function trader(): BelongsTo
    {
        return $this->belongsTo(Trader::class, 'trader_id');
    }

    /**
     * Get the bank detail for payment
     */
    public function bankDetail(): BelongsTo
    {
        return $this->belongsTo(BankDetail::class, 'bank_detail_id');
    }

    /**
     * Get payment transaction if paid online
     */
    public function paymentTransaction(): BelongsTo
    {
        return $this->belongsTo(PaymentTransaction::class, 'payment_transaction_id');
    }

    /**
     * Get admin who approved
     */
    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(AdminUser::class, 'approved_by');
    }

    /**
     * Get admin who rejected
     */
    public function rejectedBy(): BelongsTo
    {
        return $this->belongsTo(AdminUser::class, 'rejected_by');
    }

    /**
     * Get admin who processed payment
     */
    public function processedBy(): BelongsTo
    {
        return $this->belongsTo(AdminUser::class, 'processed_by');
    }

    /**
     * Calculate payment after commission
     */
    public function calculateNetPayable(): void
    {
        $orderAmt = $this->order_amount ?? 0;
        $commissionPct = $this->commission_percentage ?? 0;
        $commissionAmt = round(($orderAmt * $commissionPct) / 100, 2);

        $this->setAttribute('commission_amount', $commissionAmt);
        $this->setAttribute('net_payable', round($orderAmt - $commissionAmt, 2));
    }

    /**
     * Request payment by supplier
     */
    public function requestPayment(string $remarks = null): void
    {
        $this->payment_requested = true;
        $this->payment_requested_at = now();
        if ($remarks) {
            $this->payment_request_remarks = $remarks;
        }
        $this->payment_status = self::STATUS_PROCESSING;
        $this->save();
    }

    /**
     * Approve payment by admin
     */
    public function approvePayment(int $adminId, string $remarks = null): void
    {
        $this->admin_approved = true;
        $this->approved_by = $adminId;
        $this->approved_at = now();
        if ($remarks) {
            $this->approval_remarks = $remarks;
        }
        $this->is_rejected = false;
        $this->save();
    }

    /**
     * Reject payment by admin
     */
    public function rejectPayment(int $adminId, string $reason): void
    {
        $this->is_rejected = true;
        $this->rejected_by = $adminId;
        $this->rejected_at = now();
        $this->rejection_reason = $reason;
        $this->admin_approved = false;
        $this->payment_requested = false;
        $this->payment_status = self::STATUS_PENDING;
        $this->save();
    }

    /**
     * Mark payment as completed
     */
    public function markAsPaid(int $adminId, string $reference, string $method = self::METHOD_NEFT): void
    {
        $this->payment_status = self::STATUS_PAID;
        $this->payment_date = now();
        $this->payment_reference = $reference;
        $this->payment_method = $method;
        $this->processed_by = $adminId;
        $this->processed_at = now();
        $this->save();
    }

    /**
     * Put payment on hold
     */
    public function putOnHold(string $reason): void
    {
        $this->payment_status = self::STATUS_ON_HOLD;
        $this->hold_reason = $reason;
        $this->save();
    }

    /**
     * Confirm goods received by buyer
     */
    public function confirmGoodsReceived(string $notes = null): void
    {
        $this->goods_received_confirmed = true;
        $this->goods_received_date = now();
        if ($notes) {
            $this->goods_receipt_notes = $notes;
        }
        $this->save();
    }

    /**
     * Calculate payment due date
     */
    public function calculatePaymentDueDate(int $daysAfterReceipt = 7): void
    {
        if ($this->goods_received_date) {
            $dueDate = \Carbon\Carbon::parse($this->goods_received_date)->addDays($daysAfterReceipt);
            $this->payment_due_date = $dueDate;
            $this->save();
        }
    }

    /**
     * Check if payment is pending
     */
    public function isPending(): bool
    {
        return $this->payment_status === self::STATUS_PENDING;
    }

    /**
     * Check if payment is paid
     */
    public function isPaid(): bool
    {
        return $this->payment_status === self::STATUS_PAID;
    }

    /**
     * Check if payment is overdue
     */
    public function isOverdue(): bool
    {
        return $this->payment_due_date &&
            $this->payment_due_date < now() &&
            !$this->isPaid();
    }

    /**
     * Check if goods received
     */
    public function isGoodsReceived(): bool
    {
        return $this->goods_received_confirmed;
    }

    /**
     * Check if payment is requested
     */
    public function isPaymentRequested(): bool
    {
        return $this->payment_requested;
    }

    /**
     * Check if approved by admin
     */
    public function isAdminApproved(): bool
    {
        return $this->admin_approved;
    }

    /**
     * Get status badge color
     */
    public function getStatusBadgeAttribute(): string
    {
        return match ($this->payment_status) {
            self::STATUS_PAID => 'success',
            self::STATUS_PROCESSING => 'info',
            self::STATUS_PENDING => 'warning',
            self::STATUS_ON_HOLD => 'danger',
            default => 'secondary',
        };
    }

    /**
     * Get status label
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->payment_status) {
            self::STATUS_PENDING => 'Pending',
            self::STATUS_PROCESSING => 'Processing',
            self::STATUS_PAID => 'Paid',
            self::STATUS_ON_HOLD => 'On Hold',
            default => 'Unknown',
        };
    }

    /**
     * Scope for pending payments
     */
    public function scopePending($query)
    {
        return $query->where('payment_status', self::STATUS_PENDING);
    }

    /**
     * Scope for paid payments
     */
    public function scopePaid($query)
    {
        return $query->where('payment_status', self::STATUS_PAID);
    }

    /**
     * Scope for requested payments
     */
    public function scopeRequested($query)
    {
        return $query->where('payment_requested', true);
    }

    /**
     * Scope for approved payments
     */
    public function scopeApproved($query)
    {
        return $query->where('admin_approved', true);
    }

    /**
     * Scope for overdue payments
     */
    public function scopeOverdue($query)
    {
        return $query->whereNotNull('payment_due_date')
            ->where('payment_due_date', '<', now())
            ->where('payment_status', '!=', self::STATUS_PAID);
    }

    /**
     * Scope for trader's payments
     */
    public function scopeForTrader($query, int $traderId)
    {
        return $query->where('trader_id', $traderId);
    }
    
    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();
        
        static::created(function ($paymentRecord) {
            // Dispatch commission deducted event when payment record is created with commission
            if ($paymentRecord->commission_amount > 0) {
                event(new \App\Events\CommissionDeducted($paymentRecord));
            }
        });
    }
}
