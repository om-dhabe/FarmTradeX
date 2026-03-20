<?php

namespace App\Services;

use App\Models\Order;
use App\Models\TraderOrder;
use App\Models\Trader;
use App\Models\Product;
use App\Models\ProvisionalPO;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class ReportService
{
    /**
     * Get shipment statistics
     */
    public function getShipmentStats(array $filters = []): array
    {
        $cacheKey = 'shipment_stats_' . md5(json_encode($filters));

        return Cache::remember($cacheKey, config('reports.cache_ttl'), function () use ($filters) {
            $query = TraderOrder::query();

            // Apply filters
            if (isset($filters['from_date'])) {
                $query->whereDate('created_at', '>=', $filters['from_date']);
            }
            if (isset($filters['to_date'])) {
                $query->whereDate('created_at', '<=', $filters['to_date']);
            }
            if (isset($filters['status'])) {
                $query->where('fulfillment_status', $filters['status']);
            }

            $totalShipments = $query->count();
            $deliveredShipments = (clone $query)->where('fulfillment_status', 'delivered')->count();
            $pendingShipments = (clone $query)->where('fulfillment_status', 'pending')->count();

            // Calculate average delivery time
            $avgDeliveryTime = (clone $query)
                ->whereNotNull('shipped_at')
                ->whereNotNull('delivered_at')
                ->selectRaw('AVG(DATEDIFF(delivered_at, shipped_at)) as avg_days')
                ->value('avg_days');

            // Calculate on-time delivery rate (assuming 7 days is on-time)
            $onTimeDeliveries = (clone $query)
                ->whereNotNull('shipped_at')
                ->whereNotNull('delivered_at')
                ->whereRaw('DATEDIFF(delivered_at, shipped_at) <= 7')
                ->count();

            $onTimeRate = $deliveredShipments > 0 ? ($onTimeDeliveries / $deliveredShipments) * 100 : 0;

            return [
                'total_shipments' => $totalShipments,
                'delivered_shipments' => $deliveredShipments,
                'pending_shipments' => $pendingShipments,
                'avg_delivery_time' => round($avgDeliveryTime ?? 0, 1),
                'on_time_rate' => round($onTimeRate, 2),
            ];
        });
    }

    /**
     * Get repeat customer statistics
     */
    public function getRepeatCustomerStats(array $filters = []): array
    {
        $cacheKey = 'repeat_customer_stats_' . md5(json_encode($filters));

        return Cache::remember($cacheKey, config('reports.cache_ttl'), function () use ($filters) {
            // Get buyers with more than one order
            $repeatCustomers = Trader::buyers()
                ->withCount(['orders as order_count' => function ($query) use ($filters) {
                    $query->where('payment_status', 'paid');
                    if (isset($filters['from_date'])) {
                        $query->whereDate('created_at', '>=', $filters['from_date']);
                    }
                    if (isset($filters['to_date'])) {
                        $query->whereDate('created_at', '<=', $filters['to_date']);
                    }
                }])
                ->withSum(['orders as total_revenue' => function ($query) use ($filters) {
                    $query->where('payment_status', 'paid');
                    if (isset($filters['from_date'])) {
                        $query->whereDate('created_at', '>=', $filters['from_date']);
                    }
                    if (isset($filters['to_date'])) {
                        $query->whereDate('created_at', '<=', $filters['to_date']);
                    }
                }], 'total_amount')
                ->having('order_count', '>', 1)
                ->get();

            $totalRepeatCustomers = $repeatCustomers->count();
            $totalRevenue = $repeatCustomers->sum('total_revenue');
            $avgOrdersPerCustomer = $totalRepeatCustomers > 0 ? $repeatCustomers->avg('order_count') : 0;
            $avgRevenuePerCustomer = $totalRepeatCustomers > 0 ? $totalRevenue / $totalRepeatCustomers : 0;

            return [
                'total_repeat_customers' => $totalRepeatCustomers,
                'total_revenue' => $totalRevenue,
                'avg_orders_per_customer' => round($avgOrdersPerCustomer, 2),
                'avg_revenue_per_customer' => round($avgRevenuePerCustomer, 2),
            ];
        });
    }

    /**
     * Get sales statistics
     */
    public function getSalesStats(string $period = 'month'): array
    {
        $cacheKey = 'sales_stats_' . $period;

        return Cache::remember($cacheKey, config('reports.cache_ttl'), function () use ($period) {
            $startDate = match ($period) {
                'month' => Carbon::now()->startOfMonth(),
                'quarter' => Carbon::now()->startOfQuarter(),
                'year' => Carbon::now()->startOfYear(),
                default => Carbon::now()->startOfMonth(),
            };

            $currentRevenue = Order::where('payment_status', 'paid')
                ->whereDate('created_at', '>=', $startDate)
                ->sum('total_amount');

            $currentOrders = Order::where('payment_status', 'paid')
                ->whereDate('created_at', '>=', $startDate)
                ->count();

            // Get previous period for comparison
            $previousStartDate = match ($period) {
                'month' => Carbon::now()->subMonth()->startOfMonth(),
                'quarter' => Carbon::now()->subQuarter()->startOfQuarter(),
                'year' => Carbon::now()->subYear()->startOfYear(),
                default => Carbon::now()->subMonth()->startOfMonth(),
            };

            $previousEndDate = match ($period) {
                'month' => Carbon::now()->subMonth()->endOfMonth(),
                'quarter' => Carbon::now()->subQuarter()->endOfQuarter(),
                'year' => Carbon::now()->subYear()->endOfYear(),
                default => Carbon::now()->subMonth()->endOfMonth(),
            };

            $previousRevenue = Order::where('payment_status', 'paid')
                ->whereBetween('created_at', [$previousStartDate, $previousEndDate])
                ->sum('total_amount');

            $growthRate = $previousRevenue > 0 ? (($currentRevenue - $previousRevenue) / $previousRevenue) * 100 : 0;

            $avgOrderValue = $currentOrders > 0 ? $currentRevenue / $currentOrders : 0;

            return [
                'total_revenue' => $currentRevenue,
                'total_orders' => $currentOrders,
                'avg_order_value' => round($avgOrderValue, 2),
                'growth_rate' => round($growthRate, 2),
                'previous_revenue' => $previousRevenue,
            ];
        });
    }

    /**
     * Get sales trend data for charts
     */
    public function getSalesTrend(int $months = 12): array
    {
        $cacheKey = 'sales_trend_' . $months . 'months';

        return Cache::remember($cacheKey, config('reports.cache_ttl'), function () use ($months) {
            $data = [];
            $startDate = Carbon::now()->subMonths($months);

            for ($i = 0; $i < $months; $i++) {
                $monthStart = Carbon::now()->subMonths($months - $i - 1)->startOfMonth();
                $monthEnd = Carbon::now()->subMonths($months - $i - 1)->endOfMonth();

                $revenue = Order::where('payment_status', 'paid')
                    ->whereBetween('created_at', [$monthStart, $monthEnd])
                    ->sum('total_amount');

                $data[] = [
                    'month' => $monthStart->format('M Y'),
                    'revenue' => $revenue,
                ];
            }

            return $data;
        });
    }

    /**
     * Get top selling products
     */
    public function getTopProducts(int $limit = 10, array $filters = []): array
    {
        $cacheKey = 'top_products_' . $limit . '_' . md5(json_encode($filters));

        return Cache::remember($cacheKey, config('reports.cache_ttl'), function () use ($limit, $filters) {
            $query = DB::table('order_items')
                ->join('orders', 'order_items.order_id', '=', 'orders.id')
                ->join('products', 'order_items.product_id', '=', 'products.id')
                ->where('orders.payment_status', 'paid')
                ->select(
                    'products.id',
                    'products.product_name',
                    DB::raw('SUM(order_items.quantity) as total_quantity'),
                    DB::raw('SUM(order_items.total) as total_revenue')
                )
                ->groupBy('products.id', 'products.product_name')
                ->orderByDesc('total_revenue')
                ->limit($limit);

            if (isset($filters['from_date'])) {
                $query->whereDate('orders.created_at', '>=', $filters['from_date']);
            }
            if (isset($filters['to_date'])) {
                $query->whereDate('orders.created_at', '<=', $filters['to_date']);
            }

            return $query->get()->toArray();
        });
    }

    /**
     * Get sales by category
     */
    public function getSalesByCategory(array $filters = []): array
    {
        $cacheKey = 'sales_by_category_' . md5(json_encode($filters));

        return Cache::remember($cacheKey, config('reports.cache_ttl'), function () use ($filters) {
            $query = DB::table('order_items')
                ->join('orders', 'order_items.order_id', '=', 'orders.id')
                ->join('products', 'order_items.product_id', '=', 'products.id')
                ->join('categories', 'products.category_id', '=', 'categories.id')
                ->where('orders.payment_status', 'paid')
                ->select(
                    'categories.category_name',
                    DB::raw('SUM(order_items.total) as total_revenue')
                )
                ->groupBy('categories.id', 'categories.category_name')
                ->orderByDesc('total_revenue');

            if (isset($filters['from_date'])) {
                $query->whereDate('orders.created_at', '>=', $filters['from_date']);
            }
            if (isset($filters['to_date'])) {
                $query->whereDate('orders.created_at', '<=', $filters['to_date']);
            }

            return $query->get()->toArray();
        });
    }

    /**
     * Get financial statistics
     */
    public function getFinancialStats(string $fromDate, string $toDate): array
    {
        $cacheKey = 'financial_stats_' . $fromDate . '_' . $toDate;

        return Cache::remember($cacheKey, config('reports.cache_ttl'), function () use ($fromDate, $toDate) {
            // Calculate total revenue from paid orders
            $totalRevenue = Order::where('payment_status', 'paid')
                ->whereBetween('created_at', [$fromDate, $toDate])
                ->sum('total_amount');

            // Calculate total commissions from supplier payment records
            $totalCommission = DB::table('supplier_payment_records')
                ->join('orders', 'supplier_payment_records.order_id', '=', 'orders.id')
                ->where('orders.payment_status', 'paid')
                ->whereBetween('orders.created_at', [$fromDate, $toDate])
                ->sum('supplier_payment_records.commission_amount');

            // Calculate net profit (revenue - payables to suppliers)
            $totalPayables = DB::table('supplier_payment_records')
                ->join('orders', 'supplier_payment_records.order_id', '=', 'orders.id')
                ->where('orders.payment_status', 'paid')
                ->whereBetween('orders.created_at', [$fromDate, $toDate])
                ->sum('supplier_payment_records.net_payable');

            $netProfit = $totalRevenue - $totalPayables;

            // Calculate outstanding receivables (pending payments from buyers)
            $outstandingReceivables = Order::whereIn('payment_status', ['pending', 'partial'])
                ->sum('total_amount');

            // Calculate outstanding payables (unpaid supplier payments)
            $outstandingPayables = DB::table('supplier_payment_records')
                ->whereIn('payment_status', ['pending', 'processing'])
                ->sum('net_payable');

            return [
                'total_revenue' => $totalRevenue,
                'total_commission' => $totalCommission,
                'net_profit' => $netProfit,
                'outstanding_receivables' => $outstandingReceivables,
                'outstanding_payables' => $outstandingPayables,
            ];
        });
    }

    /**
     * Get payment status breakdown
     */
    public function getPaymentStatusBreakdown(string $fromDate, string $toDate): array
    {
        $cacheKey = 'payment_breakdown_' . $fromDate . '_' . $toDate;

        return Cache::remember($cacheKey, config('reports.cache_ttl'), function () use ($fromDate, $toDate) {
            $breakdown = Order::whereBetween('created_at', [$fromDate, $toDate])
                ->select('payment_status', DB::raw('COUNT(*) as count'), DB::raw('SUM(total_amount) as amount'))
                ->groupBy('payment_status')
                ->get()
                ->map(function ($item) {
                    return [
                        'status' => ucfirst($item->payment_status),
                        'count' => $item->count,
                        'amount' => $item->amount,
                    ];
                })
                ->toArray();

            return $breakdown;
        });
    }

    /**
     * Get outstanding receivables
     */
    public function getOutstandingReceivables(): float
    {
        $cacheKey = 'outstanding_receivables';

        return Cache::remember($cacheKey, config('reports.cache_ttl'), function () {
            return Order::whereIn('payment_status', ['pending', 'partial'])
                ->sum('total_amount');
        });
    }

    /**
     * Get outstanding payables
     */
    public function getOutstandingPayables(): float
    {
        $cacheKey = 'outstanding_payables';

        return Cache::remember($cacheKey, config('reports.cache_ttl'), function () {
            return DB::table('supplier_payment_records')
                ->whereIn('payment_status', ['pending', 'processing'])
                ->sum('net_payable');
        });
    }

    /**
     * Get monthly financial comparison for a year
     */
    public function getMonthlyFinancialComparison(int $year): array
    {
        $cacheKey = 'monthly_financial_' . $year;

        return Cache::remember($cacheKey, config('reports.cache_ttl'), function () use ($year) {
            $data = [];

            for ($month = 1; $month <= 12; $month++) {
                $startDate = Carbon::create($year, $month, 1)->startOfMonth();
                $endDate = Carbon::create($year, $month, 1)->endOfMonth();

                // Revenue for the month
                $revenue = Order::where('payment_status', 'paid')
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->sum('total_amount');

                // Commission for the month
                $commission = DB::table('supplier_payment_records')
                    ->join('orders', 'supplier_payment_records.order_id', '=', 'orders.id')
                    ->where('orders.payment_status', 'paid')
                    ->whereBetween('orders.created_at', [$startDate, $endDate])
                    ->sum('supplier_payment_records.commission_amount');

                // Net payables for the month
                $payables = DB::table('supplier_payment_records')
                    ->join('orders', 'supplier_payment_records.order_id', '=', 'orders.id')
                    ->where('orders.payment_status', 'paid')
                    ->whereBetween('orders.created_at', [$startDate, $endDate])
                    ->sum('supplier_payment_records.net_payable');

                $profit = $revenue - $payables;

                // Order count
                $orders = Order::where('payment_status', 'paid')
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->count();

                $data[] = [
                    'month' => $startDate->format('M Y'),
                    'revenue' => $revenue,
                    'commission' => $commission,
                    'profit' => $profit,
                    'orders' => $orders,
                ];
            }

            return $data;
        });
    }

    /**
     * Get statistics for a specific period
     */
    public function getStatsForPeriod($startDate, $endDate): array
    {
        // Total revenue
        $totalRevenue = Order::where('payment_status', 'paid')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('total_amount');

        // Total orders
        $totalOrders = Order::where('payment_status', 'paid')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        // Active customers (buyers who made at least one purchase)
        $activeCustomers = Order::where('payment_status', 'paid')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->distinct('buyer_id')
            ->count('buyer_id');

        // Products sold (total quantity)
        $productsSold = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.payment_status', 'paid')
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->sum('order_items.quantity');

        return [
            'total_revenue' => $totalRevenue,
            'total_orders' => $totalOrders,
            'active_customers' => $activeCustomers,
            'products_sold' => $productsSold,
        ];
    }

    /**
     * Get accounting transactions for export
     */
    public function getAccountingTransactions(string $fromDate, string $toDate, ?string $transactionType = null)
    {
        $query = Order::with(['buyer', 'traderOrders.trader'])
            ->where('payment_status', 'paid')
            ->whereBetween('created_at', [$fromDate, $toDate]);

        $transactions = collect();

        foreach ($query->get() as $order) {
            foreach ($order->traderOrders as $traderOrder) {
                $transaction = (object) [
                    'transaction_date' => $order->created_at,
                    'transaction_id' => 'TXN-' . $order->id . '-' . $traderOrder->id,
                    'order_number' => $order->order_number,
                    'buyer_name' => $order->buyer->trader_name ?? $order->buyer->business_name ?? 'N/A',
                    'buyer_email' => $order->buyer->email ?? 'N/A',
                    'seller_name' => $traderOrder->trader->trader_name ?? $traderOrder->trader->business_name ?? 'N/A',
                    'seller_email' => $traderOrder->trader->email ?? 'N/A',
                    'description' => 'Order payment for ' . $order->order_number,
                    'amount' => $traderOrder->total_amount,
                    'commission' => $traderOrder->commission_amount ?? 0,
                    'tax' => $traderOrder->tax_amount ?? 0,
                    'net_amount' => $traderOrder->total_amount - ($traderOrder->commission_amount ?? 0),
                    'payment_status' => $order->payment_status,
                    'transaction_type' => 'payment_received',
                    'reference_number' => $order->payment_reference ?? 'N/A',
                ];

                // Filter by transaction type if specified
                if (!$transactionType || $transaction->transaction_type === $transactionType) {
                    $transactions->push($transaction);
                }
            }
        }

        return $transactions;
    }

    /**
     * Clear report cache
     */
    public function clearCache(): void
    {
        Cache::flush();
    }
}
