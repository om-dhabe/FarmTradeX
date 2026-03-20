<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Penalty extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'order_id',
        'provisional_po_id',
        'refund_id',
        'trader_id',
        'penalized_party',
        'penalty_number',
        'penalty_date',
        'order_amount',
        'penalty_percentage',
        'penalty_amount',
        'gst_on_penalty',
        'total_penalty',
        'penalty_type',
        'penalty_reason',
        'status',
        'deducted_at',
        'deducted_by',
        'waived_at',
        'waived_by',
        'waiver_reason',
        'is_disputed',
        'dispute_reason',
        'disputed_at',
        'admin_remarks',
    ];

    protected $casts = [
        'penalty_date' => 'date',
        'order_amount' => 'decimal:2',
        'penalty_percentage' => 'decimal:2',
        'penalty_amount' => 'decimal:2',
        'gst_on_penalty' => 'decimal:2',
        'total_penalty' => 'decimal:2',
        'deducted_at' => 'datetime',
        'waived_at' => 'datetime',
        'disputed_at' => 'datetime',
        'is_disputed' => 'boolean',
    ];

    // Penalty type constants
    public const TYPE_CANCELLATION_AFTER_PAYMENT = 'cancellation_after_payment';
    public const TYPE_CANCELLATION_AFTER_DISPATCH = 'cancellation_after_dispatch';
    public const TYPE_LATE_DELIVERY = 'late_delivery';
    public const TYPE_QUALITY_ISSUE = 'quality_issue';
    public const TYPE_BREACH_OF_TERMS = 'breach_of_terms';
    public const TYPE_OTHER = 'other';

    // Status constants
    public const STATUS_PENDING = 'pending';
    public const STATUS_DEDUCTED = 'deducted';
    public const STATUS_WAIVED = 'waived';
    public const STATUS_DISPUTED = 'disputed';

    // Party constants
    public const PARTY_BUYER = 'buyer';
    public const PARTY_SELLER = 'seller';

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
     * Get associated refund
     */
    public function refund(): BelongsTo
    {
        return $this->belongsTo(Refund::class);
    }

    /**
     * Get the penalized trader
     */
    public function trader(): BelongsTo
    {
        return $this->belongsTo(Trader::class, 'trader_id');
    }

    /**
     * Get admin who deducted
     */
    public function deductedByAdmin(): BelongsTo
    {
        return $this->belongsTo(AdminUser::class, 'deducted_by');
    }

    /**
     * Get admin who waived
     */
    public function waivedByAdmin(): BelongsTo
    {
        return $this->belongsTo(AdminUser::class, 'waived_by');
    }

    /**
     * Generate unique penalty number
     * Format: PN-YYYYMMDD-XXXXX
     */
    public static function generatePenaltyNumber(): string
    {
        $date = now()->format('Ymd');
        $lastPenalty = static::whereDate('created_at', now()->toDateString())
            ->orderBy('id', 'desc')
            ->first();

        $sequence = $lastPenalty ? (intval(substr($lastPenalty->penalty_number, -5)) + 1) : 1;

        return 'PN-' . $date . '-' . str_pad($sequence, 5, '0', STR_PAD_LEFT);
    }

    /**
     * Calculate penalty with GST
     */
    public function calculatePenalty(float $orderAmount, float $penaltyPercentage, bool $includeGst = false): void
    {
        $this->order_amount = $orderAmount;
        $this->penalty_percentage = $penaltyPercentage;
        $this->penalty_amount = round(($orderAmount * $penaltyPercentage) / 100, 2);

        if ($includeGst) {
            $this->gst_on_penalty = round(($this->penalty_amount * 18) / 100, 2);
        } else {
            $this->gst_on_penalty = 0;
        }

        $this->setAttribute('total_penalty', $this->penalty_amount + $this->gst_on_penalty);
    }

    /**
     * Mark as deducted
     */
    public function markAsDeducted(int $adminId): void
    {
        $this->status = self::STATUS_DEDUCTED;
        $this->deducted_by = $adminId;
        $this->deducted_at = now();
        $this->save();
    }

    /**
     * Mark as waived
     */
    public function markAsWaived(int $adminId, string $reason): void
    {
        $this->status = self::STATUS_WAIVED;
        $this->waived_by = $adminId;
        $this->waived_at = now();
        $this->waiver_reason = $reason;
        $this->save();
    }

    /**
     * Mark as disputed
     */
    public function markAsDisputed(string $reason): void
    {
        $this->is_disputed = true;
        $this->status = self::STATUS_DISPUTED;
        $this->disputed_at = now();
        $this->dispute_reason = $reason;
        $this->save();
    }

    /**
     * Get status badge color
     */
    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_DEDUCTED => 'danger',
            self::STATUS_WAIVED => 'success',
            self::STATUS_PENDING => 'warning',
            self::STATUS_DISPUTED => 'info',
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
            self::STATUS_DEDUCTED => 'Deducted',
            self::STATUS_WAIVED => 'Waived',
            self::STATUS_DISPUTED => 'Disputed',
            default => 'Unknown',
        };
    }

    /**
     * Scope for pending penalties
     */
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    /**
     * Scope for deducted penalties
     */
    public function scopeDeducted($query)
    {
        return $query->where('status', self::STATUS_DEDUCTED);
    }

    /**
     * Scope for disputed penalties
     */
    public function scopeDisputed($query)
    {
        return $query->where('is_disputed', true);
    }

    /**
     * Scope for trader's penalties
     */
    public function scopeForTrader($query, int $traderId)
    {
        return $query->where('trader_id', $traderId);
    }
}
