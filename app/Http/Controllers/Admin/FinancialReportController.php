<?php

namespace App\Http\Controllers\Admin;

use App\Services\ReportService;
use App\Services\ExportService;
use App\Services\ChartService;
use App\Services\ReportAuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;

class FinancialReportController extends ReportController
{
    protected ReportService $reportService;
    protected ExportService $exportService;
    protected ChartService $chartService;
    protected ReportAuditService $auditService;

    public function __construct(
        ReportService $reportService,
        ExportService $exportService,
        ChartService $chartService,
        ReportAuditService $auditService
    ) {
        $this->reportService = $reportService;
        $this->exportService = $exportService;
        $this->chartService = $chartService;
        $this->auditService = $auditService;
    }

    /**
     * Display financial summary report
     */
    public function index(Request $request)
    {
        // Get date range from request or default to current month
        $fromDate = $request->get('from_date', now()->startOfMonth()->format('Y-m-d'));
        $toDate = $request->get('to_date', now()->endOfMonth()->format('Y-m-d'));

        // Get financial statistics (cached for 10 minutes)
        $stats = Cache::remember('financial_stats_' . $fromDate . '_' . $toDate, config('reports.cache_ttl'), function () use ($fromDate, $toDate) {
            return $this->reportService->getFinancialStats($fromDate, $toDate);
        });

        // Get payment status breakdown (cached for 10 minutes)
        $paymentBreakdown = Cache::remember('payment_breakdown_' . $fromDate . '_' . $toDate, config('reports.cache_ttl'), function () use ($fromDate, $toDate) {
            return $this->reportService->getPaymentStatusBreakdown($fromDate, $toDate);
        });

        // Get outstanding receivables and payables (cached for 10 minutes)
        $receivables = Cache::remember('outstanding_receivables', config('reports.cache_ttl'), function () {
            return $this->reportService->getOutstandingReceivables();
        });
        
        $payables = Cache::remember('outstanding_payables', config('reports.cache_ttl'), function () {
            return $this->reportService->getOutstandingPayables();
        });

        // Get monthly comparison for current year (cached for 15 minutes)
        $monthlyComparison = Cache::remember('monthly_financial_' . now()->year, 900, function () {
            return $this->reportService->getMonthlyFinancialComparison(now()->year);
        });

        // Log report access
        $this->auditService->logView('financial_summary', $request);

        return view('admin.reports.financial', compact(
            'stats',
            'paymentBreakdown',
            'receivables',
            'payables',
            'monthlyComparison',
            'fromDate',
            'toDate'
        ));
    }

    /**
     * Get monthly comparison data for AJAX
     */
    public function getMonthlyComparison(Request $request)
    {
        $year = $request->get('year', now()->year);
        
        // Cache chart data for 15 minutes
        $data = Cache::remember('monthly_financial_' . $year, 900, function () use ($year) {
            return $this->reportService->getMonthlyFinancialComparison($year);
        });
        
        $chartData = $this->chartService->prepareMultiLineChartData(
            $data,
            'month',
            ['revenue', 'commission', 'profit'],
            [
                'revenue' => 'Revenue',
                'commission' => 'Commission',
                'profit' => 'Net Profit'
            ]
        );
        
        return response()->json($chartData);
    }

    /**
     * Get payment status breakdown for AJAX
     */
    public function getPaymentBreakdown(Request $request)
    {
        $fromDate = $request->get('from_date', now()->startOfMonth()->format('Y-m-d'));
        $toDate = $request->get('to_date', now()->endOfMonth()->format('Y-m-d'));
        
        // Cache chart data for 15 minutes
        $data = Cache::remember('payment_breakdown_' . $fromDate . '_' . $toDate, 900, function () use ($fromDate, $toDate) {
            return $this->reportService->getPaymentStatusBreakdown($fromDate, $toDate);
        });
        
        $chartData = $this->chartService->preparePieChartData(
            $data,
            'status',
            'amount'
        );
        
        return response()->json($chartData);
    }

    /**
     * Export financial summary
     */
    public function export(Request $request, string $format)
    {
        $fromDate = $request->get('from_date', now()->startOfMonth()->format('Y-m-d'));
        $toDate = $request->get('to_date', now()->endOfMonth()->format('Y-m-d'));
        
        // Get financial stats
        $stats = $this->reportService->getFinancialStats($fromDate, $toDate);
        
        // Get monthly comparison
        $monthlyData = collect($this->reportService->getMonthlyFinancialComparison(now()->year));
        
        // Prepare data for export
        $exportData = $monthlyData->map(function ($item) {
            return [
                'Month' => $item['month'],
                'Revenue' => '₹' . number_format($item['revenue'], 2),
                'Commission' => '₹' . number_format($item['commission'], 2),
                'Net Profit' => '₹' . number_format($item['profit'], 2),
                'Orders' => number_format($item['orders']),
            ];
        });

        // Prepare metadata
        $metadata = [
            'Report' => 'Financial Summary',
            'Period' => date('d-m-Y', strtotime($fromDate)) . ' to ' . date('d-m-Y', strtotime($toDate)),
            'Generated On' => date('d-m-Y H:i:s'),
            'Total Revenue' => '₹' . number_format($stats['total_revenue'], 2),
            'Total Commission' => '₹' . number_format($stats['total_commission'], 2),
            'Net Profit' => '₹' . number_format($stats['net_profit'], 2),
            'Outstanding Receivables' => '₹' . number_format($stats['outstanding_receivables'], 2),
            'Outstanding Payables' => '₹' . number_format($stats['outstanding_payables'], 2),
        ];

        // Generate filename
        $filename = $this->exportService->generateFilename('financial_summary');

        // Export
        $path = $this->exportService->export(
            $exportData,
            $format,
            $filename,
            array_keys($exportData->first() ?? []),
            $metadata
        );

        // Log export activity
        $this->auditService->logExport('financial_summary', $request, $format, $exportData->count());

        // Download file
        return response()->download(storage_path('app/' . $path))->deleteFileAfterSend(true);
    }

    /**
     * Export accounting data in accounting-friendly format
     */
    public function exportAccounting(Request $request)
    {
        $request->validate([
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
            'transaction_type' => 'nullable|string',
            'format' => 'required|in:csv,xlsx',
        ]);

        $fromDate = $request->get('from_date');
        $toDate = $request->get('to_date');
        $transactionType = $request->get('transaction_type');
        $format = $request->get('format', 'xlsx');

        // Get accounting transactions
        $transactions = $this->reportService->getAccountingTransactions($fromDate, $toDate, $transactionType);

        // Prepare filters for metadata
        $filters = [
            'from_date' => date('d-m-Y', strtotime($fromDate)),
            'to_date' => date('d-m-Y', strtotime($toDate)),
        ];

        if ($transactionType) {
            $filters['transaction_type'] = $transactionType;
        }

        // Generate filename
        $filename = 'accounting_export_' . date('Y-m-d_His');

        // Use AccountingExport class
        $export = new \App\Exports\AccountingExport($transactions, $filters);

        // Log export activity
        $this->auditService->logExport('accounting_data', $request, $format, $transactions->count());

        if ($format === 'xlsx') {
            return \Maatwebsite\Excel\Facades\Excel::download($export, $filename . '.xlsx');
        } else {
            return \Maatwebsite\Excel\Facades\Excel::download($export, $filename . '.csv', \Maatwebsite\Excel\Excel::CSV);
        }
    }
}
