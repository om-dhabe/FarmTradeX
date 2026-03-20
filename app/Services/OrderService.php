<?php

namespace App\Services;

use App\Events\OrderSplitCompleted;
use App\Events\TraderOrderAssigned;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderReassignment;
use App\Models\ProvisionalPO;
use App\Models\ProvisionalPOItem;
use App\Models\Product;
use App\Models\ProductInventory;
use App\Models\Trader;
use App\Models\TraderOrder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class OrderService
{
    // ... existing methods ...

    /**
     * Reassign order to alternate seller when original seller fails
     * 
     * @param Order $order
     * @param int $newSellerId
     * @param string $failureReason
     * @param int $adminId
     * @param array $options
     * @return array{success: bool, reassignment: ?OrderReassignment, message: string}
     */
    public function reassignToAlternateSeller(
        Order $order,
        int $newSellerId,
        string $failureReason,
        int $adminId,
        array $options = []
    ): array {
        DB::beginTransaction();

        try {
            // Get original seller from first item
            $firstItem = $order->items->first();
            if (!$firstItem) {
                return [
                    'success' => false,
                    'reassignment' => null,
                    'message' => 'Order has no items'
                ];
            }

            $originalSellerId = $firstItem->trader_id;
            $newSeller = Trader::findOrFail($newSellerId);

            // Calculate new amount (could be different from original)
            $newAmount = $options['new_amount'] ?? $order->total_amount;
            $priceDifference = $newAmount - $order->total_amount;

            // Create reassignment record
            $reassignment = OrderReassignment::create([
                'order_id' => $order->id,
                'trader_order_id' => $order->traderOrders->first()?->id,
                'original_seller_id' => $originalSellerId,
                'new_seller_id' => $newSellerId,
                'buyer_id' => $order->buyer_id,
                'admin_id' => $adminId,
                'original_amount' => $order->total_amount,
                'new_amount' => $newAmount,
                'price_difference' => $priceDifference,
                'seller_failure_reason' => $failureReason,
                'admin_reason' => $options['admin_reason'] ?? 'Alternate seller arranged',
                'admin_remarks' => $options['admin_remarks'] ?? null,
                'seller_failure_reported_at' => now(),
                'buyer_consent_status' => OrderReassignment::CONSENT_PENDING,
                'buyer_consent_requested_at' => now(),
                'status' => OrderReassignment::STATUS_PENDING_CONSENT,
            ]);

            // Add status history
            $order->statusHistory()->create([
                'old_status' => $order->order_status,
                'new_status' => $order->order_status,
                'notes' => "Seller reassignment initiated. Original seller failed: {$failureReason}. Awaiting buyer consent for alternate seller.",
                'changed_by' => $adminId,
                'changed_by_type' => 'admin',
            ]);

            DB::commit();

            Log::info("Order reassignment initiated", [
                'order_id' => $order->id,
                'reassignment_id' => $reassignment->id,
                'original_seller' => $originalSellerId,
                'new_seller' => $newSellerId,
                'price_difference' => $priceDifference,
            ]);

            // TODO: Send notification to buyer for consent

            $message = "Reassignment request created. ";
            if ($priceDifference > 0) {
                $message .= "Price increase: ₹" . number_format($priceDifference, 2) . ". ";
            } elseif ($priceDifference < 0) {
                $message .= "Price decrease: ₹" . number_format(abs($priceDifference), 2) . ". ";
            }
            $message .= "Awaiting buyer consent.";

            return [
                'success' => true,
                'reassignment' => $reassignment,
                'message' => $message
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Order reassignment failed: ' . $e->getMessage(), [
                'order_id' => $order->id,
                'new_seller_id' => $newSellerId,
                'exception' => $e
            ]);

            return [
                'success' => false,
                'reassignment' => null,
                'message' => 'Failed to create reassignment request. Please try again.'
            ];
        }
    }

    /**
     * Process buyer consent approval for reassignment
     * 
     * @param OrderReassignment $reassignment
     * @param string|null $buyerRemarks
     * @return array{success: bool, message: string}
     */
    public function processBuyerConsentApproval(
        OrderReassignment $reassignment,
        ?string $buyerRemarks = null
    ): array {
        DB::beginTransaction();

        try {
            $order = $reassignment->order;

            // Approve consent
            $reassignment->approveBuyerConsent($buyerRemarks);

            // Update order items to new seller
            foreach ($order->items as $item) {
                $item->update([
                    'trader_id' => $reassignment->new_seller_id,
                ]);
            }

            // If order was already split, update TraderOrder
            if ($reassignment->trader_order_id) {
                $traderOrder = TraderOrder::find($reassignment->trader_order_id);
                if ($traderOrder) {
                    $traderOrder->update([
                        'trader_id' => $reassignment->new_seller_id,
                        'supplier_details' => [
                            'trader_id' => $reassignment->newSeller->id,
                            'business_name' => $reassignment->newSeller->business_name,
                            'gst_number' => $reassignment->newSeller->gst_number ?? null,
                        ],
                    ]);
                }
            }

            // Handle price difference if any
            if ($reassignment->price_difference != 0) {
                $order->update([
                    'total_amount' => $reassignment->new_amount,
                ]);
                // TODO: Process additional payment or refund
            }

            // Add status history
            $order->statusHistory()->create([
                'old_status' => $order->order_status,
                'new_status' => $order->order_status,
                'notes' => "Buyer approved seller reassignment. Order reassigned to new seller.",
                'changed_by' => $reassignment->buyer_id,
                'changed_by_type' => 'buyer',
            ]);

            // Mark reassignment as completed
            $reassignment->markAsCompleted();

            DB::commit();

            Log::info("Buyer approved reassignment", [
                'reassignment_id' => $reassignment->id,
                'order_id' => $order->id,
                'new_seller_id' => $reassignment->new_seller_id,
            ]);

            // TODO: Notify new seller to proceed with fulfillment

            return [
                'success' => true,
                'message' => 'Order successfully reassigned to alternate seller. Fulfillment will proceed.'
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Buyer consent approval failed: ' . $e->getMessage(), [
                'reassignment_id' => $reassignment->id,
                'exception' => $e
            ]);

            return [
                'success' => false,
                'message' => 'Failed to process approval. Please try again.'
            ];
        }
    }

    /**
     * Process buyer consent rejection for reassignment
     * 
     * @param OrderReassignment $reassignment
     * @param string $buyerRemarks
     * @return array{success: bool, message: string}
     */
    public function processBuyerConsentRejection(
        OrderReassignment $reassignment,
        string $buyerRemarks
    ): array {
        DB::beginTransaction();

        try {
            $order = $reassignment->order;

            // Reject consent
            $reassignment->rejectBuyerConsent($buyerRemarks);

            // Add status history
            $order->statusHistory()->create([
                'old_status' => $order->order_status,
                'new_status' => $order->order_status,
                'notes' => "Buyer rejected seller reassignment. Reason: {$buyerRemarks}. Proceeding with refund.",
                'changed_by' => $reassignment->buyer_id,
                'changed_by_type' => 'buyer',
            ]);

            DB::commit();

            Log::info("Buyer rejected reassignment", [
                'reassignment_id' => $reassignment->id,
                'order_id' => $order->id,
                'reason' => $buyerRemarks,
            ]);

            // Proceed with cancellation and refund
            $cancelResult = $this->cancelOrder(
                $order,
                "Buyer rejected alternate seller. " . $buyerRemarks,
                $reassignment->admin_id,
                'admin',
                ['penalty_percentage' => 0] // Full refund
            );

            return [
                'success' => true,
                'message' => 'Reassignment rejected. ' . $cancelResult['message']
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Buyer consent rejection failed: ' . $e->getMessage(), [
                'reassignment_id' => $reassignment->id,
                'exception' => $e
            ]);

            return [
                'success' => false,
                'message' => 'Failed to process rejection. Please try again.'
            ];
        }
    }
}
