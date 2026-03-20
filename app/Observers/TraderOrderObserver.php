<?php

namespace App\Observers;

use App\Events\OrderShipped;
use App\Events\OrderDelivered;
use App\Events\TraderOrderShipped;
use App\Events\TraderOrderDelivered;
use App\Models\TraderOrder;
use Illuminate\Support\Facades\Cache;

class TraderOrderObserver
{
    /**
     * Handle the TraderOrder "created" event.
     */
    public function created(TraderOrder $traderOrder): void
    {
        $this->clearShipmentCache();
    }

    /**
     * Handle the TraderOrder "updated" event.
     */
    public function updated(TraderOrder $traderOrder): void
    {
        // Clear cache if fulfillment status or shipping dates changed
        if ($traderOrder->isDirty(['fulfillment_status', 'shipped_at', 'delivered_at'])) {
            $this->clearShipmentCache();
        }

        // Dispatch OrderShipped event when fulfillment status changes to 'shipped'
        if ($traderOrder->isDirty('fulfillment_status') && $traderOrder->fulfillment_status === 'shipped') {
            $order = $traderOrder->order;
            if ($order && $order->buyer) {
                event(new OrderShipped($traderOrder, $order->buyer));
            }
            
            // Also notify the seller
            if ($traderOrder->trader) {
                event(new TraderOrderShipped($traderOrder, $traderOrder->trader));
            }
        }

        // Dispatch OrderDelivered event when all trader orders are delivered
        if ($traderOrder->isDirty('fulfillment_status') && $traderOrder->fulfillment_status === 'delivered') {
            $order = $traderOrder->order;
            
            // Notify the seller
            if ($traderOrder->trader) {
                event(new TraderOrderDelivered($traderOrder, $traderOrder->trader));
            }
            
            if ($order && $order->buyer) {
                // Check if all trader orders for this order are delivered
                $allDelivered = $order->traderOrders()
                    ->where('fulfillment_status', '!=', 'delivered')
                    ->count() === 0;
                
                if ($allDelivered) {
                    event(new OrderDelivered($order, $order->buyer));
                }
            }
        }
    }

    /**
     * Handle the TraderOrder "deleted" event.
     */
    public function deleted(TraderOrder $traderOrder): void
    {
        $this->clearShipmentCache();
    }

    /**
     * Clear shipment-related cache
     */
    protected function clearShipmentCache(): void
    {
        // Clear shipment stats cache (we can't clear all variations, so clear common ones)
        Cache::forget('shipment_stats_' . md5(json_encode([])));
        
        // Clear last 30 days cache
        $filters = [
            'from_date' => now()->subDays(30)->format('Y-m-d'),
            'to_date' => now()->format('Y-m-d'),
        ];
        Cache::forget('shipment_stats_' . md5(json_encode($filters)));

        // Clear seller performance cache (since it depends on trader orders)
        // Note: We use a pattern-based approach for seller-specific cache
        // In production, consider using cache tags for more efficient clearing
    }
}
