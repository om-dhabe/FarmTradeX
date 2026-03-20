<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'order_number',
        'buyer_id',
        'seller_id',
        'buyer_name',
        'buyer_email',
        'buyer_phone',
        'seller_name',
        'seller_email',
        'seller_phone',
        'provisional_po_id',
        'order_date',
        'buyer_details',
        'billing_address',
        'shipping_address',
        'statutory_details',
        'third_party_delivery', // Task 28
        'subtotal',
        'tax_amount',
        'shipping_charges',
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
        'payment_method',
        'payment_status',
        'paid_amount',
        'transaction_id',
        'paid_at',
        'order_status',
        'status_notes',
        'cancellation_reason',
        'confirmed_at',
        'shipped_at',
        'delivered_at',
        'cancelled_at',
        'admin_confirmed',
        'admin_confirmed_by',
        'admin_confirmed_at',
        'split_to_traders',
        'split_at',
    ];

    protected $casts = [
        'buyer_details' => 'array',
        'billing_address' => 'array',
        'shipping_address' => 'array',
        'statutory_details' => 'array',
        'third_party_delivery' => 'array', // Task 28
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'shipping_charges' => 'decimal:2',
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
        'order_date' => 'date',
        'paid_at' => 'datetime',
        'confirmed_at' => 'datetime',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'admin_confirmed' => 'boolean',
        'admin_confirmed_at' => 'datetime',
        'split_to_traders' => 'boolean',
        'split_at' => 'datetime',
    ];

    /**
     * Get the buyer (trader) who placed this order
     */
    public function buyer(): BelongsTo
    {
        return $this->belongsTo(Trader::class, 'buyer_id');
    }

    /**
     * Get the provisional PO that was converted to this order
     */
    public function provisionalPo(): BelongsTo
    {
        return $this->belongsTo(ProvisionalPO::class, 'provisional_po_id');
    }

    /**
     * Get all items in this order
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get order status history
     */
    public function statusHistory(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    /**
     * Get trader orders (split portions after admin confirmation)
     */
    public function traderOrders(): HasMany
    {
        return $this->hasMany(TraderOrder::class, 'parent_order_id');
    }

    /**
     * Get admin who confirmed the order
     */
    public function adminConfirmer(): BelongsTo
    {
        return $this->belongsTo(AdminUser::class, 'admin_confirmed_by');
    }

    /**
     * Get order reassignments (alternate seller assignments)
     */
    public function reassignments(): HasMany
    {
        return $this->hasMany(OrderReassignment::class);
    }

    /**
     * Generate unique order number
     * Format: ORD-YYYYMMDD-XXXXX
     */
    public static function generateOrderNumber(): string
    {
        $date = now()->format('Ymd');
        $lastOrder = static::whereDate('created_at', now()->toDateString())
            ->orderBy('id', 'desc')
            ->first();

        $sequence = $lastOrder ? (intval(substr($lastOrder->order_number, -5)) + 1) : 1;

        return 'ORD-' . $date . '-' . str_pad($sequence, 5, '0', STR_PAD_LEFT);
    }

    /**
     * Check if order can be cancelled
     */
    public function canBeCancelled(): bool
    {
        return in_array($this->order_status, ['pending', 'confirmed'])
            && $this->payment_status !== 'refunded';
    }

    /**
     * Check if order is paid
     */
    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    /**
     * Check if order is delivered
     */
    public function isDelivered(): bool
    {
        return $this->order_status === 'delivered';
    }

    /**
     * Get items grouped by trader
     */
    public function itemsByTrader()
    {
        return $this->items()->with('trader')->get()->groupBy('trader_id');
    }

    /**
     * Calculate total paid amount
     */
    public function getTotalPaidAttribute(): float
    {
        return (float) $this->paid_amount;
    }

    /**
     * Calculate remaining amount
     */
    public function getRemainingAmountAttribute(): float
    {
        return (float) ($this->total_amount - $this->paid_amount);
    }

    /**
     * Check if payment is complete
     */
    public function isPaymentComplete(): bool
    {
        return $this->remaining_amount <= 0;
    }

    /**
     * Get is_paid attribute (accessor for view compatibility)
     */
    public function getIsPaidAttribute(): bool
    {
        return $this->isPaid();
    }

    /**
     * Get status label attribute
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->order_status) {
            'pending' => 'Pending',
            'confirmed' => 'Confirmed',
            'processing' => 'Processing',
            'shipped' => 'Shipped',
            'delivered' => 'Delivered',
            'cancelled' => 'Cancelled',
            default => ucfirst($this->order_status ?? 'Unknown'),
        };
    }

    /**
     * Update order status with history tracking
     */
    public function updateStatus(string $newStatus, ?string $notes = null, ?int $changedBy = null, string $changedByType = 'buyer'): void
    {
        $oldStatus = $this->order_status;

        // Create history record
        $this->statusHistory()->create([
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'notes' => $notes,
            'changed_by' => $changedBy,
            'changed_by_type' => $changedByType,
        ]);

        // Update order status
        $this->order_status = $newStatus;

        // Update relevant timestamps
        match ($newStatus) {
            'confirmed' => $this->confirmed_at = now(),
            'shipped' => $this->shipped_at = now(),
            'delivered' => $this->delivered_at = now(),
            'cancelled' => $this->cancelled_at = now(),
            default => null,
        };

        $this->save();
    }

    /**
     * Scope for orders by status
     */
    public function scopeByStatus($query, string $status)
    {
        return $query->where('order_status', $status);
    }

    /**
     * Scope for paid orders
     */
    public function scopePaid($query)
    {
        return $query->where('payment_status', 'paid');
    }

    /**
     * Scope for pending payment orders
     */
    public function scopePendingPayment($query)
    {
        return $query->where('payment_status', 'pending');
    }

    /**
     * Scope for buyer's orders
     */
    public function scopeForBuyer($query, int $buyerId)
    {
        return $query->where('buyer_id', $buyerId);
    }

    /**
     * Scope for recent orders
     */
    public function scopeRecent($query, int $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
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

    /**
     * Task 21: Split unified order into individual trader orders
     * Creates TraderOrder for each supplier and SupplierPaymentRecord
     *
     * @throws \Exception if order already split or not paid
     * @return array ['trader_orders' => Collection, 'payment_records' => Collection]
     */
    public function splitToTraders(): array
    {
        // Validation
        if ($this->split_to_traders) {
            throw new \Exception('Order already split to traders');
        }

        if ($this->payment_status !== 'paid') {
            throw new \Exception('Cannot split order - payment not verified');
        }

        if ($this->items->isEmpty()) {
            throw new \Exception('Cannot split order - no items found');
        }

        \DB::beginTransaction();
        try {
            $traderOrders = collect();
            $paymentRecords = collect();

            // Group items by trader_id
            $itemsByTrader = $this->items->groupBy('trader_id');

            foreach ($itemsByTrader as $traderId => $items) {
                // Calculate amounts for this trader
                $traderSubtotal = $items->sum('total');
                $traderTaxAmount = $items->sum(function ($item) {
                    // Calculate proportional tax
                    $itemPortion = $this->subtotal > 0 ? ($item->total / $this->subtotal) : 0;
                    return round($this->tax_amount * $itemPortion, 2);
                });

                // Calculate proportional charges
                $itemPortion = $this->subtotal > 0 ? ($traderSubtotal / $this->subtotal) : 0;
                $traderFreight = round($this->freight_charges * $itemPortion, 2);
                $traderInsurance = round($this->insurance_charges * $itemPortion, 2);
                $traderMisc = round($this->miscellaneous_charges * $itemPortion, 2);
                $traderDiscount = round($this->discount_amount * $itemPortion, 2);

                $traderTotal = $traderSubtotal + $traderTaxAmount + $traderFreight + $traderInsurance + $traderMisc - $traderDiscount;

                // Handle mandi format charges
                if ($this->pricing_format === 'mandi') {
                    $traderMandiTax = round($this->mandi_tax * $itemPortion, 2);
                    $traderSorting = round($this->sorting_charges * $itemPortion, 2);
                    $traderPacking = round($this->packing_charges * $itemPortion, 2);
                    $traderHandling = round($this->handling_charges * $itemPortion, 2);
                    $traderLoading = round($this->loading_charges * $itemPortion, 2);
                    $traderCommL1 = round($this->commission_l1 * $itemPortion, 2);
                    $traderCommL2 = round($this->commission_l2 * $itemPortion, 2);

                    $traderTotal += $traderMandiTax + $traderSorting + $traderPacking +
                        $traderHandling + $traderLoading + $traderCommL1 + $traderCommL2;
                } else {
                    $traderMandiTax = 0;
                    $traderSorting = 0;
                    $traderPacking = 0;
                    $traderHandling = 0;
                    $traderLoading = 0;
                    $traderCommL1 = 0;
                    $traderCommL2 = 0;
                }

                // Create TraderOrder
                $traderOrder = TraderOrder::create([
                    'trader_order_number' => TraderOrder::generateTraderOrderNumber($this),
                    'supplier_po_number' => TraderOrder::generateSupplierPoNumber($this),
                    'parent_order_id' => $this->id,
                    'trader_id' => $traderId,
                    'buyer_details' => $this->buyer_details,
                    'supplier_details' => [
                        'trader_id' => $traderId,
                        'name' => $items->first()->product->trader->name ?? 'N/A',
                        'email' => $items->first()->product->trader->email ?? null,
                        'phone' => $items->first()->product->trader->mobile ?? null,
                    ],
                    'shipping_address' => $this->shipping_address,
                    'third_party_delivery' => $this->third_party_delivery,
                    'subtotal' => $traderSubtotal,
                    'tax_amount' => $traderTaxAmount,
                    'total_amount' => $traderTotal,
                    'freight_charges' => $traderFreight,
                    'insurance_charges' => $traderInsurance,
                    'miscellaneous_charges' => $traderMisc,
                    'discount_amount' => $traderDiscount,
                    'mandi_tax' => $traderMandiTax,
                    'sorting_charges' => $traderSorting,
                    'packing_charges' => $traderPacking,
                    'handling_charges' => $traderHandling,
                    'loading_charges' => $traderLoading,
                    'commission_l1' => $traderCommL1,
                    'commission_l2' => $traderCommL2,
                    'pricing_format' => $this->pricing_format,
                    'fulfillment_status' => 'pending',
                    'status' => 0, // Pending
                ]);

                // Link items to trader order
                foreach ($items as $item) {
                    $item->update(['trader_order_id' => $traderOrder->id]);
                }

                $traderOrders->push($traderOrder);

                // Calculate commission for this trader
                $commissionPercentage = $this->calculateCommissionPercentage($items);
                $commissionAmount = round(($traderTotal * $commissionPercentage) / 100, 2);
                $netPayable = round($traderTotal - $commissionAmount, 2);

                // Create SupplierPaymentRecord
                $paymentRecord = SupplierPaymentRecord::create([
                    'order_id' => $this->id,
                    'trader_order_id' => $traderOrder->id,
                    'trader_id' => $traderId,
                    'order_amount' => $traderTotal,
                    'commission_percentage' => $commissionPercentage,
                    'commission_amount' => $commissionAmount,
                    'net_payable' => $netPayable,
                    'payment_status' => SupplierPaymentRecord::STATUS_PENDING,
                    'payment_due_date' => now()->addDays(7), // 7 days after order
                ]);

                $paymentRecords->push($paymentRecord);
            }

            // Mark order as split
            $this->update([
                'split_to_traders' => true,
                'split_at' => now(),
            ]);

            \DB::commit();

            return [
                'trader_orders' => $traderOrders,
                'payment_records' => $paymentRecords,
            ];
        } catch (\Exception $e) {
            \DB::rollBack();
            throw $e;
        }
    }

    /**
     * Calculate commission percentage from items
     * Uses subcategory our_margin field
     */
    protected function calculateCommissionPercentage($items): float
    {
        if ($items->isEmpty()) {
            return 0;
        }

        // Get commission from first item's subcategory
        $firstProduct = $items->first()->product;
        if (!$firstProduct || !$firstProduct->subcategory) {
            return 0;
        }

        return (float) ($firstProduct->subcategory->our_margin ?? 0);
    }

    /**
     * Check if order is split
     */
    public function isSplit(): bool
    {
        return (bool) $this->split_to_traders;
    }

    /**
     * Check if order can be split
     */
    public function canBeSplit(): bool
    {
        return !$this->split_to_traders &&
            $this->payment_status === 'paid' &&
            $this->items->count() > 0;
    }
}
