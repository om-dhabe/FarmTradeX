<?php

namespace App\Http\Controllers\Trader;

use App\Http\Controllers\Controller;
use App\Models\CommissionVoucher;
use App\Models\SupplierPaymentRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class CommissionReportController extends Controller
{
    /**
     * Display commission reports dashboard
     */
    public function index(Request $request)
    {
        $trader = Auth::guard('trader')->user();

        $query = CommissionVoucher::forTrader($trader->id)
            ->with(['order', 'traderOrder', 'generatedBy']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('from_date')) {
            $query->whereDate('voucher_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('voucher_date', '<=', $request->to_date);
        }

        // Search by voucher number or order
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('voucher_number', 'like', "%{$search}%")
                    ->orWhereHas('order', function ($oq) use ($search) {
                        $oq->where('order_number', 'like', "%{$search}%");
                    })
                    ->orWhereHas('traderOrder', function ($toq) use ($search) {
                        $toq->where('supplier_po_number', 'like', "%{$search}%");
                    });
            });
        }

        // Sort by voucher date (newest first by default)
        $sortBy = $request->get('sort_by', 'voucher_date');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $vouchers = $query->paginate(20)->appends($request->query());

        // Calculate statistics
        $stats = $this->calculateStatistics($trader->id, $request);

        return view('trader.commissions.index', compact('vouchers', 'stats'));
    }

    /**
     * Display commission summary dashboard
     */
    public function summary(Request $request)
    {
        $trader = Auth::guard('trader')->user();

        // Default period: current month
        $fromDate = $request->get('from_date', now()->startOfMonth()->toDateString());
        $toDate = $request->get('to_date', now()->endOfMonth()->toDateString());

        $stats = $this->calculateStatistics($trader->id, $request);

        // Monthly breakdown
        $monthlyData = CommissionVoucher::forTrader($trader->id)
            ->generated()
            ->selectRaw('YEAR(voucher_date) as year, MONTH(voucher_date) as month,
                         SUM(total_commission) as total, COUNT(*) as count')
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->limit(12)
            ->get();

        // Recent vouchers
        $recentVouchers = CommissionVoucher::forTrader($trader->id)
            ->with(['order', 'traderOrder'])
            ->generated()
            ->orderBy('voucher_date', 'desc')
            ->limit(10)
            ->get();

        // Payment correlation
        $totalPaid = SupplierPaymentRecord::forTrader($trader->id)
            ->paid()
            ->sum('net_payable');

        $totalCommission = CommissionVoucher::forTrader($trader->id)
            ->generated()
            ->sum('total_commission');

        return view('trader.commissions.summary', compact(
            'stats',
            'monthlyData',
            'recentVouchers',
            'totalPaid',
            'totalCommission',
            'fromDate',
            'toDate'
        ));
    }

    /**
     * Display commission voucher details
     */
    public function show($id)
    {
        $trader = Auth::guard('trader')->user();

        $voucher = CommissionVoucher::forTrader($trader->id)
            ->with([
                'order',
                'traderOrder.items.product',
                'traderOrder.items.inventory',
                'trader',
                'generatedBy',
                'sentBy'
            ])
            ->findOrFail($id);

        return view('trader.commissions.show', compact('voucher'));
    }

    /**
     * Download commission voucher as PDF
     */
    public function downloadVoucher($id)
    {
        $trader = Auth::guard('trader')->user();

        $voucher = CommissionVoucher::forTrader($trader->id)
            ->with([
                'order',
                'traderOrder.items.product',
                'traderOrder.items.inventory',
                'trader'
            ])
            ->findOrFail($id);

        // Generate PDF
        $pdf = Pdf::loadView('trader.commissions.voucher-pdf', compact('voucher'));

        $filename = 'commission-voucher-' . $voucher->voucher_number . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Download commission statement for date range
     */
    public function downloadStatement(Request $request)
    {
        $trader = Auth::guard('trader')->user();

        $request->validate([
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
        ]);

        $vouchers = CommissionVoucher::forTrader($trader->id)
            ->with(['order', 'traderOrder'])
            ->generated()
            ->whereBetween('voucher_date', [$request->from_date, $request->to_date])
            ->orderBy('voucher_date', 'asc')
            ->get();

        if ($vouchers->isEmpty()) {
            return redirect()->back()->with('error', 'No commission vouchers found for the selected date range.');
        }

        // Calculate totals
        $totals = [
            'order_subtotal' => $vouchers->sum('order_subtotal'),
            'commission_amount' => $vouchers->sum('commission_amount'),
            'gst_on_commission' => $vouchers->sum('gst_on_commission'),
            'total_commission' => $vouchers->sum('total_commission'),
        ];

        // Generate PDF statement
        $pdf = Pdf::loadView('trader.commissions.statement-pdf', compact('vouchers', 'trader', 'request', 'totals'));

        $filename = 'commission-statement-' . $request->from_date . '-to-' . $request->to_date . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Acknowledge voucher receipt
     */
    public function acknowledge($id)
    {
        $trader = Auth::guard('trader')->user();

        $voucher = CommissionVoucher::forTrader($trader->id)->findOrFail($id);

        if ($voucher->status === CommissionVoucher::STATUS_ACKNOWLEDGED) {
            return redirect()->back()->with('info', 'Voucher already acknowledged.');
        }

        if ($voucher->status !== CommissionVoucher::STATUS_SENT) {
            return redirect()->back()->with('error', 'Only sent vouchers can be acknowledged.');
        }

        $voucher->markAsAcknowledged();

        return redirect()->back()->with('success', 'Commission voucher acknowledged successfully.');
    }

    /**
     * Calculate statistics for trader
     */
    private function calculateStatistics(int $traderId, Request $request): array
    {
        $query = CommissionVoucher::forTrader($traderId);

        // Apply date filters if provided
        if ($request->filled('from_date')) {
            $query->whereDate('voucher_date', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('voucher_date', '<=', $request->to_date);
        }

        return [
            'total_vouchers' => (clone $query)->generated()->count(),
            'total_commission' => (clone $query)->generated()->sum('total_commission'),
            'total_commission_amount' => (clone $query)->generated()->sum('commission_amount'),
            'total_gst' => (clone $query)->generated()->sum('gst_on_commission'),
            'pending_acknowledgement' => CommissionVoucher::forTrader($traderId)
                ->where('status', CommissionVoucher::STATUS_SENT)
                ->count(),
            'acknowledged_count' => CommissionVoucher::forTrader($traderId)
                ->where('status', CommissionVoucher::STATUS_ACKNOWLEDGED)
                ->count(),
            // Current month
            'current_month_commission' => CommissionVoucher::forTrader($traderId)
                ->generated()
                ->whereMonth('voucher_date', now()->month)
                ->whereYear('voucher_date', now()->year)
                ->sum('total_commission'),
            // Last month
            'last_month_commission' => CommissionVoucher::forTrader($traderId)
                ->generated()
                ->whereMonth('voucher_date', now()->subMonth()->month)
                ->whereYear('voucher_date', now()->subMonth()->year)
                ->sum('total_commission'),
        ];
    }
}
