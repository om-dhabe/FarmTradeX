<?php

namespace App\Http\Controllers\Admin;

use App\Services\ReportService;
use App\Services\ExportService;
use App\Models\TraderOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShipmentReportController extends ReportController
{
    protected ReportService $reportService;
    protected ExportService $exportService;

    public function __construct(ReportService $reportService, ExportService $exportService)
    {
        $this->reportService = $reportService;
        $this->exportService = $exportService;
    }

    /**
     * Display shipment report
     */
    public function index(Request $request)
    {
        $this->validateDateRange($request);

        // Build query
        $query = TraderOrder::with(['parentOrder.buyer', 'trader'])
            ->orderBy('created_at', 'desc');

        // Apply filters
        $this->applyDateFilter($query, $request);
        $this->applyStatusFilter($query, $request, 'fulfillment_status');
        $this->applySearchFilter($query, $request, [
            'trader_order_number',
            'tracking_number',
            'parentOrder.order_number',
            'trader.organization_name',
            'trader.trader_name',
        ]);

        // Filter by trader if specified
        if ($request->filled('trader_id')) {
            $query->where('trader_id', $request->trader_id);
        }

        // Get paginated results
        $shipments = $this->getPaginatedResults($query, 20);

        // Get statistics
        $filters = [
            'from_date' => $request->from_date,
            'to_date' => $request->to_date,
            'status' => $request->status,
        ];
        $stats = $this->reportService->getShipmentStats($filters);

        // Get traders for filter dropdown
        $traders = \App\Models\Trader::sellers()
            ->orderBy('organization_name')
            ->orderBy('trader_name')
            ->get();

        return view('admin.reports.shipments', compact('shipments', 'stats', 'traders'));
    }

    /**
     * Export shipment report with chunking support
     */
    public function export(Request $request, string $format)
    {
        $this->validateDateRange($request);

        // Build query for export
        $query = TraderOrder::query()
            ->with(['parentOrder.buyer', 'trader'])
            ->select([
                'trader_orders.*',
                DB::raw('CASE 
                    WHEN shipped_at IS NOT NULL AND delivered_at IS NOT NULL 
                    THEN DATEDIFF(delivered_at, shipped_at) 
                    ELSE NULL 
                END as delivery_days')
            ])
            ->orderBy('created_at', 'desc');

        // Apply filters
        $this->applyDateFilter($query, $request);
        $this->applyStatusFilter($query, $request, 'fulfillment_status');
        $this->applySearchFilter($query, $request, [
            'trader_order_number',
            'tracking_number',
            'parentOrder.order_number',
        ]);

        if ($request->filled('trader_id')) {
            $query->where('trader_id', $request->trader_id);
        }

        // Define headers for export
        $headers = [
            'Order Number',
            'Parent Order',
            'Buyer',
            'Seller',
            'Status',
            'Tracking Number',
            'Courier',
            'Shipped Date',
            'Delivered Date',
            'Delivery Days',
            'Amount',
        ];

        // Additional metadata
        $additionalMetadata = [
            'Status Filter' => $request->filled('status') ? ucfirst($request->status) : 'All',
            'Trader Filter' => $request->filled('trader_id') ? 'ID: ' . $request->trader_id : 'All',
        ];

        // Use the base controller's handleExport method with chunking support
        return $this->handleExport(
            $query,
            $request,
            'shipment_report',
            $headers,
            $additionalMetadata
        );
    }
}
