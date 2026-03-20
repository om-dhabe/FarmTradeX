<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Trader;
use App\Models\Product;
use App\Models\ProvisionalPO;
use App\Services\ExportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ApprovalAnalyticsController extends Controller
{
    protected $exportService;

    public function __construct(ExportService $exportService)
    {
        $this->exportService = $exportService;
    }

    /**
     * Display approval analytics dashboard
     */
    public function index(Request $request)
    {
        // Get date range from request or default to last 30 days
        $fromDate = $request->input('from_date', now()->subDays(30)->format('Y-m-d'));
        $toDate = $request->input('to_date', now()->format('Y-m-d'));
        $approvalType = $request->input('approval_type', 'all');

        // Calculate average approval times
        $traderApprovalTime = $this->calculateTraderApprovalTime($fromDate, $toDate);
        $productApprovalTime = $this->calculateProductApprovalTime($fromDate, $toDate);
        $poApprovalTime = $this->calculatePOApprovalTime($fromDate, $toDate);

        // Get pending approvals (>48 hours)
        $pendingTraders = $this->getPendingTraders();
        $pendingProducts = $this->getPendingProducts();
        $pendingPOs = $this->getPendingPOs();

        // Get approval trends
        $approvalTrends = $this->getApprovalTrends($fromDate, $toDate, $approvalType);

        // Get approval counts
        $approvalCounts = $this->getApprovalCounts($fromDate, $toDate);

        return view('admin.reports.approvals', compact(
            'traderApprovalTime',
            'productApprovalTime',
            'poApprovalTime',
            'pendingTraders',
            'pendingProducts',
            'pendingPOs',
            'approvalTrends',
            'approvalCounts',
            'fromDate',
            'toDate',
            'approvalType'
        ));
    }

    /**
     * Calculate average approval time for trader registrations
     */
    protected function calculateTraderApprovalTime($fromDate, $toDate)
    {
        $traders = Trader::whereBetween('approved_at', [$fromDate, $toDate])
            ->whereNotNull('approved_at')
            ->whereNotNull('created_at')
            ->where('is_approved', true)
            ->select(
                DB::raw('AVG(TIMESTAMPDIFF(HOUR, created_at, approved_at)) as avg_hours'),
                DB::raw('MIN(TIMESTAMPDIFF(HOUR, created_at, approved_at)) as min_hours'),
                DB::raw('MAX(TIMESTAMPDIFF(HOUR, created_at, approved_at)) as max_hours'),
                DB::raw('COUNT(*) as total_approved')
            )
            ->first();

        return [
            'avg_hours' => round($traders->avg_hours ?? 0, 2),
            'avg_days' => round(($traders->avg_hours ?? 0) / 24, 2),
            'min_hours' => $traders->min_hours ?? 0,
            'max_hours' => $traders->max_hours ?? 0,
            'total_approved' => $traders->total_approved ?? 0,
        ];
    }

    /**
     * Calculate average approval time for product listings
     */
    protected function calculateProductApprovalTime($fromDate, $toDate)
    {
        $products = Product::whereBetween('approved_at', [$fromDate, $toDate])
            ->whereNotNull('approved_at')
            ->whereNotNull('created_at')
            ->where('is_approved', true)
            ->select(
                DB::raw('AVG(TIMESTAMPDIFF(HOUR, created_at, approved_at)) as avg_hours'),
                DB::raw('MIN(TIMESTAMPDIFF(HOUR, created_at, approved_at)) as min_hours'),
                DB::raw('MAX(TIMESTAMPDIFF(HOUR, created_at, approved_at)) as max_hours'),
                DB::raw('COUNT(*) as total_approved')
            )
            ->first();

        return [
            'avg_hours' => round($products->avg_hours ?? 0, 2),
            'avg_days' => round(($products->avg_hours ?? 0) / 24, 2),
            'min_hours' => $products->min_hours ?? 0,
            'max_hours' => $products->max_hours ?? 0,
            'total_approved' => $products->total_approved ?? 0,
        ];
    }

    /**
     * Calculate average approval time for provisional POs
     */
    protected function calculatePOApprovalTime($fromDate, $toDate)
    {
        $pos = ProvisionalPO::whereBetween('admin_approved_at', [$fromDate, $toDate])
            ->whereNotNull('admin_approved_at')
            ->whereNotNull('created_at')
            ->where('status', '>=', ProvisionalPO::STATUS_APPROVED_AWAITING_PAYMENT)
            ->select(
                DB::raw('AVG(TIMESTAMPDIFF(HOUR, created_at, admin_approved_at)) as avg_hours'),
                DB::raw('MIN(TIMESTAMPDIFF(HOUR, created_at, admin_approved_at)) as min_hours'),
                DB::raw('MAX(TIMESTAMPDIFF(HOUR, created_at, admin_approved_at)) as max_hours'),
                DB::raw('COUNT(*) as total_approved')
            )
            ->first();

        return [
            'avg_hours' => round($pos->avg_hours ?? 0, 2),
            'avg_days' => round(($pos->avg_hours ?? 0) / 24, 2),
            'min_hours' => $pos->min_hours ?? 0,
            'max_hours' => $pos->max_hours ?? 0,
            'total_approved' => $pos->total_approved ?? 0,
        ];
    }

    /**
     * Get pending trader approvals (>48 hours)
     */
    protected function getPendingTraders()
    {
        $cutoffTime = now()->subHours(48);

        return Trader::where('is_approved', false)
            ->where('is_active', true)
            ->where('created_at', '<', $cutoffTime)
            ->whereIn('profile_status', [
                Trader::PROFILE_DOCS_SUBMITTED,
                Trader::PROFILE_UNDER_REVIEW
            ])
            ->select(
                'id',
                'trader_id',
                'trader_name',
                'email',
                'user_type',
                'created_at',
                DB::raw('TIMESTAMPDIFF(HOUR, created_at, NOW()) as pending_hours')
            )
            ->orderBy('created_at', 'asc')
            ->get();
    }

    /**
     * Get pending product approvals (>48 hours)
     */
    protected function getPendingProducts()
    {
        $cutoffTime = now()->subHours(48);

        return Product::where('is_approved', false)
            ->where('approval_status', 0)
            ->where('created_at', '<', $cutoffTime)
            ->with(['trader:id,trader_id,trader_name', 'category:id,category_name'])
            ->select(
                'id',
                'product_code',
                'product_name',
                'trader_id',
                'category_id',
                'created_at',
                DB::raw('TIMESTAMPDIFF(HOUR, created_at, NOW()) as pending_hours')
            )
            ->orderBy('created_at', 'asc')
            ->get();
    }

    /**
     * Get pending PO approvals (>48 hours)
     */
    protected function getPendingPOs()
    {
        $cutoffTime = now()->subHours(48);

        return ProvisionalPO::where('status', ProvisionalPO::STATUS_PENDING_ADMIN_APPROVAL)
            ->where('created_at', '<', $cutoffTime)
            ->with('buyer:id,trader_id,trader_name')
            ->select(
                'id',
                'po_number',
                'buyer_id',
                'total_amount',
                'created_at',
                DB::raw('TIMESTAMPDIFF(HOUR, created_at, NOW()) as pending_hours')
            )
            ->orderBy('created_at', 'asc')
            ->get();
    }

    /**
     * Get approval trends over time
     */
    protected function getApprovalTrends($fromDate, $toDate, $type = 'all')
    {
        $trends = [];

        // Generate date range
        $start = Carbon::parse($fromDate);
        $end = Carbon::parse($toDate);
        $diffInDays = $start->diffInDays($end);

        // Determine grouping (daily, weekly, or monthly)
        if ($diffInDays <= 31) {
            $groupBy = 'day';
            $dateFormat = '%Y-%m-%d';
        } elseif ($diffInDays <= 90) {
            $groupBy = 'week';
            $dateFormat = '%Y-%u';
        } else {
            $groupBy = 'month';
            $dateFormat = '%Y-%m';
        }

        // Get trader approval trends
        if ($type === 'all' || $type === 'traders') {
            $traderTrends = Trader::whereBetween('approved_at', [$fromDate, $toDate])
                ->whereNotNull('approved_at')
                ->where('is_approved', true)
                ->select(
                    DB::raw("DATE_FORMAT(approved_at, '{$dateFormat}') as period"),
                    DB::raw('COUNT(*) as count'),
                    DB::raw('AVG(TIMESTAMPDIFF(HOUR, created_at, approved_at)) as avg_hours')
                )
                ->groupBy('period')
                ->orderBy('period')
                ->get();

            $trends['traders'] = $traderTrends;
        }

        // Get product approval trends
        if ($type === 'all' || $type === 'products') {
            $productTrends = Product::whereBetween('approved_at', [$fromDate, $toDate])
                ->whereNotNull('approved_at')
                ->where('is_approved', true)
                ->select(
                    DB::raw("DATE_FORMAT(approved_at, '{$dateFormat}') as period"),
                    DB::raw('COUNT(*) as count'),
                    DB::raw('AVG(TIMESTAMPDIFF(HOUR, created_at, approved_at)) as avg_hours')
                )
                ->groupBy('period')
                ->orderBy('period')
                ->get();

            $trends['products'] = $productTrends;
        }

        // Get PO approval trends
        if ($type === 'all' || $type === 'pos') {
            $poTrends = ProvisionalPO::whereBetween('admin_approved_at', [$fromDate, $toDate])
                ->whereNotNull('admin_approved_at')
                ->where('status', '>=', ProvisionalPO::STATUS_APPROVED_AWAITING_PAYMENT)
                ->select(
                    DB::raw("DATE_FORMAT(admin_approved_at, '{$dateFormat}') as period"),
                    DB::raw('COUNT(*) as count'),
                    DB::raw('AVG(TIMESTAMPDIFF(HOUR, created_at, admin_approved_at)) as avg_hours')
                )
                ->groupBy('period')
                ->orderBy('period')
                ->get();

            $trends['pos'] = $poTrends;
        }

        return $trends;
    }

    /**
     * Get approval counts by status
     */
    protected function getApprovalCounts($fromDate, $toDate)
    {
        return [
            'traders' => [
                'approved' => Trader::whereBetween('approved_at', [$fromDate, $toDate])
                    ->where('is_approved', true)
                    ->count(),
                'pending' => Trader::where('is_approved', false)
                    ->where('is_active', true)
                    ->whereIn('profile_status', [
                        Trader::PROFILE_DOCS_SUBMITTED,
                        Trader::PROFILE_UNDER_REVIEW
                    ])
                    ->count(),
                'rejected' => Trader::whereBetween('updated_at', [$fromDate, $toDate])
                    ->where('profile_status', Trader::PROFILE_REJECTED)
                    ->count(),
            ],
            'products' => [
                'approved' => Product::whereBetween('approved_at', [$fromDate, $toDate])
                    ->where('is_approved', true)
                    ->count(),
                'pending' => Product::where('is_approved', false)
                    ->where('approval_status', 0)
                    ->count(),
                'rejected' => Product::whereBetween('updated_at', [$fromDate, $toDate])
                    ->where('approval_status', 2)
                    ->count(),
            ],
            'pos' => [
                'approved' => ProvisionalPO::whereBetween('admin_approved_at', [$fromDate, $toDate])
                    ->where('status', '>=', ProvisionalPO::STATUS_APPROVED_AWAITING_PAYMENT)
                    ->count(),
                'pending' => ProvisionalPO::where('status', ProvisionalPO::STATUS_PENDING_ADMIN_APPROVAL)
                    ->count(),
                'rejected' => ProvisionalPO::whereBetween('admin_rejected_at', [$fromDate, $toDate])
                    ->where('status', ProvisionalPO::STATUS_REJECTED)
                    ->count(),
            ],
        ];
    }

    /**
     * Export approval analytics data
     */
    public function export(Request $request, $format = 'csv')
    {
        $fromDate = $request->input('from_date', now()->subDays(30)->format('Y-m-d'));
        $toDate = $request->input('to_date', now()->format('Y-m-d'));

        // Prepare export data
        $data = [
            'trader_approval_time' => $this->calculateTraderApprovalTime($fromDate, $toDate),
            'product_approval_time' => $this->calculateProductApprovalTime($fromDate, $toDate),
            'po_approval_time' => $this->calculatePOApprovalTime($fromDate, $toDate),
            'pending_traders' => $this->getPendingTraders(),
            'pending_products' => $this->getPendingProducts(),
            'pending_pos' => $this->getPendingPOs(),
            'approval_counts' => $this->getApprovalCounts($fromDate, $toDate),
        ];

        $filename = 'approval-analytics-' . now()->format('Y-m-d-His');

        if ($format === 'excel' || $format === 'xlsx') {
            return \Maatwebsite\Excel\Facades\Excel::download(
                new \App\Exports\ApprovalAnalyticsExport($data),
                $filename . '.xlsx'
            );
        }

        // For CSV and PDF, flatten the data
        $flatData = collect();
        
        // Add summary data
        $flatData->push([
            'Type' => 'Trader Registration',
            'Avg Hours' => $data['trader_approval_time']['avg_hours'],
            'Avg Days' => $data['trader_approval_time']['avg_days'],
            'Total Approved' => $data['trader_approval_time']['total_approved'],
        ]);
        $flatData->push([
            'Type' => 'Product Listing',
            'Avg Hours' => $data['product_approval_time']['avg_hours'],
            'Avg Days' => $data['product_approval_time']['avg_days'],
            'Total Approved' => $data['product_approval_time']['total_approved'],
        ]);
        $flatData->push([
            'Type' => 'Provisional PO',
            'Avg Hours' => $data['po_approval_time']['avg_hours'],
            'Avg Days' => $data['po_approval_time']['avg_days'],
            'Total Approved' => $data['po_approval_time']['total_approved'],
        ]);

        $headers = ['Type', 'Avg Hours', 'Avg Days', 'Total Approved'];
        $metadata = [
            'Report' => 'Approval Analytics',
            'Date Range' => "{$fromDate} to {$toDate}",
            'Generated' => now()->format('Y-m-d H:i:s'),
        ];

        return $this->exportService->export($flatData, $format, $filename, $headers, $metadata);
    }
}
