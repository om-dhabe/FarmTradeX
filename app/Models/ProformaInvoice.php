<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProformaInvoice extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'invoice_number',
        'trader_order_id',
        'trader_id',
        'buyer_id',
        'invoice_date',
        'valid_until',
        'subtotal',
        'tax_amount',
        'shipping_charges',
        'other_charges',
        'total_amount',
        'terms_conditions',
        'notes',
        'pdf_path',
        'status',
        'sent_at',
        'accepted_at',
        'rejected_at',
        'rejection_reason',
    ];

    protected $casts = [
        'invoice_date' => 'datetime',
        'valid_until' => 'datetime',
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'shipping_charges' => 'decimal:2',
        'other_charges' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'sent_at' => 'datetime',
        'accepted_at' => 'datetime',
        'rejected_at' => 'datetime',
    ];

    /**
     * Get the trader order
     */
    public function traderOrder(): BelongsTo
    {
        return $this->belongsTo(TraderOrder::class);
    }

    /**
     * Get the seller (trader)
     */
    public function trader(): BelongsTo
    {
        return $this->belongsTo(Trader::class, 'trader_id');
    }

    /**
     * Get the buyer (trader)
     */
    public function buyer(): BelongsTo
    {
        return $this->belongsTo(Trader::class, 'buyer_id');
    }

    /**
     * Scope for draft invoices
     */
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    /**
     * Scope for sent invoices
     */
    public function scopeSent($query)
    {
        return $query->where('status', 'sent');
    }

    /**
     * Scope for accepted invoices
     */
    public function scopeAccepted($query)
    {
        return $query->where('status', 'accepted');
    }

    /**
     * Check if invoice is valid
     */
    public function isValid(): bool
    {
        return $this->valid_until->isFuture();
    }

    /**
     * Check if invoice is expired
     */
    public function isExpired(): bool
    {
        return $this->valid_until->isPast();
    }

    /**
     * Generate invoice number
     */
    public static function generateInvoiceNumber(): string
    {
        $prefix = 'PI';
        $year = now()->format('Y');
        $month = now()->format('m');

        $lastInvoice = self::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->orderBy('id', 'desc')
            ->first();

        $sequence = $lastInvoice ? (int)substr($lastInvoice->invoice_number, -4) + 1 : 1;

        return sprintf('%s%s%s%04d', $prefix, $year, $month, $sequence);
    }
}
