<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class CommissionVoucher extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'order_id',
        'trader_order_id',
        'trader_id',
        'voucher_number',
        'voucher_date',
        'order_subtotal',
        'commission_rate',
        'commission_amount',
        'gst_on_commission',
        'total_commission',
        'status',
        'sent_at',
        'acknowledged_at',
        'pdf_path',
        'remarks',
        'generated_by',
        'sent_by',
    ];

    protected $casts = [
        'voucher_date' => 'date',
        'order_subtotal' => 'decimal:2',
        'commission_rate' => 'decimal:2',
        'commission_amount' => 'decimal:2',
        'gst_on_commission' => 'decimal:2',
        'total_commission' => 'decimal:2',
        'sent_at' => 'datetime',
        'acknowledged_at' => 'datetime',
    ];

    // Status constants
    public const STATUS_DRAFT = 'draft';
    public const STATUS_GENERATED = 'generated';
    public const STATUS_SENT = 'sent';
    public const STATUS_ACKNOWLEDGED = 'acknowledged';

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
     * Get admin who generated
     */
    public function generatedBy(): BelongsTo
    {
        return $this->belongsTo(AdminUser::class, 'generated_by');
    }

    /**
     * Get admin who sent
     */
    public function sentBy(): BelongsTo
    {
        return $this->belongsTo(AdminUser::class, 'sent_by');
    }

    /**
     * Generate unique voucher number
     * Format: CV-YYYYMMDD-XXXXX
     */
    public static function generateVoucherNumber(): string
    {
        $date = now()->format('Ymd');
        $lastVoucher = static::whereDate('created_at', now()->toDateString())
            ->orderBy('id', 'desc')
            ->first();

        $sequence = $lastVoucher ? (intval(substr($lastVoucher->voucher_number, -5)) + 1) : 1;

        return 'CV-' . $date . '-' . str_pad($sequence, 5, '0', STR_PAD_LEFT);
    }

    /**
     * Calculate commission with GST
     */
    public function calculateCommission(float $orderSubtotal, float $commissionRate, bool $includeGst = true): void
    {
        $this->setAttribute('order_subtotal', $orderSubtotal);
        $this->setAttribute('commission_rate', $commissionRate);
        $commissionAmt = round(($orderSubtotal * $commissionRate) / 100, 2);
        $this->setAttribute('commission_amount', $commissionAmt);

        if ($includeGst) {
            $gstAmt = round(($commissionAmt * 18) / 100, 2);
            $this->setAttribute('gst_on_commission', $gstAmt);
            $this->setAttribute('total_commission', $commissionAmt + $gstAmt);
        } else {
            $this->setAttribute('gst_on_commission', 0);
            $this->setAttribute('total_commission', $commissionAmt);
        }
    }

    /**
     * Mark as sent
     */
    public function markAsSent(int $adminId): void
    {
        $this->status = self::STATUS_SENT;
        $this->sent_by = $adminId;
        $this->sent_at = now();
        $this->save();
    }

    /**
     * Mark as acknowledged
     */
    public function markAsAcknowledged(): void
    {
        $this->status = self::STATUS_ACKNOWLEDGED;
        $this->acknowledged_at = now();
        $this->save();
    }

    /**
     * Get PDF URL
     */
    public function getPdfUrlAttribute(): ?string
    {
        if (!$this->pdf_path) {
            return null;
        }
        return asset('storage/' . $this->pdf_path);
    }

    /**
     * Get status badge color
     */
    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_ACKNOWLEDGED => 'success',
            self::STATUS_SENT => 'info',
            self::STATUS_GENERATED => 'warning',
            self::STATUS_DRAFT => 'secondary',
            default => 'dark',
        };
    }

    /**
     * Get status label
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_DRAFT => 'Draft',
            self::STATUS_GENERATED => 'Generated',
            self::STATUS_SENT => 'Sent',
            self::STATUS_ACKNOWLEDGED => 'Acknowledged',
            default => 'Unknown',
        };
    }

    /**
     * Scope for generated vouchers
     */
    public function scopeGenerated($query)
    {
        return $query->whereIn('status', [self::STATUS_GENERATED, self::STATUS_SENT, self::STATUS_ACKNOWLEDGED]);
    }

    /**
     * Scope for sent vouchers
     */
    public function scopeSent($query)
    {
        return $query->whereIn('status', [self::STATUS_SENT, self::STATUS_ACKNOWLEDGED]);
    }

    /**
     * Scope for trader's vouchers
     */
    public function scopeForTrader($query, int $traderId)
    {
        return $query->where('trader_id', $traderId);
    }
}
