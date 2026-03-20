<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use App\Models\OrderItem;
use App\Models\ProductInventory;
use App\Services\ExportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductReportController extends ReportController
{
    protected $exportService;

    public function __construct(ExportService $exportService)
    {
        $this->exportService = $exportService;
    }

    /**
     * Display product performance report
     */
    public function index(Request $request)
    {
        $this->validateDateRange($request);

        // Build query for products with performance metrics
        // Admin can see all products, not just approved ones
        $query = Product::query()
            ->select('products.*')
            ->with(['category', 'subCategory', 'trader']);

        // Apply category filter
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Apply search filter
        $this->applySearchFilter($query, $request, [
            'product_name',
            'product_code',
            'hsn_code'
        ]);

        // Get products with pagination
        $products = $query->paginate(20)->withQueryString();

        // Calculate performance metrics for each product
        $products->getCollection()->transform(function ($product) use ($request) {
            return $this->calculateProductMetrics($product, $request);
        });

        // Sort by specific metric if requested
        if ($request->filled('sort_by')) {
            $sortBy = $request->sort_by;
            $sortDirection = $request->get('sort_direction', 'desc');
            
            $sortedCollection = $sortDirection === 'asc' 
                ? $products->getCollection()->sortBy($sortBy)->values()
                : $products->getCollection()->sortByDesc($sortBy)->values();
            
            $products->setCollection($sortedCollection);
        }

        // Get top 10 best-selling products
        $topProducts = $this->getTopProducts($request, 10);

        // Get low-performing products (no sales in 30 days)
        $lowPerformingProducts = $this->getLowPerformingProducts($request);

        // Calculate summary statistics
        $stats = $this->calculateSummaryStats($request);

        // Get categories for filter
        $categories = \App\Models\Category::orderBy('category_name')->get();

        return view('admin.reports.products', compact(
            'products',
            'topProducts',
            'lowPerformingProducts',
            'stats',
            'categories'
        ));
    }

    /**
     * Show individual product details
     */
    public function show(Request $request, $id)
    {
        $product = Product::with(['category', 'subCategory', 'trader', 'inventory'])
            ->findOrFail($id);
        
        $metrics = $this->calculateProductMetrics($product, $request);
        
        // Get sales history
        $salesHistory = OrderItem::where('product_id', $id)
            ->with('order')
            ->when($request->filled('from_date'), function ($q) use ($request) {
                $q->whereHas('order', function ($query) use ($request) {
                    $query->whereDate('created_at', '>=', $request->from_date);
                });
            })
            ->when($request->filled('to_date'), function ($q) use ($request) {
                $q->whereHas('order', function ($query) use ($request) {
                    $query->whereDate('created_at', '<=', $request->to_date);
                });
            })
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        return view('admin.reports.product-details', compact('product', 'metrics', 'salesHistory'));
    }

    /**
     * Export product performance data
     */
    public function export(Request $request, $format)
    {
        $this->validateDateRange($request);

        // Get all products with metrics
        // Admin can see all products, not just approved ones
        $products = Product::query()
            ->when($request->filled('category_id'), function ($q) use ($request) {
                $q->where('category_id', $request->category_id);
            })
            ->get()
            ->map(function ($product) use ($request) {
                return $this->calculateProductMetrics($product, $request);
            })
            ->sortByDesc('total_revenue')
            ->values();

        // Prepare export data
        $exportData = $products->map(function ($product, $index) {
            return [
                'Rank' => $index + 1,
                'Product Code' => $product->product_code,
                'Product Name' => $product->product_name,
                'Category' => $product->category->category_name ?? 'N/A',
                'Sub-Category' => $product->subCategory->sub_category_name ?? 'N/A',
                'Seller' => $product->trader->business_name ?? 'N/A',
                'Units Sold' => number_format($product->units_sold),
                'Total Revenue' => '₹' . number_format($product->total_revenue, 2),
                'Avg Selling Price' => '₹' . number_format($product->avg_selling_price, 2),
                'Conversion Rate' => number_format($product->conversion_rate, 2) . '%',
                'Inventory Turnover' => number_format($product->inventory_turnover, 2),
                'Current Stock' => number_format($product->current_stock),
                'Stock Status' => $product->stock_status_label,
            ];
        });

        $headers = [
            'Rank',
            'Product Code',
            'Product Name',
            'Category',
            'Sub-Category',
            'Seller',
            'Units Sold',
            'Total Revenue',
            'Avg Selling Price',
            'Conversion Rate',
            'Inventory Turnover',
            'Current Stock',
            'Stock Status',
        ];

        $filename = 'product-performance-report-' . now()->format('Y-m-d');
        $metadata = [
            'Report' => 'Product Performance Report',
            'Generated' => now()->format('d M Y H:i:s'),
            'Date Range' => $this->getDateRangeLabel($request),
            'Total Products' => $products->count(),
        ];

        $path = $this->exportService->export($exportData, $format, $filename, $headers, $metadata);
        
        return response()->download(storage_path('app/' . $path))->deleteFileAfterSend(true);
    }

    /**
     * Calculate performance metrics for a product
     */
    protected function calculateProductMetrics(Product $product, Request $request)
    {
        // Base query for order items
        $itemsQuery = OrderItem::where('product_id', $product->id)
            ->whereHas('order', function ($q) {
                $q->where('payment_status', 'paid');
            });

        // Apply date filters
        if ($request->filled('from_date')) {
            $itemsQuery->whereHas('order', function ($q) use ($request) {
                $q->whereDate('created_at', '>=', $request->from_date);
            });
        }
        if ($request->filled('to_date')) {
            $itemsQuery->whereHas('order', function ($q) use ($request) {
                $q->whereDate('created_at', '<=', $request->to_date);
            });
        }

        // Units sold
        $unitsSold = (clone $itemsQuery)->sum('quantity');

        // Total revenue
        $totalRevenue = (clone $itemsQuery)->sum('total');

        // Average selling price
        $avgSellingPrice = $unitsSold > 0 ? $totalRevenue / $unitsSold : 0;

        // Views-to-purchase conversion rate (placeholder - would need view tracking)
        // For now, we'll calculate based on product age and sales
        $conversionRate = $this->calculateConversionRate($product, $unitsSold);

        // Inventory turnover rate
        $inventoryTurnover = $this->calculateInventoryTurnover($product, $unitsSold, $request);

        // Current stock across all inventory items
        $currentStock = ProductInventory::where('product_id', $product->id)
            ->sum('available_quantity');

        // Stock status
        $stockStatus = $this->getStockStatus($product, $currentStock);

        // Add metrics to product object
        $product->units_sold = $unitsSold;
        $product->total_revenue = $totalRevenue;
        $product->avg_selling_price = $avgSellingPrice;
        $product->conversion_rate = $conversionRate;
        $product->inventory_turnover = $inventoryTurnover;
        $product->current_stock = $currentStock;
        $product->stock_status_label = $stockStatus;

        return $product;
    }

    /**
     * Calculate views-to-purchase conversion rate
     * Note: This is a simplified calculation. In production, you'd track actual views.
     */
    protected function calculateConversionRate(Product $product, $unitsSold)
    {
        // Simplified calculation based on product age and sales
        // In a real system, you'd track actual product views
        $daysActive = max(1, $product->created_at->diffInDays(now()));
        $estimatedViews = $daysActive * 10; // Assume 10 views per day
        
        if ($estimatedViews > 0 && $unitsSold > 0) {
            return min(100, ($unitsSold / $estimatedViews) * 100);
        }
        
        return 0;
    }

    /**
     * Calculate inventory turnover rate
     * Turnover = Units Sold / Average Inventory
     */
    protected function calculateInventoryTurnover(Product $product, $unitsSold, Request $request)
    {
        // Get average inventory for the period
        $avgInventory = ProductInventory::where('product_id', $product->id)
            ->avg('available_quantity');

        if ($avgInventory > 0) {
            // Calculate days in period
            $fromDate = $request->filled('from_date') 
                ? \Carbon\Carbon::parse($request->from_date)
                : $product->created_at;
            $toDate = $request->filled('to_date')
                ? \Carbon\Carbon::parse($request->to_date)
                : now();
            
            $daysInPeriod = max(1, $fromDate->diffInDays($toDate));
            
            // Annualize the turnover (365 days)
            $turnoverRate = ($unitsSold / $avgInventory) * (365 / $daysInPeriod);
            
            return round($turnoverRate, 2);
        }

        return 0;
    }

    /**
     * Get stock status label
     */
    protected function getStockStatus(Product $product, $currentStock)
    {
        // Inventory tracking feature not fully implemented
        if ($currentStock <= 0) {
            return 'Out of Stock';
        }

        if (isset($product->low_stock_threshold) && $product->low_stock_threshold && $currentStock <= $product->low_stock_threshold) {
            return 'Low Stock';
        }

        return 'In Stock';
    }

    /**
     * Get top-selling products
     */
    protected function getTopProducts(Request $request, $limit = 10)
    {
        $query = OrderItem::select('product_id')
            ->selectRaw('SUM(quantity) as total_units')
            ->selectRaw('SUM(total) as total_revenue')
            ->whereHas('order', function ($q) {
                $q->where('payment_status', 'paid');
            });

        // Apply date filters
        if ($request->filled('from_date')) {
            $query->whereHas('order', function ($q) use ($request) {
                $q->whereDate('created_at', '>=', $request->from_date);
            });
        }
        if ($request->filled('to_date')) {
            $query->whereHas('order', function ($q) use ($request) {
                $q->whereDate('created_at', '<=', $request->to_date);
            });
        }

        $topProductIds = $query->groupBy('product_id')
            ->orderByDesc('total_revenue')
            ->limit($limit)
            ->pluck('product_id');

        return Product::whereIn('id', $topProductIds)
            ->with(['category', 'subCategory', 'trader'])
            ->get()
            ->map(function ($product) use ($request) {
                return $this->calculateProductMetrics($product, $request);
            })
            ->sortByDesc('total_revenue')
            ->values();
    }

    /**
     * Get low-performing products (no sales in last 30 days)
     */
    protected function getLowPerformingProducts(Request $request)
    {
        $cutoffDate = now()->subDays(30);

        // Get products with no recent sales
        $productsWithSales = OrderItem::whereHas('order', function ($q) use ($cutoffDate) {
                $q->where('payment_status', 'paid')
                  ->where('created_at', '>=', $cutoffDate);
            })
            ->distinct()
            ->pluck('product_id');

        return Product::query()
            ->whereNotIn('id', $productsWithSales)
            ->where('created_at', '<', $cutoffDate) // Only products older than 30 days
            ->with(['category', 'subCategory', 'trader'])
            ->limit(10)
            ->get()
            ->map(function ($product) use ($request) {
                return $this->calculateProductMetrics($product, $request);
            });
    }

    /**
     * Calculate summary statistics
     */
    protected function calculateSummaryStats(Request $request)
    {
        $query = OrderItem::whereHas('order', function ($q) {
            $q->where('payment_status', 'paid');
        });

        // Apply date filters
        if ($request->filled('from_date')) {
            $query->whereHas('order', function ($q) use ($request) {
                $q->whereDate('created_at', '>=', $request->from_date);
            });
        }
        if ($request->filled('to_date')) {
            $query->whereHas('order', function ($q) use ($request) {
                $q->whereDate('created_at', '<=', $request->to_date);
            });
        }

        $totalProducts = Product::count();
        $totalUnitsSold = (clone $query)->sum('quantity');
        $totalRevenue = (clone $query)->sum('total');
        $avgSellingPrice = $totalUnitsSold > 0 ? $totalRevenue / $totalUnitsSold : 0;
        
        // Products with sales in period
        $productsWithSales = (clone $query)->distinct('product_id')->count('product_id');
        
        // Low stock products - feature not implemented yet
        $lowStockProducts = 0;

        return [
            'total_products' => $totalProducts,
            'products_with_sales' => $productsWithSales,
            'total_units_sold' => $totalUnitsSold,
            'total_revenue' => $totalRevenue,
            'avg_selling_price' => round($avgSellingPrice, 2),
            'low_stock_products' => $lowStockProducts,
        ];
    }
}
