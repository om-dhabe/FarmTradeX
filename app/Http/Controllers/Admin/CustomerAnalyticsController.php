<?php

namespace App\Http\Controllers\Admin;

use App\Services\ReportService;
use App\Services\ExportService;
use App\Models\Trader;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerAnalyticsController extends ReportController
{
    protected ReportService $reportService;
    protected ExportService $exportService;

    public function __construct(ReportService $reportService, ExportService $exportService)
    {
        $this->reportService = $reportService;
        $this->exportService = $exportService;
    }

    /**
     * Display repeat customer analysis
     */
    public function index(Request $request)
    {
        $this->validateDateRange($request);

        // Build query for repeat customers
        $query = Trader::buyers()
            ->withCount(['orders as order_count' => function ($q) use ($request) {
                $q->where('payment_status', 'paid');
                if ($request->filled('from_date')) {
                    $q->whereDate('created_at', '>=', $request->from_date);
                }
                if ($request->filled('to_date')) {
                    $q->whereDate('created_at', '<=', $request->to_date);
                }
            }])
            ->withSum(['orders as total_revenue' => function ($q) use ($request) {
                $q->where('payment_status', 'paid');
                if ($request->filled('from_date')) {
                    $q->whereDate('created_at', '>=', $request->from_date);
                }
                if ($request->filled('to_date')) {
                    $q->whereDate('created_at', '<=', $request->to_date);
                }
            }], 'total_amount')
            ->having('order_count', '>', 1);

        // Apply search
        $this->applySearchFilter($query, $request, [
            'organization_name',
            'trader_name',
            'email',
        ]);

        // Order by
        $sortBy = $request->get('sort_by', 'total_revenue');
        $sortOrder = $request->get('sort_order', 'desc');
        
        if ($sortBy === 'total_revenue') {
            $query->orderBy('total_revenue', $sortOrder);
        } elseif ($sortBy === 'order_count') {
            $query->orderBy('order_count', $sortOrder);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        // Get paginated results
        $customers = $this->getPaginatedResults($query, 20);

        // Calculate statistics
        $filters = [
            'from_date' => $request->from_date,
            'to_date' => $request->to_date,
        ];
        $stats = $this->reportService->getRepeatCustomerStats($filters);

        return view('admin.reports.customers', compact('customers', 'stats'));
    }

    /**
     * Show individual customer details
     */
    public function show(Request $request, $id)
    {
        $customer = Trader::buyers()->findOrFail($id);

        // Get purchase history
        $ordersQuery = Order::where('buyer_id', $id)
            ->where('payment_status', 'paid')
            ->orderBy('created_at', 'desc');

        if ($request->filled('from_date')) {
            $ordersQuery->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $ordersQuery->whereDate('created_at', '<=', $request->to_date);
        }

        $orders = $ordersQuery->paginate(10);

        // Calculate customer metrics
        $totalOrders = $ordersQuery->count();
        $totalRevenue = $ordersQuery->sum('total_amount');
        $avgOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;
        $firstOrder = Order::where('buyer_id', $id)->where('payment_status', 'paid')->oldest()->first();
        $lastOrder = Order::where('buyer_id', $id)->where('payment_status', 'paid')->latest()->first();

        // Calculate purchase frequency (days between orders)
        $purchaseFrequency = 0;
        if ($firstOrder && $lastOrder && $totalOrders > 1) {
            $daysBetween = $firstOrder->created_at->diffInDays($lastOrder->created_at);
            $purchaseFrequency = $daysBetween / ($totalOrders - 1);
        }

        $metrics = [
            'total_orders' => $totalOrders,
            'total_revenue' => $totalRevenue,
            'avg_order_value' => $avgOrderValue,
            'first_order_date' => $firstOrder ? $firstOrder->created_at : null,
            'last_order_date' => $lastOrder ? $lastOrder->created_at : null,
            'purchase_frequency' => round($purchaseFrequency, 1),
        ];

        return view('admin.reports.customer-details', compact('customer', 'orders', 'metrics'));
    }

    /**
     * Export customer analytics
     */
    public function export(Request $request, string $format)
    {
        $this->validateDateRange($request);

        // Build query
        $query = Trader::buyers()
            ->withCount(['orders as order_count' => function ($q) use ($request) {
                $q->where('payment_status', 'paid');
                if ($request->filled('from_date')) {
                    $q->whereDate('created_at', '>=', $request->from_date);
                }
                if ($request->filled('to_date')) {
                    $q->whereDate('created_at', '<=', $request->to_date);
                }
            }])
            ->withSum(['orders as total_revenue' => function ($q) use ($request) {
                $q->where('payment_status', 'paid');
                if ($request->filled('from_date')) {
                    $q->whereDate('created_at', '>=', $request->from_date);
                }
                if ($request->filled('to_date')) {
                    $q->whereDate('created_at', '<=', $request->to_date);
                }
            }], 'total_amount')
            ->having('order_count', '>', 1);

        $this->applySearchFilter($query, $request, [
            'organization_name',
            'trader_name',
            'email',
        ]);

        // Get data
        $customers = $query->limit(config('reports.export_max_rows'))->get();

        // Prepare data for export
        $exportData = $customers->map(function ($customer) {
            $avgOrderValue = $customer->order_count > 0 
                ? $customer->total_revenue / $customer->order_count 
                : 0;

            return [
                'Customer Name' => $customer->organization_name ?: $customer->trader_name,
                'Email' => $customer->email,
                'Phone' => $customer->mobile_no,
                'Total Orders' => $customer->order_count,
                'Total Revenue' => $this->formatCurrency($customer->total_revenue ?? 0),
                'Avg Order Value' => $this->formatCurrency($avgOrderValue),
                'Customer Since' => $customer->created_at->format('d-m-Y'),
                'Last Order' => $customer->orders()->latest()->first()?->created_at->format('d-m-Y') ?? 'N/A',
            ];
        });

        // Prepare metadata
        $metadata = [
            'Report' => 'Repeat Customer Analysis',
            'Generated On' => date('d-m-Y H:i:s'),
            'Date Range' => $this->getDateRangeLabel($request),
            'Total Records' => $exportData->count(),
        ];

        // Generate filename
        $filename = $this->exportService->generateFilename('customer_analytics');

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
