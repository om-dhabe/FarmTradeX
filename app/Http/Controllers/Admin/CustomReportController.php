<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Trader;
use App\Models\Product;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\TraderOrder;
use App\Models\SavedReport;
use App\Services\ReportAuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CustomReportController extends ReportController
{
    protected ReportAuditService $auditService;

    public function __construct(ReportAuditService $auditService)
    {
        $this->auditService = $auditService;
    }
    /**
     * Display the custom report builder interface
     */
    public function index()
    {
        // Get available options for dropdowns
        $categories = Category::orderBy('category_name')->get();
        $traders = Trader::where('is_approved', true)
            ->orderBy('trader_name')
            ->get();
        
        // Get saved reports for current user
        $savedReports = $this->getSavedReports();
        
        return view('admin.reports.custom-builder', compact(
            'categories',
            'traders',
            'savedReports'
        ));
    }

    /**
     * Generate custom report based on configuration
     */
    public function generate(Request $request)
    {
        $this->validateConfiguration($request);
        
        // Build query based on configuration
        $query = $this->buildQuery($request);
        
        // Apply filters
        $query = $this->applyCustomFilters($query, $request);
        
        // Apply grouping
        $results = $this->applyGrouping($query, $request);
        
        // Calculate metrics
        $metrics = $this->calculateMetrics($results, $request);
        
        // Format results for display
        $formattedResults = $this->formatResults($results, $request);
        
        // Log custom report generation
        $this->auditService->logGenerate('custom_report', $request, count($formattedResults));
        
        return response()->json([
            'success' => true,
            'data' => $formattedResults,
            'metrics' => $metrics,
            'summary' => $this->generateSummary($metrics, $request),
        ]);
    }

    /**
     * Export custom report
     */
    public function export(Request $request)
    {
        $this->validateConfiguration($request);
        
        // Build query
        $query = $this->buildQuery($request);
        $query = $this->applyCustomFilters($query, $request);
        
        // Apply grouping
        $results = $this->applyGrouping($query, $request);
        
        // Prepare headers based on selected metrics
        $headers = $this->getExportHeaders($request);
        
        // Prepare metadata
        $metadata = [
            'Metrics' => implode(', ', $request->input('metrics', [])),
            'Grouping' => $request->input('group_by', 'None'),
            'Filters' => $this->getCustomFilters($request),
        ];
        
        // Log export activity
        $format = $request->get('format', 'csv');
        $this->auditService->logExport('custom_report', $request, $format, count($results));
        
        return $this->handleExport(
            $results,
            $request,
            'custom_report',
            $headers,
            $metadata
        );
    }

    /**
     * Save custom report configuration
     */
    public function save(Request $request)
    {
        $request->validate([
            'report_name' => 'required|string|max:255',
            'metrics' => 'required|array',
            'group_by' => 'nullable|string',
            'is_public' => 'nullable|boolean',
        ]);
        
        $configuration = [
            'metrics' => $request->input('metrics', []),
            'filters' => [
                'from_date' => $request->input('from_date'),
                'to_date' => $request->input('to_date'),
                'category_id' => $request->input('category_id'),
                'subcategory_id' => $request->input('subcategory_id'),
                'trader_id' => $request->input('trader_id'),
                'trader_type' => $request->input('trader_type'),
                'status' => $request->input('status'),
                'min_amount' => $request->input('min_amount'),
                'max_amount' => $request->input('max_amount'),
            ],
            'group_by' => $request->input('group_by'),
        ];
        
        // Store in database using SavedReport model
        $savedReport = SavedReport::create([
            'user_id' => auth()->id(),
            'report_name' => $request->input('report_name'),
            'report_type' => 'custom',
            'configuration' => $configuration,
            'is_public' => $request->input('is_public', false),
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Report configuration saved successfully',
            'report_id' => $savedReport->id,
        ]);
    }

    /**
     * Load saved report configuration
     */
    public function load($reportId)
    {
        $savedReport = SavedReport::forUser(auth()->id())->find($reportId);
        
        if (!$savedReport) {
            return response()->json([
                'success' => false,
                'message' => 'Report not found',
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'report' => [
                'id' => $savedReport->id,
                'name' => $savedReport->report_name,
                'configuration' => $savedReport->configuration,
                'created_at' => $savedReport->created_at->toDateTimeString(),
            ],
        ]);
    }

    /**
     * Delete saved report
     */
    public function delete($reportId)
    {
        $savedReport = SavedReport::where('user_id', auth()->id())->find($reportId);
        
        if (!$savedReport) {
            return response()->json([
                'success' => false,
                'message' => 'Report not found',
            ], 404);
        }
        
        $savedReport->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Report deleted successfully',
        ]);
    }

    /**
     * Validate report configuration
     */
    protected function validateConfiguration(Request $request)
    {
        $request->validate([
            'metrics' => 'required|array|min:1',
            'metrics.*' => 'in:revenue,orders,products_sold,buyers,sellers,commissions,avg_order_value,total_quantity',
            'group_by' => 'nullable|in:day,week,month,quarter,year,category,subcategory,trader,trader_type,status',
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date|after_or_equal:from_date',
            'category_id' => 'nullable|exists:categories,id',
            'subcategory_id' => 'nullable|exists:sub_categories,id',
            'trader_id' => 'nullable|exists:traders,id',
            'trader_type' => 'nullable|in:buyer,seller,both',
            'status' => 'nullable|string',
            'min_amount' => 'nullable|numeric|min:0',
            'max_amount' => 'nullable|numeric|min:0',
        ]);
    }

    /**
     * Build base query based on metrics
     */
    protected function buildQuery(Request $request)
    {
        $metrics = $request->input('metrics', []);
        
        // Determine primary table based on metrics
        if (in_array('revenue', $metrics) || in_array('orders', $metrics) || in_array('avg_order_value', $metrics)) {
            return Order::query()
                ->where('payment_status', 'paid')
                ->with(['buyer', 'items.product.category', 'items.product.subCategory']);
        }
        
        if (in_array('products_sold', $metrics) || in_array('total_quantity', $metrics)) {
            return OrderItem::query()
                ->whereHas('order', function ($q) {
                    $q->where('payment_status', 'paid');
                })
                ->with(['product.category', 'product.subCategory', 'order.buyer']);
        }
        
        // Default to orders
        return Order::query()
            ->where('payment_status', 'paid')
            ->with(['buyer', 'items.product.category', 'items.product.subCategory']);
    }

    /**
     * Apply custom filters to query
     */
    protected function applyCustomFilters($query, Request $request)
    {
        // Date range filter
        if ($request->filled('from_date') || $request->filled('to_date')) {
            $query = $this->applyDateFilter($query, $request, 'created_at');
        }
        
        // Category filter
        if ($request->filled('category_id')) {
            $query->whereHas('items.product', function ($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }
        
        // Subcategory filter
        if ($request->filled('subcategory_id')) {
            $query->whereHas('items.product', function ($q) use ($request) {
                $q->where('sub_category_id', $request->subcategory_id);
            });
        }
        
        // Trader filter
        if ($request->filled('trader_id')) {
            $query->where(function ($q) use ($request) {
                $q->where('buyer_id', $request->trader_id)
                  ->orWhereHas('items', function ($subQ) use ($request) {
                      $subQ->where('seller_id', $request->trader_id);
                  });
            });
        }
        
        // Status filter
        if ($request->filled('status')) {
            $query->where('order_status', $request->status);
        }
        
        // Amount range filter
        if ($request->filled('min_amount')) {
            $query->where('total_amount', '>=', $request->min_amount);
        }
        
        if ($request->filled('max_amount')) {
            $query->where('total_amount', '<=', $request->max_amount);
        }
        
        return $query;
    }

    /**
     * Apply grouping to results
     */
    protected function applyGrouping($query, Request $request)
    {
        $groupBy = $request->input('group_by');
        $metrics = $request->input('metrics', []);
        
        if (!$groupBy) {
            // No grouping - return aggregated totals
            return collect([
                $this->calculateAggregates($query, $metrics)
            ]);
        }
        
        // Apply grouping
        switch ($groupBy) {
            case 'day':
            case 'week':
            case 'month':
            case 'quarter':
            case 'year':
                return $this->groupByTime($query, $groupBy, $metrics);
                
            case 'category':
                return $this->groupByCategory($query, $metrics);
                
            case 'subcategory':
                return $this->groupBySubcategory($query, $metrics);
                
            case 'trader':
                return $this->groupByTrader($query, $metrics);
                
            case 'trader_type':
                return $this->groupByTraderType($query, $metrics);
                
            case 'status':
                return $this->groupByStatus($query, $metrics);
                
            default:
                return collect([
                    $this->calculateAggregates($query, $metrics)
                ]);
        }
    }

    /**
     * Group by time period
     */
    protected function groupByTime($query, $period, $metrics)
    {
        $dateFormat = match($period) {
            'day' => '%Y-%m-%d',
            'week' => '%Y-%u',
            'month' => '%Y-%m',
            'quarter' => '%Y-Q',
            'year' => '%Y',
        };
        
        $results = $query->get()->groupBy(function ($item) use ($period) {
            $date = Carbon::parse($item->created_at);
            return match($period) {
                'day' => $date->format('Y-m-d'),
                'week' => $date->format('Y') . '-W' . $date->format('W'),
                'month' => $date->format('Y-m'),
                'quarter' => $date->format('Y') . '-Q' . $date->quarter,
                'year' => $date->format('Y'),
            };
        });
        
        return $results->map(function ($items, $period) use ($metrics) {
            $data = ['period' => $period];
            
            foreach ($metrics as $metric) {
                $data[$metric] = $this->calculateMetricForGroup($items, $metric);
            }
            
            return $data;
        })->values();
    }

    /**
     * Group by category
     */
    protected function groupByCategory($query, $metrics)
    {
        $orders = $query->get();
        $grouped = collect();
        
        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                $categoryName = $item->product->category->category_name ?? 'Uncategorized';
                
                if (!$grouped->has($categoryName)) {
                    $grouped->put($categoryName, collect());
                }
                
                $grouped->get($categoryName)->push($item);
            }
        }
        
        return $grouped->map(function ($items, $category) use ($metrics) {
            $data = ['category' => $category];
            
            foreach ($metrics as $metric) {
                $data[$metric] = $this->calculateMetricForItems($items, $metric);
            }
            
            return $data;
        })->values();
    }

    /**
     * Group by subcategory
     */
    protected function groupBySubcategory($query, $metrics)
    {
        $orders = $query->get();
        $grouped = collect();
        
        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                $subcategoryName = $item->product->subCategory->sub_category_name ?? 'Uncategorized';
                
                if (!$grouped->has($subcategoryName)) {
                    $grouped->put($subcategoryName, collect());
                }
                
                $grouped->get($subcategoryName)->push($item);
            }
        }
        
        return $grouped->map(function ($items, $subcategory) use ($metrics) {
            $data = ['subcategory' => $subcategory];
            
            foreach ($metrics as $metric) {
                $data[$metric] = $this->calculateMetricForItems($items, $metric);
            }
            
            return $data;
        })->values();
    }

    /**
     * Group by trader
     */
    protected function groupByTrader($query, $metrics)
    {
        $orders = $query->get();
        $grouped = $orders->groupBy('buyer_id');
        
        return $grouped->map(function ($items, $traderId) use ($metrics) {
            $trader = Trader::find($traderId);
            $data = [
                'trader' => $trader ? $trader->business_name : 'Unknown',
                'trader_id' => $traderId,
            ];
            
            foreach ($metrics as $metric) {
                $data[$metric] = $this->calculateMetricForGroup($items, $metric);
            }
            
            return $data;
        })->values();
    }

    /**
     * Group by trader type
     */
    protected function groupByTraderType($query, $metrics)
    {
        // This is a simplified version - you may need to adjust based on your data model
        $orders = $query->get();
        
        return collect([
            [
                'trader_type' => 'Buyers',
                'count' => $orders->unique('buyer_id')->count(),
            ],
            [
                'trader_type' => 'Sellers',
                'count' => $orders->flatMap->items->unique('seller_id')->count(),
            ],
        ]);
    }

    /**
     * Group by status
     */
    protected function groupByStatus($query, $metrics)
    {
        $orders = $query->get();
        $grouped = $orders->groupBy('order_status');
        
        return $grouped->map(function ($items, $status) use ($metrics) {
            $data = ['status' => ucfirst($status)];
            
            foreach ($metrics as $metric) {
                $data[$metric] = $this->calculateMetricForGroup($items, $metric);
            }
            
            return $data;
        })->values();
    }

    /**
     * Calculate aggregates for entire dataset
     */
    protected function calculateAggregates($query, $metrics)
    {
        $data = ['label' => 'Total'];
        $orders = $query->get();
        
        foreach ($metrics as $metric) {
            $data[$metric] = $this->calculateMetricForGroup($orders, $metric);
        }
        
        return $data;
    }

    /**
     * Calculate metric for a group of orders
     */
    protected function calculateMetricForGroup($orders, $metric)
    {
        switch ($metric) {
            case 'revenue':
                return $orders->sum('total_amount');
                
            case 'orders':
                return $orders->count();
                
            case 'products_sold':
                return $orders->flatMap->items->sum('quantity');
                
            case 'buyers':
                return $orders->unique('buyer_id')->count();
                
            case 'sellers':
                return $orders->flatMap->items->unique('seller_id')->count();
                
            case 'commissions':
                return $orders->sum('commission_amount');
                
            case 'avg_order_value':
                $count = $orders->count();
                return $count > 0 ? $orders->sum('total_amount') / $count : 0;
                
            case 'total_quantity':
                return $orders->flatMap->items->sum('quantity');
                
            default:
                return 0;
        }
    }

    /**
     * Calculate metric for order items
     */
    protected function calculateMetricForItems($items, $metric)
    {
        switch ($metric) {
            case 'revenue':
                return $items->sum(function ($item) {
                    return $item->quantity * $item->unit_price;
                });
                
            case 'products_sold':
            case 'total_quantity':
                return $items->sum('quantity');
                
            case 'orders':
                return $items->unique('order_id')->count();
                
            default:
                return 0;
        }
    }

    /**
     * Calculate overall metrics
     */
    protected function calculateMetrics($results, $request)
    {
        $metrics = $request->input('metrics', []);
        $totals = [];
        
        foreach ($metrics as $metric) {
            $totals[$metric] = $results->sum($metric);
        }
        
        return $totals;
    }

    /**
     * Format results for display
     */
    protected function formatResults($results, $request)
    {
        $metrics = $request->input('metrics', []);
        
        return $results->map(function ($row) use ($metrics) {
            $formatted = [];
            
            foreach ($row as $key => $value) {
                if (in_array($key, ['revenue', 'commissions', 'avg_order_value'])) {
                    $formatted[$key] = $this->formatCurrency($value);
                    $formatted[$key . '_raw'] = $value;
                } elseif (is_numeric($value)) {
                    $formatted[$key] = number_format($value, 0);
                    $formatted[$key . '_raw'] = $value;
                } else {
                    $formatted[$key] = $value;
                }
            }
            
            return $formatted;
        });
    }

    /**
     * Generate summary text
     */
    protected function generateSummary($metrics, $request)
    {
        $parts = [];
        
        if (isset($metrics['revenue'])) {
            $parts[] = 'Total Revenue: ' . $this->formatCurrency($metrics['revenue']);
        }
        
        if (isset($metrics['orders'])) {
            $parts[] = 'Total Orders: ' . number_format($metrics['orders']);
        }
        
        if (isset($metrics['products_sold'])) {
            $parts[] = 'Products Sold: ' . number_format($metrics['products_sold']);
        }
        
        return implode(' | ', $parts);
    }

    /**
     * Get export headers based on selected metrics
     */
    protected function getExportHeaders(Request $request)
    {
        $headers = [];
        $groupBy = $request->input('group_by');
        
        // Add grouping column header
        if ($groupBy) {
            $headers[] = ucfirst(str_replace('_', ' ', $groupBy));
        } else {
            $headers[] = 'Summary';
        }
        
        // Add metric headers
        $metrics = $request->input('metrics', []);
        foreach ($metrics as $metric) {
            $headers[] = ucwords(str_replace('_', ' ', $metric));
        }
        
        return $headers;
    }

    /**
     * Get custom filters as string
     */
    protected function getCustomFilters(Request $request)
    {
        $filters = [];
        
        if ($request->filled('category_id')) {
            $category = Category::find($request->category_id);
            $filters[] = 'Category: ' . ($category ? $category->category_name : $request->category_id);
        }
        
        if ($request->filled('trader_id')) {
            $trader = Trader::find($request->trader_id);
            $filters[] = 'Trader: ' . ($trader ? $trader->business_name : $request->trader_id);
        }
        
        if ($request->filled('status')) {
            $filters[] = 'Status: ' . $request->status;
        }
        
        if ($request->filled('min_amount') || $request->filled('max_amount')) {
            $min = $request->filled('min_amount') ? $this->formatCurrency($request->min_amount) : 'Any';
            $max = $request->filled('max_amount') ? $this->formatCurrency($request->max_amount) : 'Any';
            $filters[] = "Amount: {$min} - {$max}";
        }
        
        return empty($filters) ? 'None' : implode(', ', $filters);
    }

    /**
     * Get saved reports from database
     */
    protected function getSavedReports()
    {
        return SavedReport::forUser(auth()->id())
            ->ofType('custom')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($report) {
                return [
                    'id' => $report->id,
                    'name' => $report->report_name,
                    'configuration' => $report->configuration,
                    'created_at' => $report->created_at->toDateTimeString(),
                ];
            });
    }
    
    /**
     * List all saved reports
     */
    public function list()
    {
        $reports = SavedReport::forUser(auth()->id())
            ->ofType('custom')
            ->orderBy('created_at', 'desc')
            ->get();
        
        return response()->json([
            'success' => true,
            'reports' => $reports,
        ]);
    }
}
