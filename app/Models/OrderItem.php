<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'trader_id',
        'trader_order_id',
        'product_id',
        'inventory_id',
        'product_name',
        'product_code',
        'product_specifications',
        'inventory_display_name',
        'quantity',
        'unit_price',
        'subtotal',
        'tax_rate',
        'tax_amount',
        'total',
        'fulfillment_status',
        'shipped_quantity',
        'delivered_quantity',
        'notes',
        'trader_details',
        'tracking_number',
        'courier_name',
        'shipped_at',
        'delivered_at',
        'shipment_flag',
        'received_at',
        'acknowledged_at',
        'buyer_acknowledgement_notes',
    ];

    protected $casts = [
        'product_specifications' => 'array',
        'trader_details' => 'array',
        'quantity' => 'integer',
        'shipped_quantity' => 'integer',
        'delivered_quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total' => 'decimal:2',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
        'received_at' => 'datetime',
        'acknowledged_at' => 'datetime',
        'shipment_flag' => 'integer',
    ];

    /**
     * Get the order this item belongs to
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the trader (supplier) for this item
     */
    public function trader(): BelongsTo
    {
        return $this->belongsTo(Trader::class, 'trader_id');
    }

    /**
     * Get the product
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the inventory item
     */
    public function inventory(): BelongsTo
    {
        return $this->belongsTo(ProductInventory::class, 'inventory_id');
    }

    /**
     * Check if item is fully shipped
     */
    public function isFullyShipped(): bool
    {
        return $this->shipped_quantity >= $this->quantity;
    }

    /**
     * Check if item is fully delivered
     */
    public function isFullyDelivered(): bool
    {
        return $this->delivered_quantity >= $this->quantity;
    }

    /**
     * Check if item can be shipped
     */
    public function canBeShipped(): bool
    {
        return in_array($this->fulfillment_status, ['pending', 'confirmed'])
            && !$this->isFullyShipped();
    }

    /**
     * Get remaining quantity to ship
     */
    public function getRemainingToShipAttribute(): int
    {
        return max(0, $this->quantity - $this->shipped_quantity);
    }

    /**
     * Get remaining quantity to deliver
     */
    public function getRemainingToDeliverAttribute(): int
    {
        return max(0, $this->shipped_quantity - $this->delivered_quantity);
    }

    /**
     * Get shipment flag label
     */
    public function getShipmentFlagLabelAttribute(): string
    {
        return match ($this->shipment_flag) {
            0 => 'Not Shipped',
            1 => 'Shipped',
            2 => 'Received',
            3 => 'Short Close',
            default => 'Unknown'
        };
    }

    /**
     * Check if item is acknowledged by buyer
     */
    public function isAcknowledged(): bool
    {
        return $this->acknowledged_at !== null;
    }

    /**
     * Mark item as shipped
     */
    public function markAsShipped(?array $data = []): void
    {
        $this->shipment_flag = 1;
        $this->fulfillment_status = 'shipped';
        $this->shipped_at = now();

        if (isset($data['tracking_number'])) {
            $this->tracking_number = $data['tracking_number'];
        }
        if (isset($data['courier_name'])) {
            $this->courier_name = $data['courier_name'];
        }
        if (isset($data['shipped_quantity'])) {
            $this->shipped_quantity = $data['shipped_quantity'];
        }

        $this->save();
    }

    /**
     * Mark item as received by buyer
     */
    public function markAsReceived(?string $notes = null): void
    {
        $this->shipment_flag = 2;
        $this->received_at = now();

        if ($notes) {
            $this->buyer_acknowledgement_notes = $notes;
        }

        $this->save();
    }

    /**
     * Mark item as acknowledged by buyer
     */
    public function markAsAcknowledged(?string $notes = null): void
    {
        $this->acknowledged_at = now();

        if ($notes) {
            $this->buyer_acknowledgement_notes = $notes;
        }

        $this->save();
    }

    /**
     * Mark item as short close
     */
    public function markAsShortClose(?string $notes = null): void
    {
        $this->shipment_flag = 3;

        if ($notes) {
            $this->buyer_acknowledgement_notes = $notes;
        }

        $this->save();
    }

    /**
     * Update fulfillment status
     */
    public function updateFulfillmentStatus(string $status, ?array $data = []): void
    {
        $this->fulfillment_status = $status;

        if (isset($data['shipped_quantity'])) {
            $this->shipped_quantity = $data['shipped_quantity'];
        }

        if (isset($data['delivered_quantity'])) {
            $this->delivered_quantity = $data['delivered_quantity'];
        }

        if (isset($data['tracking_number'])) {
            $this->tracking_number = $data['tracking_number'];
        }

        if (isset($data['courier_name'])) {
            $this->courier_name = $data['courier_name'];
        }

        if ($status === 'shipped') {
            $this->shipped_at = $this->shipped_at ?? now();
        }

        if ($status === 'delivered') {
            $this->delivered_at = $this->delivered_at ?? now();
        }

        $this->save();
    }

    /**
     * Scope for items by fulfillment status
     */
    public function scopeByFulfillmentStatus($query, string $status)
    {
        return $query->where('fulfillment_status', $status);
    }

    /**
     * Scope for items by trader
     */
    public function scopeForTrader($query, int $traderId)
    {
        return $query->where('trader_id', $traderId);
    }

    /**
     * Scope for pending fulfillment
     */
    public function scopePendingFulfillment($query)
    {
        return $query->whereIn('fulfillment_status', ['pending', 'confirmed']);
    }
}
