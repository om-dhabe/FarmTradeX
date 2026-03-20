<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AccountStatement extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'trader_id',
        'statement_number',
        'from_date',
        'to_date',
        'period_type',
        'opening_balance',
        'total_purchases',
        'total_sales',
        'total_payments_made',
        'total_payments_received',
        'total_refunds',
        'total_commission',
        'total_penalties',
        'closing_balance',
        'order_count',
        'payment_count',
        'refund_count',
        'status',
        'generated_at',
        'sent_at',
        'download_count',
        'last_downloaded_at',
        'pdf_path',
        'generated_by',
        'sent_by',
        'remarks',
    ];

    protected $casts = [
        'from_date' => 'date',
        'to_date' => 'date',
        'opening_balance' => 'decimal:2',
        'total_purchases' => 'decimal:2',
        'total_sales' => 'decimal:2',
        'total_payments_made' => 'decimal:2',
        'total_payments_received' => 'decimal:2',
        'total_refunds' => 'decimal:2',
        'total_commission' => 'decimal:2',
        'total_penalties' => 'decimal:2',
        'closing_balance' => 'decimal:2',
        'generated_at' => 'datetime',
        'sent_at' => 'datetime',
        'last_downloaded_at' => 'datetime',
    ];

    // Status constants
    public const STATUS_DRAFT = 'draft';
    public const STATUS_GENERATED = 'generated';
    public const STATUS_SENT = 'sent';
    public const STATUS_DOWNLOADED = 'downloaded';

    // Period type constants
    public const PERIOD_MONTHLY = 'monthly';
    public const PERIOD_QUARTERLY = 'quarterly';
    public const PERIOD_CUSTOM = 'custom';

    /**
     * Get the trader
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
     * Generate unique statement number
     * Format: AS-TRADERID-YYYYMM
     */
    public static function generateStatementNumber(int $traderId, $fromDate): string
    {
        $yearMonth = is_string($fromDate) ?
            date('Ym', strtotime($fromDate)) :
            $fromDate->format('Ym');

        return "AS-{$traderId}-{$yearMonth}";
    }

    /**
     * Calculate closing balance
     */
    public function calculateClosingBalance(): void
    {
        $opening = $this->opening_balance ?? 0;
        $purchases = $this->total_purchases ?? 0;
        $sales = $this->total_sales ?? 0;
        $paymentsMade = $this->total_payments_made ?? 0;
        $paymentsReceived = $this->total_payments_received ?? 0;
        $refunds = $this->total_refunds ?? 0;
        $commission = $this->total_commission ?? 0;
        $penalties = $this->total_penalties ?? 0;

        // For buyers: opening - purchases - payments_made + refunds
        // For sellers: opening + sales - commission + payments_received - penalties

        $closing = $opening + $sales + $paymentsReceived + $refunds -
            $purchases - $paymentsMade - $commission - $penalties;

        $this->setAttribute('closing_balance', round($closing, 2));
    }

    /**
     * Mark as generated
     */
    public function markAsGenerated(int $adminId): void
    {
        $this->status = self::STATUS_GENERATED;
        $this->generated_by = $adminId;
        $this->generated_at = now();
        $this->save();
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
     * Record download
     */
    public function recordDownload(): void
    {
        $this->download_count++;
        $this->last_downloaded_at = now();
        if ($this->status === self::STATUS_GENERATED || $this->status === self::STATUS_SENT) {
            $this->status = self::STATUS_DOWNLOADED;
        }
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
     * Get period label
     */
    public function getPeriodLabelAttribute(): string
    {
        return "{$this->from_date->format('d M Y')} to {$this->to_date->format('d M Y')}";
    }

    /**
     * Get status badge color
     */
    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_DOWNLOADED => 'success',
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
            self::STATUS_DOWNLOADED => 'Downloaded',
            default => 'Unknown',
        };
    }

    /**
     * Scope for trader's statements
     */
    public function scopeForTrader($query, int $traderId)
    {
        return $query->where('trader_id', $traderId);
    }

    /**
     * Scope for period type
     */
    public function scopeOfPeriod($query, string $periodType)
    {
        return $query->where('period_type', $periodType);
    }

    /**
     * Scope for date range
     */
    public function scopeInDateRange($query, $fromDate, $toDate)
    {
        return $query->where('from_date', '>=', $fromDate)
            ->where('to_date', '<=', $toDate);
    }
}
