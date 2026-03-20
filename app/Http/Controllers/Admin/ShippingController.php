<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TraderOrder;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    /**
     * View all shipments (admin monitoring)
     */
    public function index(Request $request)
    {
        $query = TraderOrder::with(['order.buyer', 'trader', 'items.product'])
            ->whereIn('fulfillment_status', ['processing', 'shipped', 'delivered']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('fulfillment_status', $request->status);
        }

        // Filter by transport mode
        if ($request->filled('transport_mode')) {
            $query->where('transport_mode', $request->transport_mode);
        }

        // Filter by trader
        if ($request->filled('trader_id')) {
            $query->where('trader_id', $request->trader_id);
        }

        // Filter by goods not received
        if ($request->filled('pending_receipt')) {
            $query->where('fulfillment_status', 'shipped')
                ->where('goods_received_confirmed', false);
        }

        // Filter by overdue (shipped > 7 days, not received)
        if ($request->filled('overdue')) {
            $query->where('fulfillment_status', 'shipped')
                ->where('goods_received_confirmed', false)
                ->where('shipped_at', '<', now()->subDays(7));
        }

        // Search by order number or tracking number
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('trader_order_number', 'like', "%{$search}%")
                    ->orWhere('tracking_number', 'like', "%{$search}%")
                    ->orWhere('supplier_po_number', 'like', "%{$search}%");
            });
        }

        $shipments = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();

        return view('admin.shipping.index', compact('shipments'));
    }

    /**
     * View shipment details
     */
    public function show($orderId)
    {
        $order = TraderOrder::with(['order.buyer', 'trader', 'items.product'])
            ->findOrFail($orderId);

        return view('admin.shipping.show', compact('order'));
    }

    /**
     * Task 47: Get orders needing follow-up
     */
    public function needsFollowUp()
    {
        $orders = TraderOrder::with(['order.buyer', 'trader'])
            ->where('fulfillment_status', 'shipped')
            ->where('goods_received_confirmed', false)
            ->where('shipped_at', '<', now()->subDays(7))
            ->orderBy('shipped_at', 'asc')
            ->paginate(20);

        return view('admin.shipping.follow_up', compact('orders'));
    }

    /**
     * Task 47: Send follow-up reminder to buyer
     */
    public function sendFollowUp(Request $request, $orderId)
    {
        $order = TraderOrder::findOrFail($orderId);

        // Record follow-up
        $order->recordFollowUp($request->notes);

        // Notify buyer
        $order->notifyBuyer();

        return redirect()->route('admin.shipping.needs-follow-up')
            ->with('success', 'Follow-up reminder sent to buyer');
    }

    /**
     * Force close shipment (admin override)
     */
    public function forceClose(Request $request, $orderId)
    {
        $order = TraderOrder::findOrFail($orderId);

        $order->update([
            'fulfillment_status' => 'delivered',
            'delivered_at' => now(),
            'goods_received_confirmed' => true,
            'goods_received_at' => now(),
            'goods_received_notes' => 'Force closed by admin: ' . $request->reason,
        ]);

        // Trigger payment release
        $order->triggerSupplierPaymentRelease();

        return redirect()->route('admin.shipping.show', $orderId)
            ->with('success', 'Shipment force closed successfully');
    }

    /**
     * Dashboard stats
     */
    public function dashboard()
    {
        $stats = [
            'in_transit' => TraderOrder::where('fulfillment_status', 'shipped')
                ->where('goods_received_confirmed', false)
                ->count(),
            'delivered' => TraderOrder::where('fulfillment_status', 'delivered')
                ->whereDate('delivered_at', '>=', now()->subDays(7))
                ->count(),
            'needs_follow_up' => TraderOrder::where('fulfillment_status', 'shipped')
                ->where('goods_received_confirmed', false)
                ->where('shipped_at', '<', now()->subDays(7))
                ->count(),
            'pending_pickup' => TraderOrder::whereNotNull('pickup_scheduled_at')
                ->whereNull('actual_pickup_at')
                ->count(),
        ];

        $recentShipments = TraderOrder::with(['order.buyer', 'trader'])
            ->whereIn('fulfillment_status', ['processing', 'shipped', 'delivered'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.shipping.dashboard', compact('stats', 'recentShipments'));
    }
}
