<?php

namespace App\Http\Controllers\Trader;

use App\Http\Controllers\Controller;
use App\Models\TraderOrder;
use App\Services\TraderOrderPdfService;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class TraderOrderController extends Controller
{
    public function __construct()
    {
        // Middleware is applied at route level
    }

    /**
     * Display trader's orders (split portions assigned to this trader)
     */
    public function index(Request $request)
    {
        $trader = Auth::guard('trader')->user();

        $query = TraderOrder::with(['parentOrder.buyer', 'items.product', 'items.inventory'])
            ->where('trader_id', $trader->id)
            ->orderBy('created_at', 'desc');

        // Filter by tab (active/closed/all)
        $tab = $request->get('tab', 'active');
        if ($tab === 'active') {
            $query->whereIn('fulfillment_status', ['pending', 'confirmed', 'processing', 'shipped']);
        } elseif ($tab === 'closed') {
            $query->where('fulfillment_status', 'delivered');
        }
        // 'all' tab shows everything - no additional filter

        // Filter by fulfillment status
        if ($request->filled('status')) {
            $query->where('fulfillment_status', $request->status);
        }

        // Date range filter
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        // Search by order number
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('trader_order_number', 'like', "%{$search}%")
                    ->orWhere('supplier_po_number', 'like', "%{$search}%")
                    ->orWhereHas('parentOrder', function ($q2) use ($search) {
                        $q2->where('order_number', 'like', "%{$search}%");
                    });
            });
        }

        $traderOrders = $query->paginate(20);

        // Statistics
        $stats = [
            'total' => TraderOrder::where('trader_id', $trader->id)->count(),
            'pending' => TraderOrder::where('trader_id', $trader->id)->where('fulfillment_status', 'pending')->count(),
            'confirmed' => TraderOrder::where('trader_id', $trader->id)->where('fulfillment_status', 'confirmed')->count(),
            'processing' => TraderOrder::where('trader_id', $trader->id)->where('fulfillment_status', 'processing')->count(),
            'shipped' => TraderOrder::where('trader_id', $trader->id)->where('fulfillment_status', 'shipped')->count(),
            'delivered' => TraderOrder::where('trader_id', $trader->id)->where('fulfillment_status', 'delivered')->count(),
            'total_revenue' => TraderOrder::where('trader_id', $trader->id)->where('fulfillment_status', 'delivered')->sum('total_amount'),
        ];

        return view('trader.seller-orders.index', compact('traderOrders', 'stats'));
    }

    /**
     * Display specific trader order details
     */
    public function show($id)
    {
        $trader = Auth::guard('trader')->user();

        $traderOrder = TraderOrder::with([
            'parentOrder.buyer',
            'items.product',
            'items.inventory'
        ])->where('trader_id', $trader->id)
            ->findOrFail($id);

        return view('trader.seller-orders.show', compact('traderOrder'));
    }

    /**
     * Update fulfillment status
     */
    public function updateStatus(Request $request, $id)
    {
        $trader = Auth::guard('trader')->user();

        $validated = $request->validate([
            'fulfillment_status' => 'required|in:confirmed,processing,shipped,delivered',
            'tracking_number' => 'nullable|string|max:100',
            'courier_name' => 'nullable|string|max:100',
            'fulfillment_notes' => 'nullable|string|max:500',
        ]);

        $traderOrder = TraderOrder::where('trader_id', $trader->id)->findOrFail($id);

        try {
            $traderOrder->updateFulfillmentStatus(
                $validated['fulfillment_status'],
                $validated
            );

            // Sync numeric status field
            $traderOrder->syncStatusField();

            return back()->with('success', 'Order status updated successfully');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to update order status. Please try again.');
        }
    }

    /**
     * Print packing slip for warehouse
     */
    public function packingSlip($id)
    {
        $trader = Auth::guard('trader')->user();

        $traderOrder = TraderOrder::with([
            'parentOrder.buyer',
            'items.product',
            'items.inventory'
        ])->where('trader_id', $trader->id)
            ->findOrFail($id);

        return view('trader.seller-orders.packing-slip', compact('traderOrder'));
    }

    /**
     * Generate and download PDF for supplier order
     */
    public function downloadPdf($id)
    {
        $trader = Auth::guard('trader')->user();

        $traderOrder = TraderOrder::with([
            'parentOrder.buyer',
            'items.product',
            'items.inventory'
        ])->where('trader_id', $trader->id)
            ->findOrFail($id);

        try {
            return TraderOrderPdfService::downloadPdf($traderOrder);
        } catch (\Exception $e) {
            Log::error('PDF download failed', [
                'trader_order_id' => $id,
                'trader_id' => $trader->id,
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Failed to generate PDF. Please try again.');
        }
    }

    /**
     * Regenerate PDF for supplier order
     */
    public function regeneratePdf($id)
    {
        $trader = Auth::guard('trader')->user();

        $traderOrder = TraderOrder::where('trader_id', $trader->id)->findOrFail($id);

        try {
            TraderOrderPdfService::generateSupplierOrderPdf($traderOrder);

            return back()->with('success', 'PDF regenerated successfully');
        } catch (\Exception $e) {
            Log::error('PDF regeneration failed', [
                'trader_order_id' => $id,
                'trader_id' => $trader->id,
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Failed to regenerate PDF. Please try again.');
        }
    }

    /**
     * Cancel a trader order (Seller Cancellation)
     * For cases like out of stock, force majeure, etc.
     */
    public function cancel(Request $request, $id)
    {
        $trader = Auth::guard('trader')->user();

        $traderOrder = TraderOrder::where('trader_id', $trader->id)->findOrFail($id);

        // Validate request
        $validated = $request->validate([
            'reason' => 'required|string|max:500',
            'cancellation_type' => 'required|in:out_of_stock,force_majeure,quality_issue,other'
        ]);

        // Check if trader order can be cancelled
        if (!in_array($traderOrder->fulfillment_status, ['pending', 'confirmed'])) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'This order cannot be cancelled as it has already been processed/shipped.'
                ], 400);
            }
            return back()->with('error', 'This order cannot be cancelled as it has already been processed/shipped.');
        }

        try {
            // Update trader order status
            $traderOrder->fulfillment_status = 'cancelled';
            $traderOrder->cancellation_reason = $validated['reason'];
            $traderOrder->cancellation_type = $validated['cancellation_type'];
            $traderOrder->cancelled_at = now();
            $traderOrder->save();

            // If this is the only trader order for the parent order, cancel the parent order
            $parentOrder = $traderOrder->parentOrder;
            $remainingTraderOrders = TraderOrder::where('parent_order_id', $parentOrder->id)
                ->where('fulfillment_status', '!=', 'cancelled')
                ->count();

            if ($remainingTraderOrders === 0) {
                // All trader orders are cancelled, cancel the parent order
                $orderService = new OrderService();
                $result = $orderService->cancelOrder(
                    $parentOrder,
                    "All sellers cancelled their portions. Reason: {$validated['reason']}",
                    $trader->id,
                    'seller'
                );

                $message = "Order cancelled successfully. " . $result['message'];
            } else {
                // Partial cancellation - restore inventory and adjust parent order
                $this->handlePartialTraderOrderCancellation($traderOrder);
                $message = "Your portion of the order has been cancelled. The remaining items will still be fulfilled by other sellers.";
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $message
                ]);
            }

            return back()->with('success', $message);
        } catch (\Exception $e) {
            Log::error('Trader order cancellation failed', [
                'trader_order_id' => $id,
                'trader_id' => $trader->id,
                'error' => $e->getMessage()
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to cancel order. Please try again.'
                ], 500);
            }

            return back()->with('error', 'Failed to cancel order. Please try again.');
        }
    }

    /**
     * Handle partial trader order cancellation
     * Restore inventory and adjust parent order totals
     */
    protected function handlePartialTraderOrderCancellation(TraderOrder $traderOrder): void
    {
        // Restore inventory for cancelled trader order items
        foreach ($traderOrder->items as $item) {
            if ($item->inventory) {
                $item->inventory->increment('available_quantity', $item->quantity);
            }
        }

        // Adjust parent order totals
        $parentOrder = $traderOrder->parentOrder;
        $parentOrder->subtotal -= $traderOrder->subtotal;
        $parentOrder->tax_amount -= $traderOrder->tax_amount;
        $parentOrder->total_amount -= $traderOrder->total_amount;
        $parentOrder->save();

        // Add note to parent order
        $parentOrder->statusHistory()->create([
            'old_status' => $parentOrder->order_status,
            'new_status' => $parentOrder->order_status,
            'notes' => "Partial cancellation: Trader order {$traderOrder->trader_order_number} cancelled by seller. Amount adjusted: \${$traderOrder->total_amount}",
            'changed_by' => $traderOrder->trader_id,
            'changed_by_type' => 'seller',
        ]);

        Log::info("Partial trader order cancellation processed", [
            'trader_order_id' => $traderOrder->id,
            'parent_order_id' => $parentOrder->id,
            'cancelled_amount' => $traderOrder->total_amount,
            'new_parent_total' => $parentOrder->total_amount
        ]);
    }

    /**
     * Export orders to CSV
     */
    public function export(Request $request)
    {
        $trader = Auth::guard('trader')->user();

        $query = TraderOrder::with(['parentOrder.buyer', 'items.product'])
            ->where('trader_id', $trader->id)
            ->orderBy('created_at', 'desc');

        // Apply same filters as index
        $tab = $request->get('tab', 'active');
        if ($tab === 'active') {
            $query->whereIn('fulfillment_status', ['pending', 'confirmed', 'processing', 'shipped']);
        } elseif ($tab === 'closed') {
            $query->where('fulfillment_status', 'delivered');
        }

        if ($request->filled('status')) {
            $query->where('fulfillment_status', $request->status);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('trader_order_number', 'like', "%{$search}%")
                    ->orWhere('supplier_po_number', 'like', "%{$search}%")
                    ->orWhereHas('parentOrder', function ($q2) use ($search) {
                        $q2->where('order_number', 'like', "%{$search}%");
                    });
            });
        }

        $orders = $query->get();

        // Generate CSV
        $filename = 'seller-orders-' . now()->format('Y-m-d-His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($orders) {
            $file = fopen('php://output', 'w');

            // CSV Headers
            fputcsv($file, [
                'Order Number',
                'PO Number',
                'Order Date',
                'Buyer Name',
                'Buyer City',
                'Items Count',
                'Subtotal',
                'Tax',
                'Total Amount',
                'Status',
                'Tracking Number',
                'Courier Name'
            ]);

            // CSV Data
            foreach ($orders as $order) {
                fputcsv($file, [
                    $order->trader_order_number,
                    $order->supplier_po_number ?? '-',
                    $order->created_at->format('Y-m-d H:i:s'),
                    $order->buyer_details['business_name'] ?? 'N/A',
                    $order->shipping_address['city'] ?? '-',
                    $order->items->count(),
                    number_format((float)$order->subtotal, 2, '.', ''),
                    number_format((float)$order->tax_amount, 2, '.', ''),
                    number_format((float)$order->total_amount, 2, '.', ''),
                    ucfirst($order->fulfillment_status),
                    $order->tracking_number ?? '-',
                    $order->courier_name ?? '-'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
