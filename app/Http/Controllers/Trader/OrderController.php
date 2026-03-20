<?php

namespace App\Http\Controllers\Trader;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    /**
     * Display a listing of buyer's orders (BUYER VIEW - NO TRADER DETAILS)
     */
    public function index(Request $request)
    {
        $trader = Auth::guard('trader')->user();

        // Load orders WITHOUT trader relationship (hide trader details from buyer)
        $query = Order::with(['items.product', 'provisionalPo'])
            ->where('buyer_id', $trader->id)
            ->orderBy('created_at', 'desc');

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->byStatus($request->status);
        }

        // Filter by payment status
        if ($request->has('payment_status') && $request->payment_status !== 'all') {
            $query->where('payment_status', $request->payment_status);
        }

        // Filter by date range
        if ($request->has('from_date') && $request->from_date) {
            $query->whereDate('order_date', '>=', $request->from_date);
        }

        if ($request->has('to_date') && $request->to_date) {
            $query->whereDate('order_date', '<=', $request->to_date);
        }

        // Search by order number
        if ($request->has('search') && $request->search) {
            $query->where('order_number', 'like', '%' . $request->search . '%');
        }

        $orders = $query->paginate(20);

        // Get stats for dashboard
        $stats = [
            'total_orders' => Order::where('buyer_id', $trader->id)->count(),
            'pending_orders' => Order::where('buyer_id', $trader->id)->byStatus('pending')->count(),
            'completed_orders' => Order::where('buyer_id', $trader->id)->byStatus('delivered')->count(),
            'cancelled_orders' => Order::where('buyer_id', $trader->id)->byStatus('cancelled')->count(),
            'total_amount' => Order::where('buyer_id', $trader->id)->sum('total_amount'),
        ];

        return view('trader.orders.index', compact('orders', 'stats'));
    }

    /**
     * Display the specified order (BUYER VIEW - NO TRADER DETAILS)
     */
    public function show(Order $order)
    {
        $trader = Auth::guard('trader')->user();

        // Ensure the order belongs to the authenticated trader
        if ($order->buyer_id != $trader->id) {
            abort(403, 'Unauthorized access to this order.');
        }

        // Load order with items and ALL trader orders for shipment status
        // Note: Buyer needs to see all trader orders to check shipment status
        $order->load([
            'items.product',
            'items.inventory',
            'provisionalPo',
            'statusHistory',
            'traderOrders.items' // Load all trader orders with their items
        ]);

        // DO NOT pass itemsByTrader - buyer should not see trader grouping
        return view('trader.orders.show', compact('order'));
    }

    /**
     * Cancel an order (Buyer Cancellation)
     */
    public function cancel(Request $request, Order $order)
    {
        $trader = Auth::guard('trader')->user();

        // Ensure the order belongs to the authenticated trader
        if ($order->buyer_id != $trader->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to this order.'
            ], 403);
        }

        // Validate request
        $request->validate([
            'reason' => 'required|string|max:500'
        ]);

        // Use OrderService for complete cancellation workflow
        $orderService = new OrderService();
        $result = $orderService->cancelOrder(
            $order,
            $request->reason,
            $trader->id,
            'buyer'
        );

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'refund_amount' => $result['refund_amount'] ?? null
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => $result['message']
            ], 400);
        }
    }

    /**
     * Acknowledge delivery of an order item (Buyer Acknowledgement)
     * This triggers payment release to the supplier (Task 46)
     */
    public function acknowledgeDelivery(Request $request, Order $order, $itemId)
    {
        $trader = Auth::guard('trader')->user();

        // Ensure the order belongs to the authenticated trader
        if ($order->buyer_id != $trader->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to this order.'
            ], 403);
        }

        // Validate request
        $request->validate([
            'acknowledgement_notes' => 'nullable|string|max:1000',
            'action' => 'required|in:acknowledge'
        ]);

        try {
            // Find the order item
            $orderItem = $order->items()->findOrFail($itemId);

            // Find the trader order for this item
            $traderOrder = \App\Models\TraderOrder::where('parent_order_id', $order->id)
                ->whereHas('items', function($query) use ($itemId) {
                    $query->where('id', $itemId);
                })
                ->first();

            if (!$traderOrder) {
                return response()->json([
                    'success' => false,
                    'message' => 'Trader order not found for this item.'
                ], 404);
            }

            // Check if item can be acknowledged (must be shipped/delivered)
            if (!in_array($traderOrder->fulfillment_status, ['shipped', 'delivered'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'This item cannot be acknowledged yet. It must be shipped first.'
                ], 400);
            }

            // Check if already acknowledged
            if ($traderOrder->goods_received_confirmed) {
                return response()->json([
                    'success' => false,
                    'message' => 'This item has already been acknowledged.'
                ], 400);
            }

            // Mark goods as received in TraderOrder (Task 46)
            // This triggers payment release to supplier
            $traderOrder->markGoodsReceived($trader->id, $request->acknowledgement_notes);

            // Also mark order item as acknowledged for backward compatibility
            $orderItem->acknowledged_at = now();
            $orderItem->buyer_acknowledgement_notes = $request->acknowledgement_notes;
            $orderItem->save();

            // Add to order status history
            $order->statusHistory()->create([
                'old_status' => $order->order_status,
                'new_status' => $order->order_status,
                'notes' => "Buyer acknowledged delivery of item: {$orderItem->product_name}. Payment released to supplier.",
                'changed_by' => $trader->id,
                'changed_by_type' => 'buyer',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Delivery acknowledged successfully. Payment has been released to the supplier.'
            ]);
        } catch (\Exception $e) {
            Log::error('Buyer acknowledgement error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to process acknowledgement. Please try again.'
            ], 500);
        }
    }
}
