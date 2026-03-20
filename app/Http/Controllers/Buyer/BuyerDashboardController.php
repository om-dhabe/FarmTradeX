<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Trader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BuyerDashboardController extends Controller
{
    /**
     * Display the buyer dashboard with statistics.
     */
    public function index()
    {
        $buyer = Auth::user();

        // Gather statistics
        $stats = [
            'active_orders' => Order::where('buyer_id', $buyer->id)
                ->whereIn('order_status', ['pending', 'processing', 'shipped'])
                ->count(),
            'pending_payment_orders' => Order::where('buyer_id', $buyer->id)
                ->where('payment_status', 'pending')
                ->count(),
            'total_orders' => Order::where('buyer_id', $buyer->id)->count(),
            'total_spent' => Order::where('buyer_id', $buyer->id)
                ->where('payment_status', 'paid')
                ->sum('total_amount'),
        ];

        // Get recent purchases
        $recentPurchases = Order::where('buyer_id', $buyer->id)
            ->with(['traderOrders.trader', 'items.product'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Get favorite products (products buyer has ordered before)
        $favoriteProducts = Product::whereHas('orderItems', function ($q) use ($buyer) {
            $q->whereHas('order', function ($q2) use ($buyer) {
                $q2->where('buyer_id', $buyer->id);
            });
        })
            ->withCount(['orderItems' => function ($q) use ($buyer) {
                $q->whereHas('order', function ($q2) use ($buyer) {
                    $q2->where('buyer_id', $buyer->id);
                });
            }])
            ->orderBy('order_items_count', 'desc')
            ->take(6)
            ->get();

        // Recommended products (popular products buyer hasn't ordered)
        $recommendedProducts = Product::where('is_active', true)
            ->where('approval_status', 1)
            ->whereDoesntHave('orderItems', function ($q) use ($buyer) {
                $q->whereHas('order', function ($q2) use ($buyer) {
                    $q2->where('buyer_id', $buyer->id);
                });
            })
            ->inRandomOrder()
            ->take(6)
            ->get();

        return view('buyer.dashboard', compact('stats', 'recentPurchases', 'favoriteProducts', 'recommendedProducts'));
    }

    /**
     * Display active orders (status 1-2).
     */
    public function activeOrders(Request $request)
    {
        $buyer = Auth::user();

        $query = Order::where('buyer_id', $buyer->id)
            ->whereIn('order_status', ['pending', 'processing', 'shipped'])
            ->with(['traderOrders.trader', 'items.product', 'items.inventory']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('traderOrders', function ($q2) use ($search) {
                        $q2->where('trader_order_number', 'like', "%{$search}%");
                    });
            });
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('buyer.orders.active', compact('orders'));
    }

    /**
     * Display all orders history.
     */
    public function ordersHistory(Request $request)
    {
        $buyer = Auth::user();

        $query = Order::where('buyer_id', $buyer->id)
            ->with(['traderOrders.trader', 'items.product']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('order_status', $request->status);
        }

        // Filter by seller
        if ($request->filled('seller')) {
            $query->whereHas('traderOrders', function ($q) use ($request) {
                $q->where('trader_id', $request->seller);
            });
        }

        // Date range filter
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('traderOrders', function ($q2) use ($search) {
                        $q2->where('trader_order_number', 'like', "%{$search}%");
                    });
            });
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(15);

        // Get sellers for filter
        $sellers = Trader::whereHas('traderOrders', function ($q) use ($buyer) {
            $q->whereHas('parentOrder', function ($q2) use ($buyer) {
                $q2->where('buyer_id', $buyer->id);
            });
        })->get();

        return view('buyer.orders.history', compact('orders', 'sellers'));
    }

    /**
     * Export orders history to CSV.
     */
    public function exportOrdersCSV(Request $request)
    {
        $buyer = Auth::user();

        $query = Order::where('buyer_id', $buyer->id)
            ->with(['traderOrders.trader', 'items.product']);

        // Apply same filters as history view
        if ($request->filled('status')) {
            $query->where('order_status', $request->status);
        }
        if ($request->filled('seller')) {
            $query->whereHas('traderOrders', function ($q) use ($request) {
                $q->where('trader_id', $request->seller);
            });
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
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('traderOrders', function ($q2) use ($search) {
                        $q2->where('trader_order_number', 'like', "%{$search}%");
                    });
            });
        }

        $orders = $query->orderBy('created_at', 'desc')->get();

        $filename = 'orders_history_' . date('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($orders) {
            $file = fopen('php://output', 'w');

            // CSV Headers
            fputcsv($file, [
                'Order Number',
                'Date',
                'Sellers',
                'Items Count',
                'Total Amount',
                'Payment Status',
                'Order Status',
                'Payment Method'
            ]);

            // CSV Data
            foreach ($orders as $order) {
                $sellers = $order->traderOrders->pluck('trader.business_name')->unique()->implode(', ');

                fputcsv($file, [
                    $order->order_number,
                    $order->created_at->format('Y-m-d H:i'),
                    $sellers,
                    $order->items->count(),
                    'INR ' . number_format((float)$order->total_amount, 2),
                    ucfirst($order->payment_status),
                    ucfirst($order->order_status),
                    $order->payment_method ?? 'N/A'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Display tentative orders (waiting for payment).
     */
    public function tentativeOrders()
    {
        $buyer = Auth::user();

        $orders = Order::where('buyer_id', $buyer->id)
            ->where('payment_status', 'pending')
            ->where('order_status', 'pending')
            ->with(['traderOrders.trader', 'items.product'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('buyer.orders.tentative', compact('orders'));
    }

    /**
     * Display issued purchase orders.
     */
    public function purchaseOrders(Request $request)
    {
        $buyer = Auth::user();

        $query = Order::where('buyer_id', $buyer->id)
            ->with(['traderOrders.trader']);

        // Filter by fulfillment status
        if ($request->filled('status')) {
            $query->whereHas('traderOrders', function ($q) use ($request) {
                $q->where('fulfillment_status', $request->status);
            });
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('buyer.orders.purchase-orders', compact('orders'));
    }

    /**
     * Display order details
     */
    public function show($orderId)
    {
        $buyer = Auth::user();

        $order = Order::where('buyer_id', $buyer->id)
            ->with(['items.product', 'items.inventory', 'traderOrders.trader', 'traderOrders.items'])
            ->findOrFail($orderId);

        return view('buyer.orders.show', compact('order'));
    }
}
