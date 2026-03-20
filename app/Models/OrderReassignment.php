<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderReassignment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'order_id',
        'trader_order_id',
        'original_seller_id',
        'new_seller_id',
        'buyer_id',
        'admin_id',
        'original_amount',
        'new_amount',
        'price_difference',
        'buyer_consent_status',
        'buyer_consent_requested_at',
        'buyer_consent_responded_at',
        'buyer_remarks',
        'admin_reason',
        'admin_remarks',
        'seller_failure_reason',
        'seller_failure_reported_at',
        'status',
        'completed_at',
        'cancelled_at',
    ];

    protected $casts = [
        'original_amount' => 'decimal:2',
        'new_amount' => 'decimal:2',
        'price_difference' => 'decimal:2',
        'buyer_consent_requested_at' => 'datetime',
        'buyer_consent_responded_at' => 'datetime',
        'seller_failure_reported_at' => 'datetime',
        'completed_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    // Status constants
    public const STATUS_PENDING_CONSENT = 'pending_consent';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    // Buyer consent status constants
    public const CONSENT_PENDING = 'pending';
    public const CONSENT_APPROVED = 'approved';
    public const CONSENT_REJECTED = 'rejected';

    /**
     * Get the order
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the trader order
     */
    public function traderOrder(): BelongsTo
    {
        return $this->belongsTo(TraderOrder::class);
    }

    /**
     * Get the original seller
     */
    public function originalSeller(): BelongsTo
    {
        return $this->belongsTo(Trader::class, 'original_seller_id');
    }

    /**
     * Get the new seller
     */
    public function newSeller(): BelongsTo
    {
        return $this->belongsTo(Trader::class, 'new_seller_id');
    }

    /**
     * Get the buyer
     */
    public function buyer(): BelongsTo
    {
        return $this->belongsTo(Trader::class, 'buyer_id');
    }

    /**
     * Get the admin who initiated reassignment
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(AdminUser::class, 'admin_id');
    }

    /**
     * Check if buyer consent is pending
     */
    public function isConsentPending(): bool
    {
        return $this->buyer_consent_status === self::CONSENT_PENDING;
    }

    /**
     * Check if buyer approved
     */
    public function isConsentApproved(): bool
    {
        return $this->buyer_consent_status === self::CONSENT_APPROVED;
    }

    /**
     * Check if buyer rejected
     */
    public function isConsentRejected(): bool
    {
        return $this->buyer_consent_status === self::CONSENT_REJECTED;
    }

    /**
     * Check if there's a price increase
     */
    public function hasPriceIncrease(): bool
    {
        return $this->price_difference > 0;
    }

    /**
     * Check if there's a price decrease
     */
    public function hasPriceDecrease(): bool
    {
        return $this->price_difference < 0;
    }

    /**
     * Get price difference label
     */
    public function getPriceDifferenceLabel(): string
    {
        if ($this->price_difference > 0) {
            return '+₹' . number_format($this->price_difference, 2);
        } elseif ($this->price_difference < 0) {
            return '-₹' . number_format(abs($this->price_difference), 2);
        }
        return 'No change';
    }

    /**
     * Approve buyer consent
     */
    public function approveBuyerConsent(string $remarks = null): void
    {
        $this->update([
            'buyer_consent_status' => self::CONSENT_APPROVED,
            'buyer_consent_responded_at' => now(),
            'buyer_remarks' => $remarks,
            'status' => self::STATUS_APPROVED,
        ]);
    }

    /**
     * Reject buyer consent
     */
    public function rejectBuyerConsent(string $remarks): void
    {
        $this->update([
            'buyer_consent_status' => self::CONSENT_REJECTED,
            'buyer_consent_responded_at' => now(),
            'buyer_remarks' => $remarks,
            'status' => self::STATUS_REJECTED,
        ]);
    }

    /**
     * Mark as completed
     */
    public function markAsCompleted(): void
    {
        $this->update([
            'status' => self::STATUS_COMPLETED,
            'completed_at' => now(),
        ]);
    }

    /**
     * Scope for pending consent
     */
    public function scopePendingConsent($query)
    {
        return $query->where('buyer_consent_status', self::CONSENT_PENDING);
    }

    /**
     * Scope for approved
     */
    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }
}
