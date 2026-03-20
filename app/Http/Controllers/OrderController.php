<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    protected $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    /**
     * Display buyer's order list
     */
    public function index(Request $request)
    {
        $trader = Auth::guard('trader')->user();

        $query = Order::where('buyer_id', $trader->id)
            ->with(['items.trader', 'items.product'])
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

        // Calculate summary statistics
        $stats = [
            'total_orders' => Order::where('buyer_id', $trader->id)->count(),
            'pending' => Order::where('buyer_id', $trader->id)->byStatus('pending')->count(),
            'confirmed' => Order::where('buyer_id', $trader->id)->byStatus('confirmed')->count(),
            'shipped' => Order::where('buyer_id', $trader->id)->byStatus('shipped')->count(),
            'delivered' => Order::where('buyer_id', $trader->id)->byStatus('delivered')->count(),
            'cancelled' => Order::where('buyer_id', $trader->id)->byStatus('cancelled')->count(),
            'total_spent' => Order::where('buyer_id', $trader->id)
                ->where('payment_status', 'paid')
                ->sum('total_amount'),
        ];

        return view('orders.index', compact('orders', 'stats'));
    }

    /**
     * Display single order details (buyer view)
     */
    public function show($id)
    {
        $trader = Auth::guard('trader')->user();

        $order = Order::with([
            'items.trader',
            'items.product',
            'items.inventory',
            'statusHistory',
            'provisionalPo'
        ])
            ->where('buyer_id', $trader->id)
            ->findOrFail($id);

        // Group items by trader for multi-vendor display
        $itemsByTrader = $order->itemsByTrader();

        return view('orders.show', compact('order', 'itemsByTrader'));
    }

    /**
     * Cancel order (buyer action)
     */
    public function cancel(Request $request, $id)
    {
        $trader = Auth::guard('trader')->user();

        $order = Order::where('buyer_id', $trader->id)
            ->findOrFail($id);

        if (!$order->canBeCancelled()) {
            return response()->json([
                'success' => false,
                'message' => 'This order cannot be cancelled. It may have already been shipped or delivered.'
            ], 400);
        }

        $request->validate([
            'reason' => 'required|string|min:10|max:500',
        ]);

        try {
            $result = $this->orderService->cancelOrder(
                $order,
                $request->reason,
                $trader->id,
                'buyer'
            );
 
            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'message' => 'Order cancelled successfully.'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => $result['message'] ?? 'Failed to cancel order. Please try again or contact support.'
                ], 400);
            }
        } catch (\Exception $e) {
            Log::error('Order cancellation error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while cancelling the order.'
            ], 500);
        }
    }

    /**
     * Download order invoice (PDF)
     */
    public function downloadInvoice($id)
    {
        $trader = Auth::guard('trader')->user();

        $order = Order::with(['items.trader', 'items.product'])
            ->where('buyer_id', $trader->id)
            ->findOrFail($id);

        // TODO: Implement PDF invoice generation
        // return $this->invoiceService->generatePdf($order);

        return redirect()->back()->with('info', 'Invoice download feature coming soon.');
    }

    /**
     * Track order shipment
     */
    public function track($id)
    {
        $trader = Auth::guard('trader')->user();

        $order = Order::with([
            'items.trader',
            'items.product',
            'statusHistory'
        ])
            ->where('buyer_id', $trader->id)
            ->findOrFail($id);

        return view('orders.track', compact('order'));
    }

    // ==================== SELLER ROUTES ====================

    /**
     * Display seller's order list (orders containing their products)
     */
    public function sellerIndex(Request $request)
    {
        $trader = Auth::guard('trader')->user();

        // Get orders that contain items from this seller
        $query = Order::whereHas('items', function ($q) use ($trader) {
            $q->where('trader_id', $trader->id);
        })
            ->with(['buyer', 'items' => function ($q) use ($trader) {
                $q->where('trader_id', $trader->id)
                    ->with(['product', 'inventory']);
            }])
            ->orderBy('created_at', 'desc');

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->byStatus($request->status);
        }

        // Filter by fulfillment status
        if ($request->has('fulfillment_status') && $request->fulfillment_status !== 'all') {
            $query->whereHas('items', function ($q) use ($trader, $request) {
                $q->where('trader_id', $trader->id)
                    ->where('fulfillment_status', $request->fulfillment_status);
            });
        }

        // Date range filter
        if ($request->has('from_date') && $request->from_date) {
            $query->whereDate('order_date', '>=', $request->from_date);
        }

        if ($request->has('to_date') && $request->to_date) {
            $query->whereDate('order_date', '<=', $request->to_date);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $query->where('order_number', 'like', '%' . $request->search . '%');
        }

        $orders = $query->paginate(20);

        // Calculate seller statistics
        $stats = [
            'total_orders' => OrderItem::where('trader_id', $trader->id)->distinct('order_id')->count(),
            'pending' => OrderItem::where('trader_id', $trader->id)->byFulfillmentStatus('pending')->distinct('order_id')->count(),
            'confirmed' => OrderItem::where('trader_id', $trader->id)->byFulfillmentStatus('confirmed')->distinct('order_id')->count(),
            'shipped' => OrderItem::where('trader_id', $trader->id)->byFulfillmentStatus('shipped')->distinct('order_id')->count(),
            'delivered' => OrderItem::where('trader_id', $trader->id)->byFulfillmentStatus('delivered')->distinct('order_id')->count(),
            'total_revenue' => OrderItem::where('trader_id', $trader->id)
                ->whereHas('order', function ($q) {
                    $q->where('payment_status', 'paid');
                })
                ->sum('total'),
        ];

        return view('seller.orders.index', compact('orders', 'stats'));
    }

    /**
     * Display single order details for seller
     * Shows only items that belong to this seller
     */
    public function sellerShow($id)
    {
        $trader = Auth::guard('trader')->user();

        $order = Order::with([
            'buyer',
            'items' => function ($q) use ($trader) {
                $q->where('trader_id', $trader->id)
                    ->with(['product', 'inventory']);
            },
            'statusHistory'
        ])
            ->whereHas('items', function ($q) use ($trader) {
                $q->where('trader_id', $trader->id);
            })
            ->findOrFail($id);

        // Calculate seller's portion of the order
        $sellerItems = $order->items;
        $sellerTotal = $sellerItems->sum('total');

        return view('seller.orders.show', compact('order', 'sellerItems', 'sellerTotal'));
    }

    /**
     * Update order item fulfillment status (seller action)
     */
    public function updateFulfillmentStatus(Request $request, $orderId, $itemId)
    {
        $trader = Auth::guard('trader')->user();

        $request->validate([
            'status' => 'required|in:confirmed,processing,shipped,delivered,cancelled',
            'tracking_number' => 'required_if:status,shipped|nullable|string',
            'courier_name' => 'required_if:status,shipped|nullable|string',
            'notes' => 'nullable|string|max:500',
        ]);

        try {
            $orderItem = OrderItem::where('trader_id', $trader->id)
                ->where('order_id', $orderId)
                ->findOrFail($itemId);

            // Update fulfillment status
            $orderItem->updateFulfillmentStatus($request->status, [
                'tracking_number' => $request->tracking_number,
                'courier_name' => $request->courier_name,
                'shipped_quantity' => $request->status === 'shipped' ? $orderItem->quantity : $orderItem->shipped_quantity,
                'delivered_quantity' => $request->status === 'delivered' ? $orderItem->quantity : $orderItem->delivered_quantity,
            ]);

            // Add note to order status history
            $orderItem->order->statusHistory()->create([
                'old_status' => $orderItem->fulfillment_status,
                'new_status' => $request->status,
                'notes' => $request->notes ?? "Item '{$orderItem->product_name}' marked as {$request->status}",
                'changed_by' => $trader->id,
                'changed_by_type' => 'seller',
            ]);

            // Update order status if all items are in same status
            $this->updateOrderStatusBasedOnItems($orderItem->order);

            return response()->json([
                'success' => true,
                'message' => 'Fulfillment status updated successfully.'
            ]);
        } catch (\Exception $e) {
            Log::error('Fulfillment status update error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to update status. Please try again.'
            ], 500);
        }
    }

    /**
     * Update order overall status based on all items' fulfillment status
     */
    protected function updateOrderStatusBasedOnItems(Order $order)
    {
        $allItems = $order->items;
        $itemStatuses = $allItems->pluck('fulfillment_status')->unique();

        // If all items have same status, update order status accordingly
        if ($itemStatuses->count() === 1) {
            $status = $itemStatuses->first();

            $statusMapping = [
                'confirmed' => 'confirmed',
                'processing' => 'processing',
                'shipped' => 'shipped',
                'delivered' => 'delivered',
                'cancelled' => 'cancelled',
            ];

            if (isset($statusMapping[$status]) && $order->order_status !== $statusMapping[$status]) {
                $order->updateStatus($statusMapping[$status], 'Auto-updated based on all items status', null, 'system');
            }
        }
    }

    /**
     * Print packing slip for seller
     */
    public function printPackingSlip($orderId)
    {
        $trader = Auth::guard('trader')->user();

        $order = Order::with([
            'buyer',
            'items' => function ($q) use ($trader) {
                $q->where('trader_id', $trader->id)
                    ->with(['product', 'inventory']);
            }
        ])
            ->whereHas('items', function ($q) use ($trader) {
                $q->where('trader_id', $trader->id);
            })
            ->findOrFail($orderId);

        return view('seller.orders.packing-slip', compact('order'));
    }
}
