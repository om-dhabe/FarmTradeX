<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class CurrencyRate extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'from_currency',
        'to_currency',
        'rate',
        'inverse_rate',
        'effective_date',
        'expiry_date',
        'source',
        'is_active',
        'is_current',
        'api_source',
        'api_response',
        'bank_margin',
        'platform_margin',
        'final_rate',
        'created_by',
        'approved_by',
        'approved_at',
        'remarks',
    ];

    protected $casts = [
        'rate' => 'decimal:6',
        'inverse_rate' => 'decimal:6',
        'effective_date' => 'date',
        'expiry_date' => 'date',
        'is_active' => 'boolean',
        'is_current' => 'boolean',
        'api_response' => 'array',
        'bank_margin' => 'decimal:4',
        'platform_margin' => 'decimal:4',
        'final_rate' => 'decimal:6',
        'approved_at' => 'datetime',
    ];

    // Source constants
    public const SOURCE_MANUAL = 'manual';
    public const SOURCE_API = 'api';
    public const SOURCE_RBI = 'rbi';
    public const SOURCE_ECB = 'ecb';

    /**
     * Get admin who created
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(AdminUser::class, 'created_by');
    }

    /**
     * Get admin who approved
     */
    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(AdminUser::class, 'approved_by');
    }

    /**
     * Calculate inverse rate
     */
    public function calculateInverseRate(): void
    {
        if ($this->rate > 0) {
            $this->inverse_rate = round(1 / $this->rate, 6);
        }
    }

    /**
     * Calculate final rate with margins
     */
    public function calculateFinalRate(): void
    {
        $baseRate = $this->rate ?? 0;
        $totalMargin = ($this->bank_margin ?? 0) + ($this->platform_margin ?? 0);
        $marginAmount = ($baseRate * $totalMargin) / 100;
        $this->final_rate = round($baseRate + $marginAmount, 6);
    }

    /**
     * Convert amount from one currency to another
     */
    public function convert(float $amount): float
    {
        return round($amount * $this->final_rate, 2);
    }

    /**
     * Convert amount using inverse rate
     */
    public function convertInverse(float $amount): float
    {
        if ($this->inverse_rate > 0) {
            return round($amount * $this->inverse_rate, 2);
        }
        return 0;
    }

    /**
     * Mark as current rate
     */
    public function markAsCurrent(): void
    {
        // Unmark all other rates for this currency pair
        static::where('from_currency', $this->from_currency)
            ->where('to_currency', $this->to_currency)
            ->where('id', '!=', $this->id)
            ->update(['is_current' => false]);

        $this->is_current = true;
        $this->is_active = true;
        $this->save();
    }

    /**
     * Get current rate for currency pair
     */
    public static function getCurrentRate(string $fromCurrency, string $toCurrency): ?self
    {
        return static::where('from_currency', $fromCurrency)
            ->where('to_currency', $toCurrency)
            ->where('is_active', true)
            ->where('is_current', true)
            ->first();
    }

    /**
     * Get latest rate for currency pair
     */
    public static function getLatestRate(string $fromCurrency, string $toCurrency): ?self
    {
        return static::where('from_currency', $fromCurrency)
            ->where('to_currency', $toCurrency)
            ->where('is_active', true)
            ->where('effective_date', '<=', now())
            ->where(function ($query) {
                $query->whereNull('expiry_date')
                    ->orWhere('expiry_date', '>=', now());
            })
            ->orderBy('effective_date', 'desc')
            ->first();
    }

    /**
     * Scope for active rates
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for current rates
     */
    public function scopeCurrent($query)
    {
        return $query->where('is_current', true);
    }

    /**
     * Scope for currency pair
     */
    public function scopeForPair($query, string $from, string $to)
    {
        return $query->where('from_currency', $from)
            ->where('to_currency', $to);
    }

    /**
     * Scope for effective rates (within valid date range)
     */
    public function scopeEffective($query)
    {
        return $query->where('effective_date', '<=', now())
            ->where(function ($q) {
                $q->whereNull('expiry_date')
                    ->orWhere('expiry_date', '>=', now());
            });
    }
}
