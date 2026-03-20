<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProvisionalPO extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'provisional_pos';

    protected $fillable = [
        'po_number',
        'buyer_id',
        'po_date',
        'buyer_details',
        'billing_address',
        'shipping_address',
        'statutory_details',
        'third_party_delivery', // Task 28
        'subtotal',
        'tax_amount',
        'total_amount',
        // Task 30: Additional charges
        'freight_charges',
        'insurance_charges',
        'miscellaneous_charges',
        'discount_amount',
        'mandi_tax',
        'sorting_charges',
        'packing_charges',
        'handling_charges',
        'loading_charges',
        'commission_l1',
        'commission_l2',
        'pricing_format',
        'pdf_filename',
        'pdf_path',
        'status',
        'remarks',
        'expires_at',
        'converted_at',
        'order_id',
        // Admin approval fields
        'admin_approved_by',
        'admin_approved_at',
        'admin_approval_notes',
        'admin_rejected_by',
        'admin_rejected_at',
        'admin_rejection_reason',
        // Payment submission fields
        'payment_proof_path',
        'paid_amount',
        'payment_reference_number',
        'payment_notes',
        'payment_submitted_at',
        // Payment verification fields
        'payment_verified_by',
        'payment_verified_at',
        'payment_verification_notes',
    ];

    protected $casts = [
        'buyer_details' => 'array',
        'billing_address' => 'array',
        'shipping_address' => 'array',
        'statutory_details' => 'array',
        'third_party_delivery' => 'array', // Task 28
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        // Task 30: Cast charges as decimals
        'freight_charges' => 'decimal:2',
        'insurance_charges' => 'decimal:2',
        'miscellaneous_charges' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'mandi_tax' => 'decimal:2',
        'sorting_charges' => 'decimal:2',
        'packing_charges' => 'decimal:2',
        'handling_charges' => 'decimal:2',
        'loading_charges' => 'decimal:2',
        'commission_l1' => 'decimal:2',
        'commission_l2' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'po_date' => 'date',
        'expires_at' => 'datetime',
        'converted_at' => 'datetime',
        'admin_approved_at' => 'datetime',
        'admin_rejected_at' => 'datetime',
        'payment_submitted_at' => 'datetime',
        'payment_verified_at' => 'datetime',
        'status' => 'integer',
    ];

    // Status constants - Updated workflow
    public const STATUS_PENDING_ADMIN_APPROVAL = 1;  // PO submitted, awaiting admin review
    public const STATUS_APPROVED_AWAITING_PAYMENT = 2;  // Admin approved, buyer needs to pay
    public const STATUS_PAYMENT_SUBMITTED = 3;  // Buyer submitted payment proof
    public const STATUS_PAYMENT_VERIFIED = 4;  // Admin verified payment
    public const STATUS_CONVERTED_TO_ORDER = 5;  // Converted to confirmed order
    public const STATUS_REJECTED = 6;  // Admin rejected the PO
    public const STATUS_CANCELLED = 7;  // Buyer or admin cancelled
    public const STATUS_EXPIRED = 8;  // PO expired before payment

    /**
     * Get the buyer (trader) who owns this PO
     */
    public function buyer(): BelongsTo
    {
        return $this->belongsTo(Trader::class, 'buyer_id');
    }

    /**
     * Get the converted order
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    /**
     * Get all items in this provisional PO
     */
    public function items(): HasMany
    {
        return $this->hasMany(ProvisionalPOItem::class, 'provisional_po_id');
    }

    /**
     * Get the admin who approved this PO
     */
    public function adminApprovedBy(): BelongsTo
    {
        return $this->belongsTo(AdminUser::class, 'admin_approved_by');
    }

    /**
     * Get the admin who rejected this PO
     */
    public function adminRejectedBy(): BelongsTo
    {
        return $this->belongsTo(AdminUser::class, 'admin_rejected_by');
    }

    /**
     * Get the payment receipt for this PO
     */
    public function buyerPaymentReceipt(): HasOne
    {
        return $this->hasOne(BuyerPaymentReceipt::class, 'provisional_po_id');
    }

    /**
     * Generate unique PO number
     * Format: PO-YYYYMMDD-XXXXX
     */
    public static function generatePONumber(): string
    {
        $date = now()->format('Ymd');
        $lastPO = static::whereDate('created_at', now()->toDateString())
            ->orderBy('id', 'desc')
            ->first();

        $sequence = $lastPO ? (intval(substr($lastPO->po_number, -5)) + 1) : 1;

        return 'PO-' . $date . '-' . str_pad($sequence, 5, '0', STR_PAD_LEFT);
    }

    /**
     * Check if PO is expired
     */
    public function isExpired(): bool
    {
        return $this->expires_at && now()->greaterThan($this->expires_at) && !$this->isConverted();
    }

    /**
     * Check if PO is converted to order
     */
    public function isConverted(): bool
    {
        return !is_null($this->order_id) && !is_null($this->converted_at);
    }

    /**
     * Check if PO is pending admin approval
     */
    public function isPendingApproval(): bool
    {
        return $this->status === self::STATUS_PENDING_ADMIN_APPROVAL && !$this->isExpired();
    }

    /**
     * Check if PO is approved and awaiting payment
     */
    public function isApprovedAwaitingPayment(): bool
    {
        return $this->status === self::STATUS_APPROVED_AWAITING_PAYMENT && !$this->isExpired();
    }

    /**
     * Check if payment has been submitted
     */
    public function isPaymentSubmitted(): bool
    {
        return $this->status === self::STATUS_PAYMENT_SUBMITTED;
    }

    /**
     * Check if PO is ready for payment verification
     * This is more lenient than isPaymentSubmitted() to handle data inconsistencies
     */
    public function isReadyForPaymentVerification(): bool
    {
        // Valid if explicitly in PAYMENT_SUBMITTED state
        if ($this->status === self::STATUS_PAYMENT_SUBMITTED) {
            return true;
        }

        // Also valid if in APPROVED_AWAITING_PAYMENT (payment might have been submitted but status not updated)
        // This handles data consistency issues gracefully
        if ($this->status === self::STATUS_APPROVED_AWAITING_PAYMENT) {
            return true;
        }

        return false;
    }

    /**
     * Check if payment is verified
     */
    public function isPaymentVerified(): bool
    {
        return $this->status === self::STATUS_PAYMENT_VERIFIED;
    }

    /**
     * Check if PO is rejected
     */
    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }

    /**
     * Check if PO is cancelled
     */
    public function isCancelled(): bool
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    /**
     * Legacy method - Check if PO is pending (maps to pending approval)
     */
    public function isPending(): bool
    {
        return $this->isPendingApproval();
    }

    /**
     * Legacy method - Check if PO is paid (maps to payment verified)
     */
    public function isPaid(): bool
    {
        return $this->isPaymentVerified();
    }

    /**
     * Get status label
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING_ADMIN_APPROVAL => 'Pending Admin Approval',
            self::STATUS_APPROVED_AWAITING_PAYMENT => 'Approved - Awaiting Payment',
            self::STATUS_PAYMENT_SUBMITTED => 'Payment Submitted',
            self::STATUS_PAYMENT_VERIFIED => 'Payment Verified',
            self::STATUS_CONVERTED_TO_ORDER => 'Converted to Order',
            self::STATUS_REJECTED => 'Rejected',
            self::STATUS_CANCELLED => 'Cancelled',
            self::STATUS_EXPIRED => 'Expired',
            default => 'Unknown',
        };
    }

    /**
     * Get status badge color - Enhanced for vibrant colors
     */
    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING_ADMIN_APPROVAL => 'primary', // Bright blue for better visibility
            self::STATUS_APPROVED_AWAITING_PAYMENT => 'info', // Blue
            self::STATUS_PAYMENT_SUBMITTED => 'warning', // Orange/yellow for payment submitted
            self::STATUS_PAYMENT_VERIFIED => 'success', // Green
            self::STATUS_CONVERTED_TO_ORDER => 'success', // Green
            self::STATUS_REJECTED => 'danger', // Red
            self::STATUS_CANCELLED => 'dark', // Dark gray/black
            self::STATUS_EXPIRED => 'danger', // Red for expired items
            default => 'secondary', // Gray
        };
    }

    /**
     * Mark as expired if past expiry date
     * Updated to handle both pending approval and approved awaiting payment
     */
    public function checkAndMarkExpired(): void
    {
        if ($this->isExpired() && in_array($this->status, [
            self::STATUS_PENDING_ADMIN_APPROVAL,
            self::STATUS_APPROVED_AWAITING_PAYMENT
        ])) {
            $this->status = self::STATUS_EXPIRED;
            $this->save();
        }
    }

    /**
     * Convert provisional PO to order (AGGREGATOR MODEL - Single Unified Order)
     * Only called after payment verification by admin
     */
    public function convertToOrder(): Order
    {
        if ($this->isConverted()) {
            return $this->order;
        }

        // Only payment-verified POs can be converted
        if (!$this->isPaymentVerified()) {
            throw new \Exception('Only payment-verified provisional POs can be converted to orders');
        }

        // Create SINGLE unified order from provisional PO (payment already verified)
        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'buyer_id' => $this->buyer_id,
            'provisional_po_id' => $this->id,
            'order_date' => now()->toDateString(),
            'buyer_details' => $this->buyer_details,
            'billing_address' => $this->billing_address,
            'shipping_address' => $this->shipping_address,
            'statutory_details' => $this->statutory_details,
            'third_party_delivery' => $this->third_party_delivery, // Task 28
            'subtotal' => $this->subtotal,
            'tax_amount' => $this->tax_amount,
            'shipping_charges' => 0, // Can be updated later
            'total_amount' => $this->total_amount,
            // Task 30: Copy all charges
            'freight_charges' => $this->freight_charges ?? 0,
            'insurance_charges' => $this->insurance_charges ?? 0,
            'miscellaneous_charges' => $this->miscellaneous_charges ?? 0,
            'discount_amount' => $this->discount_amount ?? 0,
            'mandi_tax' => $this->mandi_tax ?? 0,
            'sorting_charges' => $this->sorting_charges ?? 0,
            'packing_charges' => $this->packing_charges ?? 0,
            'handling_charges' => $this->handling_charges ?? 0,
            'loading_charges' => $this->loading_charges ?? 0,
            'commission_l1' => $this->commission_l1 ?? 0,
            'commission_l2' => $this->commission_l2 ?? 0,
            'pricing_format' => $this->pricing_format ?? 'regular',
            'payment_method' => 'bank_transfer', // Payment to admin account
            'payment_status' => 'paid', // Already verified by admin
            'paid_amount' => $this->paid_amount, // Amount verified by admin
            'transaction_id' => $this->payment_reference_number,
            'paid_at' => $this->payment_verified_at,
            'order_status' => 'confirmed', // Confirmed after payment verification
            'confirmed_at' => now(),
            'admin_confirmed' => false, // IMPORTANT: Admin must confirm before splitting to traders
            'split_to_traders' => false, // Will be true after admin splits
        ]);

        // Create ALL order items under single order (trader_id stored but hidden from buyer)
        foreach ($this->items as $poItem) {
            $order->items()->create([
                'trader_id' => $poItem->trader_id, // Stored but hidden from buyer
                'trader_order_id' => null, // Will be set when order is split
                'product_id' => $poItem->product_id,
                'inventory_id' => $poItem->inventory_id,
                'product_name' => $poItem->product_name,
                'product_code' => $poItem->product_code,
                'product_specifications' => $poItem->product_specifications,
                'inventory_display_name' => $poItem->inventory_display_name,
                'quantity' => $poItem->quantity,
                'unit_price' => $poItem->unit_price,
                'subtotal' => $poItem->subtotal,
                'tax_rate' => $poItem->tax_rate,
                'tax_amount' => $poItem->tax_amount,
                'total' => $poItem->total,
                'trader_details' => $poItem->trader_details, // Hidden from buyer
                'fulfillment_status' => 'pending', // Changed: Awaiting admin confirmation
            ]);
        }

        // Update provisional PO status to converted
        $this->status = self::STATUS_CONVERTED_TO_ORDER;
        $this->order_id = $order->id;
        $this->converted_at = now();
        $this->save();

        return $order;
    }

    /**
     * Cancel provisional PO
     */
    public function cancel(string $reason = null): void
    {
        if ($this->isConverted()) {
            throw new \Exception('Cannot cancel a converted provisional PO');
        }

        $this->status = self::STATUS_CANCELLED;
        $this->remarks = $reason;
        $this->save();
    }

    /**
     * Get items grouped by trader
     */
    public function itemsByTrader()
    {
        $grouped = $this->items()->with('trader')->get()->groupBy('trader_id');

        $result = [];
        foreach ($grouped as $traderId => $items) {
            $trader = $items->first()->trader;
            $subtotal = $items->sum('subtotal');
            $tax = $items->sum('tax_amount');
            $total = $items->sum('total');

            $result[$traderId] = [
                'trader' => $trader,
                'items' => $items,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
            ];
        }

        return $result;
    }

    /**
     * Get PDF full path
     */
    public function getPdfFullPathAttribute(): ?string
    {
        if (!$this->pdf_path) {
            return null;
        }

        return storage_path('app/public/' . $this->pdf_path);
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
     * Scope for pending POs (legacy - for backward compatibility)
     */
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING_ADMIN_APPROVAL);
    }

    /**
     * Scope for paid POs (legacy - for backward compatibility)
     */
    public function scopePaid($query)
    {
        return $query->where('status', self::STATUS_PAYMENT_VERIFIED);
    }

    /**
     * Scope for POs pending admin approval
     */
    public function scopePendingApproval($query)
    {
        return $query->where('status', self::STATUS_PENDING_ADMIN_APPROVAL);
    }

    /**
     * Scope for approved POs awaiting payment
     */
    public function scopeApprovedAwaitingPayment($query)
    {
        return $query->where('status', self::STATUS_APPROVED_AWAITING_PAYMENT);
    }

    /**
     * Scope for POs with payment submitted
     */
    public function scopePaymentSubmitted($query)
    {
        return $query->where('status', self::STATUS_PAYMENT_SUBMITTED);
    }

    /**
     * Scope for POs with payment verified
     */
    public function scopePaymentVerified($query)
    {
        return $query->where('status', self::STATUS_PAYMENT_VERIFIED);
    }

    /**
     * Scope for converted POs
     */
    public function scopeConverted($query)
    {
        return $query->where('status', self::STATUS_CONVERTED_TO_ORDER);
    }

    /**
     * Scope for expired POs
     */
    public function scopeExpired($query)
    {
        return $query->where('expires_at', '<', now())
            ->where('status', self::STATUS_PENDING_ADMIN_APPROVAL)
            ->whereNull('order_id');
    }

    /**
     * Scope for rejected POs
     */
    public function scopeRejected($query)
    {
        return $query->where('status', self::STATUS_REJECTED);
    }

    /**
     * Scope for cancelled POs
     */
    public function scopeCancelled($query)
    {
        return $query->where('status', self::STATUS_CANCELLED);
    }

    /**
     * Scope for buyer's POs
     */
    public function scopeForBuyer($query, int $buyerId)
    {
        return $query->where('buyer_id', $buyerId);
    }

    /**
     * Task 30: Calculate net amount with all charges
     *
     * Regular Format: Subtotal + GST + Freight + Insurance + Misc - Discount = Net Amount
     * Mandi Format: Subtotal + GST + Freight + Insurance + Mandi Tax + Sorting +
     *               Packing + Handling + Loading + Commission L1 + Commission L2 - Discount
     */
    public function calculateNetAmount(): float
    {
        $amount = $this->subtotal + $this->tax_amount;

        // Common charges for both formats
        $amount += $this->freight_charges;
        $amount += $this->insurance_charges;
        $amount += $this->miscellaneous_charges;

        // Mandi format additional charges
        if ($this->pricing_format === 'mandi') {
            $amount += $this->mandi_tax;
            $amount += $this->sorting_charges;
            $amount += $this->packing_charges;
            $amount += $this->handling_charges;
            $amount += $this->loading_charges;
            $amount += $this->commission_l1;
            $amount += $this->commission_l2;
        }

        // Subtract discount
        $amount -= $this->discount_amount;

        return round($amount, 2);
    }

    /**
     * Task 28: Check if third-party delivery is specified
     */
    public function hasThirdPartyDelivery(): bool
    {
        return !empty($this->third_party_delivery) &&
            isset($this->third_party_delivery['is_third_party']) &&
            $this->third_party_delivery['is_third_party'] === true;
    }

    /**
     * Task 28: Get third-party delivery contact name
     */
    public function getThirdPartyContactAttribute(): ?string
    {
        return $this->third_party_delivery['contact_person'] ?? null;
    }

    /**
     * Task 28: Get third-party delivery mobile
     */
    public function getThirdPartyMobileAttribute(): ?string
    {
        return $this->third_party_delivery['mobile'] ?? null;
    }
}
