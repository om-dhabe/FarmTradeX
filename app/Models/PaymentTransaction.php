<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class PaymentTransaction extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'provisional_po_id',
        'order_id',
        'buyer_id',
        'payment_gateway_id',
        'gateway_code',
        'transaction_id',
        'gateway_transaction_id',
        'gateway_order_id',
        'gateway_payment_id',
        'amount',
        'gateway_fee',
        'net_amount',
        'currency',
        'status',
        'payment_method',
        'payment_method_details',
        'initiated_at',
        'completed_at',
        'failed_at',
        'gateway_request',
        'gateway_response',
        'callback_url',
        'return_url',
        'error_code',
        'error_message',
        'retry_count',
        'customer_name',
        'customer_email',
        'customer_phone',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'gateway_fee' => 'decimal:2',
        'net_amount' => 'decimal:2',
        'payment_method_details' => 'array',
        'gateway_request' => 'array',
        'gateway_response' => 'array',
        'initiated_at' => 'datetime',
        'completed_at' => 'datetime',
        'failed_at' => 'datetime',
    ];

    // Status constants
    public const STATUS_INITIATED = 'initiated';
    public const STATUS_PENDING = 'pending';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_SUCCESS = 'success';
    public const STATUS_FAILED = 'failed';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_REFUNDED = 'refunded';
    public const STATUS_PARTIALLY_REFUNDED = 'partially_refunded';

    // Payment method constants
    public const METHOD_UPI = 'upi';
    public const METHOD_NETBANKING = 'netbanking';
    public const METHOD_CARD = 'card';
    public const METHOD_WALLET = 'wallet';
    public const METHOD_NEFT = 'neft';
    public const METHOD_RTGS = 'rtgs';
    public const METHOD_IMPS = 'imps';

    /**
     * Get the provisional PO
     */
    public function provisionalPo(): BelongsTo
    {
        return $this->belongsTo(ProvisionalPO::class, 'provisional_po_id');
    }

    /**
     * Get the order
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the buyer
     */
    public function buyer(): BelongsTo
    {
        return $this->belongsTo(Trader::class, 'buyer_id');
    }

    /**
     * Get the payment gateway
     */
    public function gateway(): BelongsTo
    {
        return $this->belongsTo(PaymentGateway::class, 'payment_gateway_id');
    }

    /**
     * Get associated refund if any
     */
    public function refund(): HasOne
    {
        return $this->hasOne(Refund::class, 'payment_transaction_id');
    }

    /**
     * Generate unique transaction ID
     * Format: TXN-YYYYMMDD-HHMMSS-XXXXX
     */
    public static function generateTransactionId(): string
    {
        $timestamp = now()->format('Ymd-His');
        $random = strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 5));
        return "TXN-{$timestamp}-{$random}";
    }

    /**
     * Check if transaction is successful
     */
    public function isSuccessful(): bool
    {
        return $this->status === self::STATUS_SUCCESS;
    }

    /**
     * Check if transaction is pending
     */
    public function isPending(): bool
    {
        return in_array($this->status, [self::STATUS_INITIATED, self::STATUS_PENDING, self::STATUS_PROCESSING]);
    }

    /**
     * Check if transaction has failed
     */
    public function hasFailed(): bool
    {
        return in_array($this->status, [self::STATUS_FAILED, self::STATUS_CANCELLED]);
    }

    /**
     * Check if transaction can be retried
     */
    public function canRetry(): bool
    {
        return $this->hasFailed() && $this->retry_count < 3;
    }

    /**
     * Mark as successful
     */
    public function markAsSuccessful(array $gatewayResponse = []): void
    {
        $this->status = self::STATUS_SUCCESS;
        $this->completed_at = now();
        if (!empty($gatewayResponse)) {
            $this->gateway_response = $gatewayResponse;
        }
        $this->save();
    }

    /**
     * Mark as failed
     */
    public function markAsFailed(string $errorCode, string $errorMessage, array $gatewayResponse = []): void
    {
        $this->status = self::STATUS_FAILED;
        $this->failed_at = now();
        $this->error_code = $errorCode;
        $this->error_message = $errorMessage;
        if (!empty($gatewayResponse)) {
            $this->gateway_response = $gatewayResponse;
        }
        $this->save();
    }

    /**
     * Increment retry count
     */
    public function incrementRetry(): void
    {
        $this->retry_count++;
        $this->save();
    }

    /**
     * Get status badge color
     */
    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_SUCCESS => 'success',
            self::STATUS_PENDING, self::STATUS_PROCESSING => 'warning',
            self::STATUS_INITIATED => 'info',
            self::STATUS_FAILED, self::STATUS_CANCELLED => 'danger',
            self::STATUS_REFUNDED, self::STATUS_PARTIALLY_REFUNDED => 'secondary',
            default => 'dark',
        };
    }

    /**
     * Get status label
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_INITIATED => 'Initiated',
            self::STATUS_PENDING => 'Pending',
            self::STATUS_PROCESSING => 'Processing',
            self::STATUS_SUCCESS => 'Success',
            self::STATUS_FAILED => 'Failed',
            self::STATUS_CANCELLED => 'Cancelled',
            self::STATUS_REFUNDED => 'Refunded',
            self::STATUS_PARTIALLY_REFUNDED => 'Partially Refunded',
            default => 'Unknown',
        };
    }

    /**
     * Scope for successful transactions
     */
    public function scopeSuccessful($query)
    {
        return $query->where('status', self::STATUS_SUCCESS);
    }

    /**
     * Scope for pending transactions
     */
    public function scopePending($query)
    {
        return $query->whereIn('status', [self::STATUS_INITIATED, self::STATUS_PENDING, self::STATUS_PROCESSING]);
    }

    /**
     * Scope for failed transactions
     */
    public function scopeFailed($query)
    {
        return $query->whereIn('status', [self::STATUS_FAILED, self::STATUS_CANCELLED]);
    }

    /**
     * Scope for buyer's transactions
     */
    public function scopeForBuyer($query, int $buyerId)
    {
        return $query->where('buyer_id', $buyerId);
    }

    /**
     * Scope for PO's transactions
     */
    public function scopeForProvisionalPo($query, int $poId)
    {
        return $query->where('provisional_po_id', $poId);
    }
}
