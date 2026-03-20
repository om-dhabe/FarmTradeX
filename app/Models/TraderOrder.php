<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class TraderOrder extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'trader_order_number',
        'supplier_po_number',
        'parent_order_id',
        'trader_id',
        'buyer_details',
        'supplier_details',
        'shipping_address',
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
        'fulfillment_status',
        'status',
        'tracking_number',
        'courier_name',
        'shipped_at',
        'delivered_at',
        'fulfillment_notes',
        'admin_notes',
        'pdf_path',
        // Task 43: Dispatch Details
        'transport_mode',
        'transport_company_name',
        'transport_office_contact',
        'vehicle_number',
        'container_number',
        'tanker_id',
        'driver_name',
        'driver_mobile',
        // Task 44: Transport Document
        'transport_document_type',
        'transport_document_number',
        'transport_document_path',
        // Task 45: Shipment Tracking
        'tentative_delivery_date',
        'actual_delivery_date',
        'tracking_updates',
        // Task 46: Goods Received
        'goods_received_confirmed',
        'goods_received_at',
        'goods_received_notes',
        'goods_received_by',
        // Task 47: Delivery Follow-up
        'follow_up_count',
        'last_follow_up_at',
        'follow_up_notes',
        'buyer_notified',
        'buyer_notified_at',
        // Task 48: Pickup Advice
        'pickup_scheduled_at',
        'actual_pickup_at',
        'consignment_number',
        'consignment_weight',
        'consignment_weight_unit',
        'consignment_dimensions',
        'goods_description',
        'pickup_address',
        'pickup_contact_person',
        'pickup_contact_mobile',
        'carrier_name',
        'route_details',
        // Task 49: Insurance
        'has_insurance',
        'insurance_type',
        'insurance_policy_number',
        'insurance_provider',
        // Task 50: Freight Management
        'freight_payment_mode',
        'freight_paid_by',
        'freight_vehicle_type',
        // Dispatch Timeline Monitoring
        'committed_dispatch_date',
        'actual_dispatch_date',
        'dispatch_delay_reason',
        'dispatch_overdue',
        'dispatch_overdue_notified_at',
    ];

    protected $casts = [
        'buyer_details' => 'array',
        'supplier_details' => 'array',
        'shipping_address' => 'array',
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
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
        // Task 45-50: Shipping & Logistics
        'tentative_delivery_date' => 'date',
        'actual_delivery_date' => 'datetime',
        'tracking_updates' => 'array',
        'goods_received_confirmed' => 'boolean',
        'goods_received_at' => 'datetime',
        'buyer_notified' => 'boolean',
        'buyer_notified_at' => 'datetime',
        'last_follow_up_at' => 'datetime',
        'pickup_scheduled_at' => 'datetime',
        'actual_pickup_at' => 'datetime',
        'pickup_address' => 'array',
        'consignment_weight' => 'decimal:2',
        'has_insurance' => 'boolean',
        // Dispatch Timeline Monitoring
        'committed_dispatch_date' => 'date',
        'actual_dispatch_date' => 'datetime',
        'dispatch_overdue' => 'boolean',
        'dispatch_overdue_notified_at' => 'datetime',
    ];

    /**
     * Get the parent order that was split
     */
    public function parentOrder(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'parent_order_id');
    }

    /**
     * Alias for parentOrder() for convenience
     */
    public function order(): BelongsTo
    {
        return $this->parentOrder();
    }

    /**
     * Get the trader/seller for this order portion
     */
    public function trader(): BelongsTo
    {
        return $this->belongsTo(Trader::class, 'trader_id');
    }

    /**
     * Get all items in this trader order
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'trader_order_id');
    }

    /**
     * Generate unique trader order number
     * Format: TO-ORD-{parent_order_number}-{sequence}
     * Example: TO-ORD-00001-01, TO-ORD-00001-02
     */
    public static function generateTraderOrderNumber(Order $parentOrder): string
    {
        // Extract parent order number (remove ORD- prefix if exists)
        $parentNumber = str_replace('ORD-', '', $parentOrder->order_number);

        // Count existing trader orders for this parent (including soft deleted)
        $count = static::withTrashed()->where('parent_order_id', $parentOrder->id)->count();
        $sequence = $count + 1;

        // Ensure uniqueness by checking if the generated number exists
        do {
            $sequenceStr = str_pad($sequence, 2, '0', STR_PAD_LEFT);
            $traderOrderNumber = "TO-ORD-{$parentNumber}-{$sequenceStr}";

            // Check if this number already exists (including soft deleted)
            $exists = static::withTrashed()->where('trader_order_number', $traderOrderNumber)->exists();

            if ($exists) {
                $sequence++; // Try next number
            }
        } while ($exists);

        return $traderOrderNumber;
    }

    /**
     * Generate unique supplier PO number
     * Format: DDMMYYYY-SEQUENCE
     * Example: 30102025-001, 30102025-002
     */
    public static function generateSupplierPoNumber(Order $parentOrder, int $sequenceNo = null): string
    {
        $dateKey = now()->format('dmY');

        // If sequence not provided, get next sequence for today (including soft deleted)
        if ($sequenceNo === null) {
            $count = static::withTrashed()->where('supplier_po_number', 'like', "{$dateKey}-%")->count();
            $sequenceNo = $count + 1;
        }

        // Ensure uniqueness by checking if the generated number exists
        do {
            $sequence = str_pad($sequenceNo, 3, '0', STR_PAD_LEFT);
            $supplierPoNumber = "{$dateKey}-{$sequence}";

            // Check if this number already exists (including soft deleted)
            $exists = static::withTrashed()->where('supplier_po_number', $supplierPoNumber)->exists();

            if ($exists) {
                $sequenceNo++; // Try next number
            }
        } while ($exists);

        return $supplierPoNumber;
    }
    /**
     * Sync numeric status field with fulfillment_status
     * 0=Pending, 1=Confirmed, 2=Shipped, 3=Completed
     */
    public function syncStatusField(): void
    {
        $statusMap = [
            'pending' => 0,
            'confirmed' => 1,
            'shipped' => 2,
            'delivered' => 3,
            'processing' => 1,
            'cancelled' => null,
            'returned' => null,
        ];

        $this->status = $statusMap[$this->fulfillment_status] ?? 0;
        $this->save();
    }

    /**
     * Check if order can be shipped
     */
    public function canBeShipped(): bool
    {
        return in_array($this->fulfillment_status, ['confirmed', 'processing']);
    }

    /**
     * Check if order is fully delivered
     */
    public function isDelivered(): bool
    {
        return $this->fulfillment_status === 'delivered';
    }

    /**
     * Update fulfillment status
     */
    public function updateFulfillmentStatus(string $status, array $data = []): void
    {
        $this->fulfillment_status = $status;

        // Update tracking if provided
        if (isset($data['tracking_number'])) {
            $this->tracking_number = $data['tracking_number'];
        }
        if (isset($data['courier_name'])) {
            $this->courier_name = $data['courier_name'];
        }
        if (isset($data['fulfillment_notes'])) {
            $this->fulfillment_notes = $data['fulfillment_notes'];
        }

        // Update timestamps based on status
        match ($status) {
            'shipped' => $this->shipped_at = now(),
            'delivered' => $this->delivered_at = now(),
            default => null,
        };

        $this->save();

        // Update all order items to same status
        $this->items()->update(['fulfillment_status' => $status]);
    }

    /**
     * Scope for trader's orders
     */
    public function scopeForTrader($query, int $traderId)
    {
        return $query->where('trader_id', $traderId);
    }

    /**
     * Scope for orders by fulfillment status
     */
    public function scopeByFulfillmentStatus($query, string $status)
    {
        return $query->where('fulfillment_status', $status);
    }

    /**
     * Scope for recent trader orders
     */
    public function scopeRecent($query, int $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    /**
     * Task 30: Calculate net amount with all charges
     */
    public function calculateNetAmount(): float
    {
        $amount = $this->subtotal + $this->tax_amount;

        $amount += $this->freight_charges;
        $amount += $this->insurance_charges;
        $amount += $this->miscellaneous_charges;

        if ($this->pricing_format === 'mandi') {
            $amount += $this->mandi_tax;
            $amount += $this->sorting_charges;
            $amount += $this->packing_charges;
            $amount += $this->handling_charges;
            $amount += $this->loading_charges;
            $amount += $this->commission_l1;
            $amount += $this->commission_l2;
        }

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
     * Task 43: Update dispatch details
     */
    public function updateDispatchDetails(array $data): void
    {
        $this->update([
            'transport_mode' => $data['transport_mode'] ?? null,
            'transport_company_name' => $data['transport_company_name'] ?? null,
            'transport_office_contact' => $data['transport_office_contact'] ?? null,
            'vehicle_number' => $data['vehicle_number'] ?? null,
            'container_number' => $data['container_number'] ?? null,
            'tanker_id' => $data['tanker_id'] ?? null,
            'driver_name' => $data['driver_name'] ?? null,
            'driver_mobile' => $data['driver_mobile'] ?? null,
        ]);
    }

    /**
     * Task 44: Upload transport document
     */
    public function uploadTransportDocument(string $type, string $number, string $path): void
    {
        $this->update([
            'transport_document_type' => $type,
            'transport_document_number' => $number,
            'transport_document_path' => $path,
        ]);
    }

    /**
     * Task 45: Add tracking update
     */
    public function addTrackingUpdate(string $status, string $message, string $location = null, string $timestamp = null): void
    {
        $updates = $this->tracking_updates ?? [];
        $updates[] = [
            'status' => $status,
            'message' => $message,
            'location' => $location,
            'timestamp' => $timestamp ?? now()->toDateTimeString(),
        ];
        $this->tracking_updates = $updates;
        $this->save();
    }

    /**
     * Task 46: Mark goods as received by buyer
     */
    public function markGoodsReceived(int $buyerId, string $notes = null): void
    {
        $this->update([
            'goods_received_confirmed' => true,
            'goods_received_at' => now(),
            'goods_received_by' => $buyerId,
            'goods_received_notes' => $notes,
            'fulfillment_status' => 'delivered',
            'delivered_at' => now(),
        ]);

        // Update all order items and complete stock sale
        foreach ($this->items as $item) {
            $item->update(['fulfillment_status' => 'delivered']);
            
            // Complete sale: move stock from reserved to sold
            if ($item->inventory && $item->inventory->track_inventory) {
                $completed = $item->inventory->completeSale($item->quantity);
                
                if ($completed) {
                    \Log::info('Stock moved to sold on delivery', [
                        'trader_order_id' => $this->id,
                        'order_item_id' => $item->id,
                        'product_id' => $item->product_id,
                        'inventory_id' => $item->inventory_id,
                        'quantity' => $item->quantity,
                        'reserved_quantity' => $item->inventory->fresh()->reserved_quantity,
                        'sold_quantity' => $item->inventory->fresh()->sold_quantity,
                    ]);
                }
            }
        }

        // Trigger payment release to supplier
        $this->triggerSupplierPaymentRelease();
    }

    /**
     * Task 46: Trigger supplier payment release
     */
    protected function triggerSupplierPaymentRelease(): void
    {
        // Find supplier payment record for this trader order
        $paymentRecord = SupplierPaymentRecord::where('trader_order_id', $this->id)
            ->where('payment_status', SupplierPaymentRecord::STATUS_PENDING)
            ->first();

        if ($paymentRecord && $this->goods_received_confirmed) {
            // Update payment to processing (ready for supplier to request)
            $paymentRecord->update([
                'payment_status' => SupplierPaymentRecord::STATUS_PROCESSING,
                'goods_received_confirmed' => true,
                'goods_received_date' => $this->goods_received_at,
            ]);

            // Calculate payment due date (7 days after goods received)
            $paymentRecord->calculatePaymentDueDate(7);
        }
    }

    /**
     * Task 47: Record follow-up
     */
    public function recordFollowUp(string $notes = null): void
    {
        $this->update([
            'follow_up_count' => $this->follow_up_count + 1,
            'last_follow_up_at' => now(),
            'follow_up_notes' => $notes,
        ]);
    }

    /**
     * Task 47: Notify buyer about delivery
     */
    public function notifyBuyer(): void
    {
        $this->update([
            'buyer_notified' => true,
            'buyer_notified_at' => now(),
        ]);

        // TODO: Send email/SMS notification to buyer
    }

    /**
     * Task 47: Check if needs follow-up (goods not received after X days)
     */
    public function needsFollowUp(int $daysAfterShipment = 7): bool
    {
        return $this->fulfillment_status === 'shipped' &&
            !$this->goods_received_confirmed &&
            $this->shipped_at &&
            $this->shipped_at->addDays($daysAfterShipment)->isPast();
    }

    /**
     * Task 48: Schedule pickup
     */
    public function schedulePickup(array $data): void
    {
        $this->update([
            'pickup_scheduled_at' => $data['pickup_scheduled_at'] ?? null,
            'consignment_number' => $data['consignment_number'] ?? null,
            'consignment_weight' => $data['consignment_weight'] ?? null,
            'consignment_weight_unit' => $data['consignment_weight_unit'] ?? 'kg',
            'consignment_dimensions' => $data['consignment_dimensions'] ?? null,
            'goods_description' => $data['goods_description'] ?? null,
            'pickup_address' => $data['pickup_address'] ?? null,
            'pickup_contact_person' => $data['pickup_contact_person'] ?? null,
            'pickup_contact_mobile' => $data['pickup_contact_mobile'] ?? null,
            'carrier_name' => $data['carrier_name'] ?? null,
            'route_details' => $data['route_details'] ?? null,
        ]);
    }

    /**
     * Task 48: Confirm actual pickup
     */
    public function confirmPickup(): void
    {
        $this->update([
            'actual_pickup_at' => now(),
            'fulfillment_status' => 'processing',
        ]);
        $this->addTrackingUpdate('picked_up', 'Goods picked up by carrier');
    }

    /**
     * Task 49: Add insurance details
     */
    public function addInsurance(string $type, float $charges, string $policyNumber = null, string $provider = null): void
    {
        $this->update([
            'has_insurance' => true,
            'insurance_type' => $type,
            'insurance_charges' => $charges,
            'insurance_policy_number' => $policyNumber,
            'insurance_provider' => $provider,
        ]);
    }

    /**
     * Task 50: Set freight payment details
     */
    public function setFreightDetails(string $paymentMode, string $paidBy, string $vehicleType = null): void
    {
        $this->update([
            'freight_payment_mode' => $paymentMode,
            'freight_paid_by' => $paidBy,
            'freight_vehicle_type' => $vehicleType,
        ]);
    }

    /**
     * Check if goods received and confirmed
     */
    public function isGoodsReceived(): bool
    {
        return $this->goods_received_confirmed;
    }

    /**
     * Check if pickup is scheduled
     */
    public function hasPickupScheduled(): bool
    {
        return !is_null($this->pickup_scheduled_at);
    }

    /**
     * Check if has insurance
     */
    public function hasInsuranceCoverage(): bool
    {
        return $this->has_insurance;
    }

    /**
     * Get transport document types
     */
    public static function getTransportDocumentTypes(): array
    {
        return [
            'LR' => 'Lorry Receipt (Road)',
            'RR' => 'Railway Receipt (Rail)',
            'AWB' => 'Airway Bill (Air)',
            'BL' => 'Bill of Lading (Sea)',
            'CD' => 'Courier Docket Number',
        ];
    }

    /**
     * Get transport modes
     */
    public static function getTransportModes(): array
    {
        return [
            'road' => 'Road Transport',
            'rail' => 'Railway',
            'air' => 'Air Freight',
            'sea' => 'Sea Freight',
            'courier' => 'Courier Service',
        ];
    }

    /**
     * Get insurance types
     */
    public static function getInsuranceTypes(): array
    {
        return [
            'optional' => 'Optional (User Choice)',
            'included' => 'Included in Price',
            'extra' => 'Extra Charges Apply',
        ];
    }

    /**
     * Get freight vehicle types
     */
    public static function getFreightVehicleTypes(): array
    {
        return [
            'SPS' => 'Small Pickup Service',
            'MPS' => 'Medium Pickup Service',
            'LCV' => 'Light Commercial Vehicle',
            'MCV' => 'Medium Commercial Vehicle',
            'HCV' => 'Heavy Commercial Vehicle',
            'CON20' => '20ft Container',
            'CON40' => '40ft Container',
            'TANKER' => 'Tanker',
            'WHOLE_LOT' => 'Whole Lot',
        ];
    }

    /**
     * Sync fulfillment status to order items and parent order
     * This ensures buyer sees updated status in their order view
     */
    public function syncFulfillmentStatusToOrderItems(): void
    {
        // Map fulfillment_status to shipment_flag
        $shipmentFlag = match ($this->fulfillment_status) {
            'pending', 'confirmed', 'processing' => 0, // Not Shipped
            'shipped' => 1, // Shipped
            'delivered' => 2, // Received
            default => 0,
        };

        // Update all order items belonging to this trader order
        $this->items()->update([
            'fulfillment_status' => $this->fulfillment_status,
            'shipment_flag' => $shipmentFlag,
        ]);

        // Update parent order status if all trader orders are at same status
        $this->syncParentOrderStatus();
    }

    /**
     * Sync parent order status based on all trader orders
     */
    protected function syncParentOrderStatus(): void
    {
        if (!$this->parent_order_id) {
            return;
        }

        $parentOrder = $this->parentOrder;
        if (!$parentOrder) {
            return;
        }

        // Get all trader orders for this parent
        $traderOrders = TraderOrder::where('parent_order_id', $this->parent_order_id)->get();

        // Check if all are delivered
        if ($traderOrders->every(fn($to) => $to->fulfillment_status === 'delivered')) {
            $parentOrder->updateStatus('delivered', 'All items delivered', auth('trader')->id() ?? null, 'trader');
        }
        // Check if all are shipped
        elseif ($traderOrders->every(fn($to) => in_array($to->fulfillment_status, ['shipped', 'delivered']))) {
            $parentOrder->updateStatus('shipped', 'All items shipped', auth('trader')->id() ?? null, 'trader');
        }
        // Check if any are processing
        elseif ($traderOrders->some(fn($to) => $to->fulfillment_status === 'processing')) {
            $parentOrder->updateStatus('processing', 'Order being processed', auth('trader')->id() ?? null, 'trader');
        }
    }

    /**
     * Override update method to auto-sync when fulfillment_status changes
     */
    public function update(array $attributes = [], array $options = [])
    {
        $oldStatus = $this->fulfillment_status;
        
        $result = parent::update($attributes, $options);
        
        // If fulfillment_status changed, sync to order items
        if (isset($attributes['fulfillment_status']) && $oldStatus !== $attributes['fulfillment_status']) {
            $this->syncFulfillmentStatusToOrderItems();
        }
        
        return $result;
    }

    /**
     * Dispatch Timeline Monitoring: Set committed dispatch date
     */
    public function setCommittedDispatchDate($date, $reason = null): void
    {
        $this->update([
            'committed_dispatch_date' => $date,
            'dispatch_delay_reason' => $reason,
        ]);
    }

    /**
     * Dispatch Timeline Monitoring: Check if dispatch is overdue
     */
    public function isDispatchOverdue(): bool
    {
        if (!$this->committed_dispatch_date) {
            return false;
        }

        // Already dispatched
        if ($this->actual_dispatch_date) {
            return false;
        }

        // Check if committed date has passed
        return now()->toDateString() > $this->committed_dispatch_date->toDateString() &&
               in_array($this->fulfillment_status, ['confirmed', 'processing']);
    }

    /**
     * Dispatch Timeline Monitoring: Mark as dispatched
     */
    public function markAsDispatched($dispatchDate = null, $delayReason = null): void
    {
        $this->update([
            'actual_dispatch_date' => $dispatchDate ?? now(),
            'dispatch_delay_reason' => $delayReason,
            'dispatch_overdue' => false, // Clear overdue flag
        ]);
    }

    /**
     * Dispatch Timeline Monitoring: Get dispatch status
     */
    public function getDispatchStatus(): array
    {
        if (!$this->committed_dispatch_date) {
            return [
                'status' => 'no_commitment',
                'message' => 'No dispatch commitment set',
                'class' => 'secondary',
            ];
        }

        if ($this->actual_dispatch_date) {
            $onTime = $this->actual_dispatch_date->toDateString() <= $this->committed_dispatch_date->toDateString();
            return [
                'status' => $onTime ? 'dispatched_on_time' : 'dispatched_late',
                'message' => $onTime ? 'Dispatched on time' : 'Dispatched late',
                'class' => $onTime ? 'success' : 'warning',
                'committed' => $this->committed_dispatch_date->format('d M Y'),
                'actual' => $this->actual_dispatch_date->format('d M Y H:i'),
            ];
        }

        if ($this->isDispatchOverdue()) {
            $daysOverdue = now()->diffInDays($this->committed_dispatch_date);
            return [
                'status' => 'overdue',
                'message' => "Overdue by {$daysOverdue} day(s)",
                'class' => 'danger',
                'committed' => $this->committed_dispatch_date->format('d M Y'),
                'days_overdue' => $daysOverdue,
            ];
        }

        $daysRemaining = now()->diffInDays($this->committed_dispatch_date, false);
        return [
            'status' => 'pending',
            'message' => "Due in {$daysRemaining} day(s)",
            'class' => $daysRemaining <= 1 ? 'warning' : 'info',
            'committed' => $this->committed_dispatch_date->format('d M Y'),
            'days_remaining' => $daysRemaining,
        ];
    }

    /**
     * Dispatch Timeline Monitoring: Scope for overdue dispatches
     */
    public function scopeOverdueDispatches($query)
    {
        return $query->whereNotNull('committed_dispatch_date')
            ->where('committed_dispatch_date', '<', now()->toDateString())
            ->whereNull('actual_dispatch_date')
            ->whereIn('fulfillment_status', ['confirmed', 'processing']);
    }

    /**
     * Dispatch Timeline Monitoring: Scope for upcoming dispatches
     */
    public function scopeUpcomingDispatches($query, $days = 3)
    {
        return $query->whereNotNull('committed_dispatch_date')
            ->where('committed_dispatch_date', '>=', now()->toDateString())
            ->where('committed_dispatch_date', '<=', now()->addDays($days)->toDateString())
            ->whereNull('actual_dispatch_date')
            ->whereIn('fulfillment_status', ['confirmed', 'processing']);
    }
}

