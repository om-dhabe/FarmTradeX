<?php

namespace App\Http\Controllers\Admin;

use App\Events\PaymentVerified;
use App\Http\Controllers\Controller;
use App\Models\CompanyMaster;
use App\Models\Order;
use App\Models\ProvisionalPO;
use App\Models\Trader;
use App\Models\TraderOrder;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AdminOrderController extends Controller
{
    protected OrderService $orderService;

    public function __construct(OrderService $orderService)
    {

        $this->orderService = $orderService;
    }

    /**
     * Display list of all orders and provisional POs with filters
     */
    public function index(Request $request)
    {
        // Get Orders
        $ordersQuery = Order::with(['buyer', 'items.product', 'items.trader'])
            ->orderBy('created_at', 'desc');

        // Get Provisional POs
        $provisionalPOsQuery = ProvisionalPO::with(['buyer', 'items.trader', 'items.product'])
            ->orderBy('created_at', 'desc');

        // Apply filters to both queries
        $this->applyFilters($ordersQuery, $provisionalPOsQuery, $request);

        // Get paginated results
        $orders = $ordersQuery->paginate(20, ['*'], 'orders_page');
        $provisionalPOs = $provisionalPOsQuery->paginate(20, ['*'], 'pos_page');

        // Combine results for unified display
        $combinedItems = collect();

        // Add Orders with type identifier
        $orders->getCollection()->each(function ($order) use (&$combinedItems) {
            $combinedItems->push([
                'type' => 'order',
                'id' => $order->id,
                'number' => $order->order_number,
                'buyer' => $order->buyer,
                'date' => $order->created_at,
                'total_amount' => $order->total_amount,
                'status' => $order->order_status,
                'payment_status' => $order->payment_status,
                'admin_confirmed' => $order->admin_confirmed,
                'split_to_traders' => $order->split_to_traders,
                'model' => $order,
            ]);
        });

        // Add Provisional POs with type identifier
        $provisionalPOs->getCollection()->each(function ($po) use (&$combinedItems) {
            $combinedItems->push([
                'type' => 'provisional_po',
                'id' => $po->id,
                'number' => $po->po_number,
                'buyer' => $po->buyer,
                'date' => $po->created_at,
                'total_amount' => $po->total_amount,
                'status' => $po->status_label,
                'payment_status' => $po->isPaymentVerified() ? 'paid' : ($po->isPaymentSubmitted() ? 'submitted' : 'pending'),
                'admin_confirmed' => $po->isApprovedAwaitingPayment() || $po->isPaymentVerified(),
                'split_to_traders' => $po->isConverted(),
                'model' => $po,
            ]);
        });

        // Sort combined items by date (newest first)
        $sortedItems = $combinedItems->sortByDesc('date')->values();

        // Create a LengthAwarePaginator for the combined results
        $perPage = 20;
        $currentPage = $request->get('page', 1);
        $items = $sortedItems->forPage($currentPage, $perPage);
        $paginatedItems = new \Illuminate\Pagination\LengthAwarePaginator(
            $items,
            $sortedItems->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'pageName' => 'page']
        );

        // Calculate statistics including Provisional POs
        $stats = $this->calculateStats();

        return view('admin.orders.index', compact('paginatedItems', 'stats'));
    }

    /**
     * Display order details with ALL items from all traders
     */
    public function show($id)
    {
        $order = Order::with([
            'buyer',
            'items.product',
            'items.trader',
            'items.inventory',
            'traderOrders.trader',
            'traderOrders.items',
            'statusHistory.changedBy',
            'adminConfirmer'
        ])->findOrFail($id);

        // Group items by trader for display
        $itemsByTrader = $order->items->groupBy('trader_id');

        // Calculate trader-wise totals
        $traderTotals = [];
        foreach ($itemsByTrader as $traderId => $items) {
            $traderTotals[$traderId] = [
                'trader' => $items->first()->trader,
                'subtotal' => $items->sum('subtotal'),
                'tax_amount' => $items->sum('tax_amount'),
                'total' => $items->sum('total'),
                'commission_amount' => $items->sum('commission_l1') + $items->sum('commission_l2'),
                'items_count' => $items->count(),
            ];
        }

        return view('admin.orders.show', compact('order', 'itemsByTrader', 'traderTotals'));
    }

    /**
     * Confirm order (admin approval)
     */
    public function confirm(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        // Check if already confirmed
        if ($order->admin_confirmed) {
            return back()->with('error', 'Order is already confirmed');
        }

        DB::beginTransaction();

        try {
            // Mark as confirmed by admin
            $order->update([
                'admin_confirmed' => true,
                'admin_confirmed_by' => Auth::id(),
                'admin_confirmed_at' => now(),
                'order_status' => 'confirmed', // Update order status
                'confirmed_at' => now(),
            ]);

            // Create status history
            $order->statusHistory()->create([
                'old_status' => 'pending',
                'new_status' => 'confirmed',
                'notes' => $request->input('notes', 'Order confirmed by admin'),
                'changed_by' => Auth::id(),
                'changed_by_type' => 'admin',
            ]);

            DB::commit();

            // Clear pending approvals cache
            \Illuminate\Support\Facades\Cache::forget('pending_order_approvals');

            Log::info("Order {$order->order_number} confirmed by admin", [
                'order_id' => $order->id,
                'admin_id' => Auth::id(),
            ]);

            $message = 'Order confirmed successfully';

            // Auto-split order if payment is already received and not already split
            if ($order->isPaid() && !$order->split_to_traders) {
                $splitResult = $this->orderService->splitOrderToTraders($order, Auth::id());

                if ($splitResult['success']) {
                    $traderCount = count($splitResult['trader_orders']);
                    $message .= " - Order automatically split to {$traderCount} trader(s) for fulfillment";
                } else {
                    $message .= ' - Auto-split failed: ' . implode(', ', $splitResult['errors']);
                }
            }

            return back()->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Order confirmation failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to confirm order. Please try again.');
        }
    }

    /**
     * Add/Update payment details (mode, transaction ID, amount, etc.)
     */
    public function updatePayment(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'payment_method' => 'required|string|in:cod,online,bank_transfer,cheque,upi,neft,rtgs',
            'transaction_id' => 'nullable|string|max:100',
            'paid_amount' => 'required|numeric|min:0|max:' . $order->total_amount,
            'payment_date' => 'required|date',
            'payment_notes' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();

        try {
            $oldPaymentStatus = $order->payment_status;

            // Determine payment status based on paid amount
            $paymentStatus = 'pending';
            if ($validated['paid_amount'] >= $order->total_amount) {
                $paymentStatus = 'paid';
            } elseif ($validated['paid_amount'] > 0) {
                $paymentStatus = 'partial';
            }

            // Update payment details
            $order->update([
                'payment_method' => $validated['payment_method'],
                'transaction_id' => $validated['transaction_id'],
                'paid_amount' => $validated['paid_amount'],
                'paid_at' => $validated['payment_date'],
                'payment_status' => $paymentStatus,
                'admin_notes' => $validated['payment_notes'] ?? null,
            ]);

            // Create status history if payment status changed
            if ($oldPaymentStatus !== $paymentStatus) {
                $order->statusHistory()->create([
                    'old_status' => $order->order_status,
                    'new_status' => $order->order_status,
                    'notes' => "Payment updated: {$oldPaymentStatus} → {$paymentStatus}. Method: {$validated['payment_method']}, Amount: ₹{$validated['paid_amount']}",
                    'changed_by' => Auth::id(),
                    'changed_by_type' => 'admin',
                ]);
            }

            DB::commit();

            Log::info("Payment updated for order {$order->order_number}", [
                'order_id' => $order->id,
                'payment_method' => $validated['payment_method'],
                'paid_amount' => $validated['paid_amount'],
                'payment_status' => $paymentStatus,
            ]);

            $message = 'Payment details updated successfully';

            // Dispatch PaymentVerified event if payment is verified
            if ($paymentStatus === 'paid' && $order->buyer) {
                // Check if paymentReceipts relationship exists
                $paymentReceipt = null;
                if (method_exists($order, 'paymentReceipts')) {
                    $paymentReceipt = $order->paymentReceipts()->latest()->first();
                }
                event(new PaymentVerified($order, $order->buyer, $paymentReceipt));
            }

            // Auto-split order if payment is complete, order is confirmed, and not already split
            if ($paymentStatus === 'paid' && $order->admin_confirmed && !$order->split_to_traders) {
                // Auto-split the order to traders
                $splitResult = $this->orderService->splitOrderToTraders($order, Auth::id());

                if ($splitResult['success']) {
                    $traderCount = count($splitResult['trader_orders']);
                    $message .= " - Order automatically split to {$traderCount} trader(s) for fulfillment";
                } else {
                    $message .= ' - Order is ready to split, but auto-split failed: ' . implode(', ', $splitResult['errors']);
                }
            }

            return back()->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Payment update failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to update payment details. Please try again.');
        }
    }

    /**
     * Split order to traders (creates TraderOrders)
     */
    public function split($id)
    {
        $order = Order::findOrFail($id);

        // Use OrderService to split
        $result = $this->orderService->splitOrderToTraders($order, Auth::id());

        if ($result['success']) {
            $traderCount = count($result['trader_orders']);
            return back()->with('success', "Order split successfully to {$traderCount} trader(s)");
        } else {
            return back()->with('error', implode(', ', $result['errors']));
        }
    }

    /**
     * Cancel order
     */
    public function cancel(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'cancellation_reason' => 'required|string|max:500',
        ]);

        // Check if order can be cancelled
        if ($order->split_to_traders) {
            return back()->with('error', 'Cannot cancel order that has been split to traders');
        }

        $result = $this->orderService->cancelOrder(
            $order,
            $validated['cancellation_reason'],
            Auth::id(),
            'admin'
        );

        if ($result['success']) {
            $message = $result['message'];
            if (isset($result['refund_amount'])) {
                $message .= " Refund amount: \$" . number_format($result['refund_amount'], 2);
            }
            if (isset($result['penalty_amount'])) {
                $message .= " Penalty applied: \$" . number_format($result['penalty_amount'], 2);
            }
            return back()->with('success', $message);
        } else {
            return back()->with('error', $result['message']);
        }
    }

    /**
     * View all trader orders (split portions)
     */
    public function traderOrders(Request $request)
    {
        $query = TraderOrder::with(['parentOrder', 'trader', 'items'])
            ->orderBy('created_at', 'desc');

        // Filter by trader
        if ($request->filled('trader_id')) {
            $query->where('trader_id', $request->trader_id);
        }

        // Filter by fulfillment status
        if ($request->filled('fulfillment_status')) {
            $query->where('fulfillment_status', $request->fulfillment_status);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('trader_order_number', 'like', "%{$search}%")
                    ->orWhereHas('trader', function ($q2) use ($search) {
                        $q2->where('business_name', 'like', "%{$search}%");
                    });
            });
        }

        $traderOrders = $query->paginate(20);

        // Statistics
        $stats = [
            'total' => TraderOrder::count(),
            'pending' => TraderOrder::where('fulfillment_status', 'pending')->count(),
            'confirmed' => TraderOrder::where('fulfillment_status', 'confirmed')->count(),
            'processing' => TraderOrder::where('fulfillment_status', 'processing')->count(),
            'shipped' => TraderOrder::where('fulfillment_status', 'shipped')->count(),
            'delivered' => TraderOrder::where('fulfillment_status', 'delivered')->count(),
        ];

        // Get all traders for filter dropdown
        $traders = Trader::orderBy('organization_name')->orderBy('trader_name')->get();

        return view('admin.trader-orders.index', compact('traderOrders', 'stats', 'traders'));
    }

    /**
     * View individual trader order details
     */
    public function showTraderOrder($id)
    {
        $traderOrder = TraderOrder::with([
            'parentOrder.buyer',
            'trader',
            'items.product',
            'items.inventory'
        ])->findOrFail($id);

        return view('admin.trader-orders.show', compact('traderOrder'));
    }

    /**
     * Apply filters to both Orders and Provisional POs queries
     */
    private function applyFilters($ordersQuery, $provisionalPOsQuery, Request $request)
    {
        // Filter by status - map to appropriate statuses for each type
        if ($request->filled('status')) {
            $status = $request->status;

            // For Orders
            if (in_array($status, ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'])) {
                $ordersQuery->where('order_status', $status);
            }

            // For Provisional POs - map statuses
            switch ($status) {
                case 'pending':
                    $provisionalPOsQuery->where('status', ProvisionalPO::STATUS_PENDING_ADMIN_APPROVAL);
                    break;
                case 'approved':
                    $provisionalPOsQuery->where('status', ProvisionalPO::STATUS_APPROVED_AWAITING_PAYMENT);
                    break;
                case 'payment_submitted':
                    $provisionalPOsQuery->where('status', ProvisionalPO::STATUS_PAYMENT_SUBMITTED);
                    break;
                case 'confirmed':
                    $provisionalPOsQuery->where('status', ProvisionalPO::STATUS_PAYMENT_VERIFIED);
                    break;
                case 'rejected':
                    $provisionalPOsQuery->where('status', ProvisionalPO::STATUS_REJECTED);
                    break;
                case 'cancelled':
                    $provisionalPOsQuery->where('status', ProvisionalPO::STATUS_CANCELLED);
                    break;
            }
        }

        // Filter by payment status
        if ($request->filled('payment_status')) {
            $paymentStatus = $request->payment_status;

            // For Orders
            $ordersQuery->where('payment_status', $paymentStatus);

            // For Provisional POs - map payment statuses
            switch ($paymentStatus) {
                case 'pending':
                    $provisionalPOsQuery->whereNotIn('status', [
                        ProvisionalPO::STATUS_PAYMENT_SUBMITTED,
                        ProvisionalPO::STATUS_PAYMENT_VERIFIED,
                        ProvisionalPO::STATUS_CONVERTED_TO_ORDER
                    ]);
                    break;
                case 'paid':
                    $provisionalPOsQuery->whereIn('status', [
                        ProvisionalPO::STATUS_PAYMENT_VERIFIED,
                        ProvisionalPO::STATUS_CONVERTED_TO_ORDER
                    ]);
                    break;
            }
        }

        // Filter by admin confirmation
        if ($request->filled('admin_confirmed')) {
            $confirmed = $request->admin_confirmed === 'yes';

            // For Orders
            $ordersQuery->where('admin_confirmed', $confirmed);

            // For Provisional POs - admin approval status
            if ($confirmed) {
                $provisionalPOsQuery->whereIn('status', [
                    ProvisionalPO::STATUS_APPROVED_AWAITING_PAYMENT,
                    ProvisionalPO::STATUS_PAYMENT_SUBMITTED,
                    ProvisionalPO::STATUS_PAYMENT_VERIFIED,
                    ProvisionalPO::STATUS_CONVERTED_TO_ORDER
                ]);
            } else {
                $provisionalPOsQuery->whereIn('status', [
                    ProvisionalPO::STATUS_PENDING_ADMIN_APPROVAL,
                    ProvisionalPO::STATUS_REJECTED,
                    ProvisionalPO::STATUS_CANCELLED,
                    ProvisionalPO::STATUS_EXPIRED
                ]);
            }
        }

        // Filter by split status (only applies to Orders)
        if ($request->filled('split_to_traders')) {
            $split = $request->split_to_traders === 'yes';
            $ordersQuery->where('split_to_traders', $split);

            // For Provisional POs, converted status
            if ($split) {
                $provisionalPOsQuery->where('status', ProvisionalPO::STATUS_CONVERTED_TO_ORDER);
            } else {
                $provisionalPOsQuery->where('status', '!=', ProvisionalPO::STATUS_CONVERTED_TO_ORDER);
            }
        }

        // Search by number or buyer name
        if ($request->filled('search')) {
            $search = $request->search;

            // For Orders
            $ordersQuery->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('buyer', function ($q2) use ($search) {
                        $q2->where('business_name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });

            // For Provisional POs
            $provisionalPOsQuery->where(function ($q) use ($search) {
                $q->where('po_number', 'like', "%{$search}%")
                    ->orWhereHas('buyer', function ($q2) use ($search) {
                        $q2->where('business_name', 'like', "%{$search}%")
                            ->orWhere('name', 'like', "%{$search}%");
                    });
            });
        }

        // Date range filter
        if ($request->filled('from_date')) {
            $ordersQuery->whereDate('created_at', '>=', $request->from_date);
            $provisionalPOsQuery->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $ordersQuery->whereDate('created_at', '<=', $request->to_date);
            $provisionalPOsQuery->whereDate('created_at', '<=', $request->to_date);
        }
    }

    /**
     * Calculate statistics including both Orders and Provisional POs
     */
    private function calculateStats()
    {
        return [
            'total_orders' => Order::count() + ProvisionalPO::count(),
            'pending_confirmation' => Order::where('admin_confirmed', false)->count() +
                ProvisionalPO::where('status', ProvisionalPO::STATUS_PENDING_ADMIN_APPROVAL)->count(),
            'pending_payment' => Order::where('payment_status', 'pending')->count() +
                ProvisionalPO::whereIn('status', [
                    ProvisionalPO::STATUS_APPROVED_AWAITING_PAYMENT,
                    ProvisionalPO::STATUS_PAYMENT_SUBMITTED
                ])->count(),
            'ready_to_split' => Order::where('admin_confirmed', true)
                ->where('payment_status', 'paid')
                ->where('split_to_traders', false)
                ->count() +
                ProvisionalPO::where('status', ProvisionalPO::STATUS_PAYMENT_VERIFIED)->count(),
            'split_orders' => Order::where('split_to_traders', true)->count() +
                ProvisionalPO::where('status', ProvisionalPO::STATUS_CONVERTED_TO_ORDER)->count(),
            'total_revenue' => Order::where('payment_status', 'paid')->sum('total_amount') +
                ProvisionalPO::where('status', ProvisionalPO::STATUS_PAYMENT_VERIFIED)->sum('paid_amount'),
        ];
    }

    /**
     * Show reassignment form for failed seller
     */
    public function showReassignmentForm($id)
    {
        $order = Order::with(['buyer', 'items.trader'])->findOrFail($id);

        // Get all active traders except current seller(s)
        $currentSellerIds = $order->items->pluck('trader_id')->unique();
        $alternateSellers = \App\Models\Trader::where('is_active', true)
            ->whereNotIn('id', $currentSellerIds)
            ->orderBy('business_name')
            ->get();

        return view('admin.orders.reassign', compact('order', 'alternateSellers'));
    }

    /**
     * Initiate seller reassignment
     */
    public function initiateReassignment(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'new_seller_id' => 'required|exists:traders,id',
            'failure_reason' => 'required|string|max:500',
            'admin_reason' => 'nullable|string|max:500',
            'new_amount' => 'nullable|numeric|min:0',
        ]);

        $result = $this->orderService->reassignToAlternateSeller(
            $order,
            $validated['new_seller_id'],
            $validated['failure_reason'],
            Auth::id(),
            [
                'admin_reason' => $validated['admin_reason'] ?? null,
                'new_amount' => $validated['new_amount'] ?? $order->total_amount,
            ]
        );

        if ($result['success']) {
            return redirect()
                ->route('admin.orders.show', $order->id)
                ->with('success', $result['message']);
        } else {
            return back()
                ->withInput()
                ->with('error', $result['message']);
        }
    }

    /**
     * View all reassignments
     */
    public function viewReassignments(Request $request)
    {
        $query = \App\Models\OrderReassignment::with([
            'order',
            'originalSeller',
            'newSeller',
            'buyer',
            'admin'
        ])->orderBy('created_at', 'desc');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by buyer consent status
        if ($request->filled('consent_status')) {
            $query->where('buyer_consent_status', $request->consent_status);
        }

        $reassignments = $query->paginate(20);

        // Statistics
        $stats = [
            'total' => \App\Models\OrderReassignment::count(),
            'pending_consent' => \App\Models\OrderReassignment::pendingConsent()->count(),
            'approved' => \App\Models\OrderReassignment::approved()->count(),
            'rejected' => \App\Models\OrderReassignment::where('status', 'rejected')->count(),
            'completed' => \App\Models\OrderReassignment::where('status', 'completed')->count(),
        ];

        return view('admin.reassignments.index', compact('reassignments', 'stats'));
    }

    /**
     * Show reassignment details
     */
    public function showReassignment($id)
    {
        $reassignment = \App\Models\OrderReassignment::with([
            'order.items',
            'originalSeller',
            'newSeller',
            'buyer',
            'admin',
            'traderOrder'
        ])->findOrFail($id);

        return view('admin.reassignments.show', compact('reassignment'));
    }
}

