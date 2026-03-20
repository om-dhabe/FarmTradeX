<?php

namespace App\Http\Controllers\Admin;

use App\Services\ReportService;
use App\Services\ExportService;
use App\Services\ChartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SalesAnalyticsController extends ReportController
{
    protected ReportService $reportService;
    protected ExportService $exportService;
    protected ChartService $chartService;

    public function __construct(
        ReportService $reportService,
        ExportService $exportService,
        ChartService $chartService
    ) {
        $this->reportService = $reportService;
        $this->exportService = $exportService;
        $this->chartService = $chartService;
    }

    /**
     * Display sales analytics dashboard
     */
    public function index(Request $request)
    {
        $period = $request->get('period', 'month');

        // Get sales statistics (cached for 10 minutes)
        $stats = Cache::remember('sales_stats_' . $period, config('reports.cache_ttl'), function () use ($period) {
            return $this->reportService->getSalesStats($period);
        });

        // Get sales trend data (12 months) - cached for 15 minutes
        $trendData = Cache::remember('sales_trend_12months', 900, function () {
            return $this->reportService->getSalesTrend(12);
        });

        // Get top products - cached for 15 minutes
        $topProducts = Cache::remember('top_products_10', 900, function () {
            return $this->reportService->getTopProducts(10);
        });

        // Get sales by category - cached for 15 minutes
        $categoryData = Cache::remember('sales_by_category', 900, function () {
            return $this->reportService->getSalesByCategory();
        });

        return view('admin.reports.sales-analytics', compact(
            'stats',
            'trendData',
            'topProducts',
            'categoryData',
            'period'
        ));
    }

    /**
     * Get sales trend data for AJAX
     */
    public function getTrendData(Request $request)
    {
        $months = $request->get('months', 12);
        
        // Cache chart data for 15 minutes
        $data = Cache::remember('sales_trend_' . $months . 'months', 900, function () use ($months) {
            return $this->reportService->getSalesTrend($months);
        });
        
        $chartData = $this->chartService->prepareLineChartData($data, 'month', 'revenue');
        
        return response()->json($chartData);
    }

    /**
     * Get top products data for AJAX
     */
    public function getTopProducts(Request $request)
    {
        $limit = $request->get('limit', 10);
        
        // Cache chart data for 15 minutes
        $data = Cache::remember('top_products_' . $limit, 900, function () use ($limit) {
            return $this->reportService->getTopProducts($limit);
        });
        
        $chartData = $this->chartService->prepareBarChartData(
            $data,
            'product_name',
            'total_revenue',
            ['label' => 'Revenue']
        );
        
        return response()->json($chartData);
    }

    /**
     * Get category distribution data for AJAX
     */
    public function getCategoryDistribution(Request $request)
    {
        // Cache chart data for 15 minutes
        $data = Cache::remember('sales_by_category', 900, function () {
            return $this->reportService->getSalesByCategory();
        });
        
        $chartData = $this->chartService->preparePieChartData(
            $data,
            'category_name',
            'total_revenue'
        );
        
        return response()->json($chartData);
    }

    /**
     * Export sales analytics
     */
    public function export(Request $request, string $format)
    {
        $period = $request->get('period', 'month');
        
        // Get sales trend data
        $trendData = collect($this->reportService->getSalesTrend(12));
        
        // Prepare data for export
        $exportData = $trendData->map(function ($item) {
            return [
                'Month' => $item['month'],
                'Revenue' => '₹' . number_format($item['revenue'], 2),
            ];
        });

        // Prepare metadata
        $stats = $this->reportService->getSalesStats($period);
        $metadata = [
            'Report' => 'Sales Analytics',
            'Period' => ucfirst($period),
            'Generated On' => date('d-m-Y H:i:s'),
            'Total Revenue' => '₹' . number_format($stats['total_revenue'], 2),
            'Total Orders' => number_format($stats['total_orders']),
            'Growth Rate' => $stats['growth_rate'] . '%',
        ];

        // Generate filename
        $filename = $this->exportService->generateFilename('sales_analytics');

        // Export
        $path = $this->exportService->export(
            $exportData,
            $format,
            $filename,
            array_keys($exportData->first() ?? []),
            $metadata
        );

        // Download file
        return response()->download(storage_path('app/' . $path))->deleteFileAfterSend(true);
    }
}
