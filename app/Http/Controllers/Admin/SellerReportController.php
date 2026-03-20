<?php

namespace App\Http\Controllers\Admin;

use App\Models\Trader;
use App\Models\TraderOrder;
use App\Models\OrderItem;
use App\Services\ExportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SellerReportController extends ReportController
{
    protected $exportService;

    public function __construct(ExportService $exportService)
    {
        $this->exportService = $exportService;
    }

    /**
     * Display seller performance report
     */
    public function index(Request $request)
    {
        $this->validateDateRange($request);

        // Build query for sellers with performance metrics
        $query = Trader::sellers()
            ->approved()
            ->select('traders.*')
            ->with(['country', 'state', 'city']);

        // Apply search filter
        $this->applySearchFilter($query, $request, [
            'trader_name',
            'organization_name',
            'email',
            'trader_id'
        ]);

        // Get sellers with pagination
        $sellers = $query->paginate(20)->withQueryString();

        // Calculate performance metrics for each seller
        $sellers->getCollection()->transform(function ($seller) use ($request) {
            return $this->calculateSellerMetrics($seller, $request);
        });

        // Sort by performance score if requested
        if ($request->filled('sort_by') && $request->sort_by === 'performance_score') {
            $sortedCollection = $sellers->getCollection()->sortByDesc('performance_score')->values();
            $sellers->setCollection($sortedCollection);
        }

        // Calculate summary statistics
        $stats = $this->calculateSummaryStats($request);

        return view('admin.reports.sellers', compact('sellers', 'stats'));
    }

    /**
     * Show individual seller details
     */
    public function show(Request $request, $id)
    {
        $seller = Trader::sellers()->approved()->findOrFail($id);
        
        $metrics = $this->calculateSellerMetrics($seller, $request);
        
        // Get recent orders
        $recentOrders = TraderOrder::where('trader_id', $id)
            ->with('parentOrder')
            ->when($request->filled('from_date'), function ($q) use ($request) {
                $q->whereDate('created_at', '>=', $request->from_date);
            })
            ->when($request->filled('to_date'), function ($q) use ($request) {
                $q->whereDate('created_at', '<=', $request->to_date);
            })
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        return view('admin.reports.seller-details', compact('seller', 'metrics', 'recentOrders'));
    }

    /**
     * Export seller performance data
     */
    public function export(Request $request, $format)
    {
        $this->validateDateRange($request);

        // Get all sellers with metrics
        $sellers = Trader::sellers()
            ->approved()
            ->get()
            ->map(function ($seller) use ($request) {
                return $this->calculateSellerMetrics($seller, $request);
            })
            ->sortByDesc('performance_score')
            ->values();

        // Prepare export data
        $exportData = $sellers->map(function ($seller, $index) {
            return [
                'Rank' => $index + 1,
                'Seller ID' => $seller->trader_id,
                'Seller Name' => $seller->business_name,
                'Email' => $seller->email,
                'Mobile' => $seller->mobile_no,
                'Location' => $this->getSellerLocation($seller),
                'Total Sales (Units)' => number_format($seller->total_sales_volume),
                'Total Revenue' => '₹' . number_format($seller->total_revenue, 2),
                'Total Orders' => $seller->total_orders,
                'Fulfillment Rate' => number_format($seller->fulfillment_rate, 2) . '%',
                'Avg Delivery Time (Days)' => number_format($seller->avg_delivery_time, 1),
                'Cancelled Orders' => $seller->cancelled_orders,
                'Cancellation Rate' => number_format($seller->cancellation_rate, 2) . '%',
                'Performance Score' => number_format($seller->performance_score, 2),
            ];
        });

        $headers = [
            'Rank',
            'Seller ID',
            'Seller Name',
            'Email',
            'Mobile',
            'Location',
            'Total Sales (Units)',
            'Total Revenue',
            'Total Orders',
            'Fulfillment Rate',
            'Avg Delivery Time (Days)',
            'Cancelled Orders',
            'Cancellation Rate',
            'Performance Score',
        ];

        $filename = 'seller-performance-report-' . now()->format('Y-m-d');
        $metadata = [
            'Report' => 'Seller Performance Report',
            'Generated' => now()->format('d M Y H:i:s'),
            'Date Range' => $this->getDateRangeLabel($request),
            'Total Sellers' => $sellers->count(),
        ];

        $path = $this->exportService->export($exportData, $format, $filename, $headers, $metadata);
        
        return response()->download(storage_path('app/' . $path))->deleteFileAfterSend(true);
    }

    /**
     * Calculate performance metrics for a seller
     */
    protected function calculateSellerMetrics(Trader $seller, Request $request)
    {
        // Base query for trader orders
        $ordersQuery = TraderOrder::where('trader_id', $seller->id);

        // Apply date filters
        if ($request->filled('from_date')) {
            $ordersQuery->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $ordersQuery->whereDate('created_at', '<=', $request->to_date);
        }

        // Total orders
        $totalOrders = (clone $ordersQuery)->count();

        // Total sales volume (units sold)
        $totalSalesVolume = OrderItem::whereIn('trader_order_id', (clone $ordersQuery)->pluck('id'))
            ->sum('quantity');

        // Total revenue
        $totalRevenue = (clone $ordersQuery)->sum('total_amount');

        // Fulfilled orders (delivered)
        $fulfilledOrders = (clone $ordersQuery)
            ->where('fulfillment_status', 'delivered')
            ->count();

        // Fulfillment rate
        $fulfillmentRate = $totalOrders > 0 ? ($fulfilledOrders / $totalOrders) * 100 : 0;

        // Average delivery time (days from shipped to delivered)
        $avgDeliveryTime = (clone $ordersQuery)
            ->whereNotNull('shipped_at')
            ->whereNotNull('delivered_at')
            ->selectRaw('AVG(DATEDIFF(delivered_at, shipped_at)) as avg_days')
            ->value('avg_days') ?? 0;

        // Cancelled orders
        $cancelledOrders = (clone $ordersQuery)
            ->where('fulfillment_status', 'cancelled')
            ->count();

        // Cancellation rate
        $cancellationRate = $totalOrders > 0 ? ($cancelledOrders / $totalOrders) * 100 : 0;

        // Calculate performance score (composite metric)
        $performanceScore = $this->calculatePerformanceScore(
            $fulfillmentRate,
            $avgDeliveryTime,
            $totalSalesVolume,
            $cancellationRate
        );

        // Add metrics to seller object
        $seller->total_orders = $totalOrders;
        $seller->total_sales_volume = $totalSalesVolume;
        $seller->total_revenue = $totalRevenue;
        $seller->fulfilled_orders = $fulfilledOrders;
        $seller->fulfillment_rate = $fulfillmentRate;
        $seller->avg_delivery_time = $avgDeliveryTime;
        $seller->cancelled_orders = $cancelledOrders;
        $seller->cancellation_rate = $cancellationRate;
        $seller->performance_score = $performanceScore;

        return $seller;
    }

    /**
     * Calculate performance score based on multiple metrics
     * Score calculation:
     * - Fulfillment rate (40%)
     * - Delivery time (30%) - lower is better
     * - Sales volume (20%)
     * - Cancellation rate (10%) - lower is better
     */
    protected function calculatePerformanceScore($fulfillmentRate, $avgDeliveryTime, $salesVolume, $cancellationRate)
    {
        // Fulfillment rate component (40 points max)
        $fulfillmentScore = ($fulfillmentRate / 100) * 40;

        // Delivery time component (30 points max)
        // Assuming 7 days is ideal, score decreases as delivery time increases
        $deliveryScore = 0;
        if ($avgDeliveryTime > 0) {
            $deliveryScore = max(0, 30 - (($avgDeliveryTime - 7) * 2));
            $deliveryScore = min(30, $deliveryScore); // Cap at 30
        } else {
            $deliveryScore = 30; // No deliveries yet, give benefit of doubt
        }

        // Sales volume component (20 points max)
        // Normalize sales volume (assuming 1000 units is excellent)
        $volumeScore = min(20, ($salesVolume / 1000) * 20);

        // Cancellation rate component (10 points max)
        // Lower cancellation rate is better
        $cancellationScore = max(0, 10 - ($cancellationRate / 10));

        // Total score out of 100
        $totalScore = $fulfillmentScore + $deliveryScore + $volumeScore + $cancellationScore;

        return round($totalScore, 2);
    }

    /**
     * Get seller location string
     */
    protected function getSellerLocation($seller)
    {
        $location = [];
        
        if ($seller->city_id && $seller->city && is_object($seller->city)) {
            $location[] = $seller->city->city_name;
        } elseif ($seller->city && is_string($seller->city)) {
            $location[] = $seller->city;
        }
        
        if ($seller->state_id && $seller->state && is_object($seller->state)) {
            $location[] = $seller->state->state_name;
        }
        
        return !empty($location) ? implode(', ', $location) : 'N/A';
    }

    /**
     * Calculate summary statistics
     */
    protected function calculateSummaryStats(Request $request)
    {
        $query = TraderOrder::query();

        // Apply date filters
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $totalSellers = Trader::sellers()->approved()->count();
        $totalOrders = (clone $query)->count();
        $totalRevenue = (clone $query)->sum('total_amount');
        $avgFulfillmentRate = (clone $query)->where('fulfillment_status', 'delivered')->count() / max(1, $totalOrders) * 100;
        $avgDeliveryTime = (clone $query)
            ->whereNotNull('shipped_at')
            ->whereNotNull('delivered_at')
            ->selectRaw('AVG(DATEDIFF(delivered_at, shipped_at)) as avg_days')
            ->value('avg_days') ?? 0;

        return [
            'total_sellers' => $totalSellers,
            'total_orders' => $totalOrders,
            'total_revenue' => $totalRevenue,
            'avg_fulfillment_rate' => round($avgFulfillmentRate, 2),
            'avg_delivery_time' => round($avgDeliveryTime, 1),
        ];
    }
}
