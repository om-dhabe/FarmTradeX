<?php

namespace App\Http\Controllers\Admin;

use App\Services\ReportService;
use App\Services\ChartService;
use App\Services\ReportAuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ReportsDashboardController extends ReportController
{
    protected ReportService $reportService;
    protected ChartService $chartService;
    protected ReportAuditService $auditService;

    public function __construct(
        ReportService $reportService,
        ChartService $chartService,
        ReportAuditService $auditService
    ) {
        $this->reportService = $reportService;
        $this->chartService = $chartService;
        $this->auditService = $auditService;
    }

    /**
     * Display the main reports dashboard
     */
    public function index(Request $request)
    {
        // Cache dashboard data for 10 minutes
        $kpiStats = Cache::remember('dashboard_kpi_stats', 600, function () {
            return $this->getKPIStats();
        });

        $salesTrendData = Cache::remember('dashboard_sales_trend', 600, function () {
            return $this->reportService->getSalesTrend(12);
        });

        $categoryData = Cache::remember('dashboard_category_data', 600, function () {
            return $this->reportService->getSalesByCategory();
        });

        $topProductsData = Cache::remember('dashboard_top_products', 600, function () {
            return $this->reportService->getTopProducts(10);
        });

        // Log dashboard access
        $this->auditService->logView('reports_dashboard', $request);

        return view('admin.reports.index', compact(
            'kpiStats',
            'salesTrendData',
            'categoryData',
            'topProductsData'
        ));
    }

    /**
     * Get KPI statistics with percentage changes
     */
    protected function getKPIStats(): array
    {
        // Current month stats
        $currentMonthStart = now()->startOfMonth();
        $currentMonthEnd = now()->endOfMonth();
        
        $currentStats = $this->reportService->getStatsForPeriod($currentMonthStart, $currentMonthEnd);

        // Previous month stats
        $previousMonthStart = now()->subMonth()->startOfMonth();
        $previousMonthEnd = now()->subMonth()->endOfMonth();
        
        $previousStats = $this->reportService->getStatsForPeriod($previousMonthStart, $previousMonthEnd);

        // Calculate percentage changes
        $revenueChange = $this->calculatePercentageChange(
            $previousStats['total_revenue'],
            $currentStats['total_revenue']
        );

        $ordersChange = $this->calculatePercentageChange(
            $previousStats['total_orders'],
            $currentStats['total_orders']
        );

        $customersChange = $this->calculatePercentageChange(
            $previousStats['active_customers'],
            $currentStats['active_customers']
        );

        $productsChange = $this->calculatePercentageChange(
            $previousStats['products_sold'],
            $currentStats['products_sold']
        );

        return [
            'total_revenue' => $currentStats['total_revenue'],
            'revenue_change' => $revenueChange,
            'total_orders' => $currentStats['total_orders'],
            'orders_change' => $ordersChange,
            'active_customers' => $currentStats['active_customers'],
            'customers_change' => $customersChange,
            'products_sold' => $currentStats['products_sold'],
            'products_change' => $productsChange,
        ];
    }

    /**
     * Calculate percentage change between two values
     */
    protected function calculatePercentageChange(float $oldValue, float $newValue): float
    {
        if ($oldValue == 0) {
            return $newValue > 0 ? 100 : 0;
        }

        return round((($newValue - $oldValue) / $oldValue) * 100, 1);
    }
}
