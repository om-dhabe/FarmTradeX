<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\ReportService;
use Illuminate\Support\Facades\Cache;

class WarmReportCacheCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reports:warm-cache';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Warm up cache for frequently accessed reports';

    protected ReportService $reportService;

    public function __construct(ReportService $reportService)
    {
        parent::__construct();
        $this->reportService = $reportService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Warming up report cache...');

        // Dashboard KPI stats
        $this->info('Caching dashboard KPI stats...');
        $this->cacheDashboardStats();

        // Sales analytics
        $this->info('Caching sales analytics...');
        $this->cacheSalesAnalytics();

        // Shipment stats
        $this->info('Caching shipment stats...');
        $this->cacheShipmentStats();

        // Customer analytics
        $this->info('Caching customer analytics...');
        $this->cacheCustomerAnalytics();

        // Buyer activity metrics
        $this->info('Caching buyer activity metrics...');
        $this->cacheBuyerMetrics();

        // Financial stats
        $this->info('Caching financial stats...');
        $this->cacheFinancialStats();

        $this->info('Report cache warming completed successfully!');

        return 0;
    }

    /**
     * Cache dashboard statistics
     */
    protected function cacheDashboardStats()
    {
        $currentMonthStart = now()->startOfMonth();
        $currentMonthEnd = now()->endOfMonth();
        
        Cache::remember('dashboard_kpi_stats', config('reports.cache_ttl'), function () use ($currentMonthStart, $currentMonthEnd) {
            return $this->reportService->getStatsForPeriod($currentMonthStart, $currentMonthEnd);
        });

        Cache::remember('dashboard_sales_trend', config('reports.cache_ttl'), function () {
            return $this->reportService->getSalesTrend(12);
        });

        Cache::remember('dashboard_category_data', config('reports.cache_ttl'), function () {
            return $this->reportService->getSalesByCategory();
        });

        Cache::remember('dashboard_top_products', config('reports.cache_ttl'), function () {
            return $this->reportService->getTopProducts(10);
        });
    }

    /**
     * Cache sales analytics
     */
    protected function cacheSalesAnalytics()
    {
        // Cache for different periods
        foreach (['month', 'quarter', 'year'] as $period) {
            Cache::remember('sales_stats_' . $period, config('reports.cache_ttl'), function () use ($period) {
                return $this->reportService->getSalesStats($period);
            });
        }

        // Cache sales trend
        Cache::remember('sales_trend_12months', config('reports.cache_ttl'), function () {
            return $this->reportService->getSalesTrend(12);
        });

        // Cache top products
        Cache::remember('top_products_10', config('reports.cache_ttl'), function () {
            return $this->reportService->getTopProducts(10);
        });

        // Cache sales by category
        Cache::remember('sales_by_category', config('reports.cache_ttl'), function () {
            return $this->reportService->getSalesByCategory();
        });
    }

    /**
     * Cache shipment statistics
     */
    protected function cacheShipmentStats()
    {
        // Cache overall shipment stats
        Cache::remember('shipment_stats_' . md5(json_encode([])), config('reports.cache_ttl'), function () {
            return $this->reportService->getShipmentStats([]);
        });

        // Cache for last 30 days
        $filters = [
            'from_date' => now()->subDays(30)->format('Y-m-d'),
            'to_date' => now()->format('Y-m-d'),
        ];
        Cache::remember('shipment_stats_' . md5(json_encode($filters)), config('reports.cache_ttl'), function () use ($filters) {
            return $this->reportService->getShipmentStats($filters);
        });
    }

    /**
     * Cache customer analytics
     */
    protected function cacheCustomerAnalytics()
    {
        // Cache overall repeat customer stats
        Cache::remember('repeat_customer_stats_' . md5(json_encode([])), config('reports.cache_ttl'), function () {
            return $this->reportService->getRepeatCustomerStats([]);
        });

        // Cache for last 30 days
        $filters = [
            'from_date' => now()->subDays(30)->format('Y-m-d'),
            'to_date' => now()->format('Y-m-d'),
        ];
        Cache::remember('repeat_customer_stats_' . md5(json_encode($filters)), config('reports.cache_ttl'), function () use ($filters) {
            return $this->reportService->getRepeatCustomerStats($filters);
        });
    }

    /**
     * Cache buyer activity metrics
     */
    protected function cacheBuyerMetrics()
    {
        // Cache overall buyer metrics
        $cacheKey = 'buyer_activity_metrics_' . md5('');
        Cache::remember($cacheKey, config('reports.cache_ttl'), function () {
            $fromDate = null;
            $toDate = null;
            
            // Simplified version of getBuyerActivityMetrics
            $totalActiveBuyers = \App\Models\Trader::buyers()
                ->whereHas('orders', function ($q) {
                    $q->where('payment_status', 'paid');
                })
                ->count();

            $totalOrders = \App\Models\Order::where('payment_status', 'paid')->count();
            $totalRevenue = \App\Models\Order::where('payment_status', 'paid')->sum('total_amount');
            $avgOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;

            return [
                'total_active_buyers' => $totalActiveBuyers,
                'total_orders' => $totalOrders,
                'total_revenue' => $totalRevenue,
                'avg_order_value' => round($avgOrderValue, 2),
            ];
        });

        // Cache registration trend
        $cacheKey = 'buyer_registration_trend_' . md5('');
        Cache::remember($cacheKey, config('reports.cache_ttl'), function () {
            $data = [];
            $startDate = now()->subMonths(12);

            for ($i = 0; $i < 12; $i++) {
                $monthStart = now()->subMonths(12 - $i - 1)->startOfMonth();
                $monthEnd = now()->subMonths(12 - $i - 1)->endOfMonth();

                $count = \App\Models\Trader::buyers()
                    ->whereBetween('created_at', [$monthStart, $monthEnd])
                    ->count();

                $data[] = [
                    'month' => $monthStart->format('M Y'),
                    'count' => $count,
                ];
            }

            return $data;
        });
    }

    /**
     * Cache financial statistics
     */
    protected function cacheFinancialStats()
    {
        // Cache current month financial stats
        $fromDate = now()->startOfMonth()->format('Y-m-d');
        $toDate = now()->endOfMonth()->format('Y-m-d');
        
        Cache::remember('financial_stats_' . $fromDate . '_' . $toDate, config('reports.cache_ttl'), function () use ($fromDate, $toDate) {
            return $this->reportService->getFinancialStats($fromDate, $toDate);
        });

        // Cache payment breakdown
        Cache::remember('payment_breakdown_' . $fromDate . '_' . $toDate, config('reports.cache_ttl'), function () use ($fromDate, $toDate) {
            return $this->reportService->getPaymentStatusBreakdown($fromDate, $toDate);
        });

        // Cache outstanding receivables and payables
        Cache::remember('outstanding_receivables', config('reports.cache_ttl'), function () {
            return $this->reportService->getOutstandingReceivables();
        });

        Cache::remember('outstanding_payables', config('reports.cache_ttl'), function () {
            return $this->reportService->getOutstandingPayables();
        });

        // Cache monthly financial comparison
        Cache::remember('monthly_financial_' . now()->year, config('reports.cache_ttl'), function () {
            return $this->reportService->getMonthlyFinancialComparison(now()->year);
        });
    }
}
