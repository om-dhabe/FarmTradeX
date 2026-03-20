<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\BuyerPaymentReceipt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class PaymentReceiptController extends Controller
{
    /**
     * Display a listing of payment receipts for the authenticated buyer.
     */
    public function index(Request $request)
    {
        $buyer = Auth::user();

        $query = BuyerPaymentReceipt::where('buyer_id', $buyer->id)
            ->with(['provisionalPo.order']);

        // Filter by payment mode
        if ($request->filled('payment_mode')) {
            $query->where('payment_mode', $request->payment_mode);
        }

        // Date range filter
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        // Search by reference number
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('reference_number', 'like', '%' . $request->search . '%')
                  ->orWhere('receipt_number', 'like', '%' . $request->search . '%');
            });
        }

        $receipts = $query->orderBy('created_at', 'desc')->paginate(15);

        // Calculate total paid
        $totalPaid = BuyerPaymentReceipt::where('buyer_id', $buyer->id)
            ->where('verification_status', BuyerPaymentReceipt::STATUS_VERIFIED)
            ->sum('received_amount');

        return view('buyer.payments.receipts', compact('receipts', 'totalPaid'));
    }

    /**
     * Display the specified payment receipt.
     */
    public function show($id)
    {
        $buyer = Auth::user();

        $receipt = BuyerPaymentReceipt::where('buyer_id', $buyer->id)
            ->with(['provisionalPo.order.traderOrders.trader', 'provisionalPo.order.items.product'])
            ->findOrFail($id);

        return view('buyer.payments.receipt-detail', compact('receipt'));
    }

    /**
     * Download payment receipt as PDF.
     */
    public function downloadPDF($id)
    {
        $buyer = Auth::user();

        $receipt = BuyerPaymentReceipt::where('buyer_id', $buyer->id)
            ->with(['provisionalPo.order.traderOrders.trader', 'provisionalPo.order.items.product'])
            ->findOrFail($id);

        $pdf = Pdf::loadView('buyer.payments.receipt-pdf', compact('receipt'));

        $filename = 'payment_receipt_' . $receipt->reference_number . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Display complete payment history.
     */
    public function paymentHistory(Request $request)
    {
        $buyer = Auth::user();

        $query = BuyerPaymentReceipt::where('buyer_id', $buyer->id)
            ->with(['provisionalPo.order']);

        // Date range filter
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $receipts = $query->orderBy('created_at', 'desc')->get();

        // Group by month for display
        $receiptsByMonth = $receipts->groupBy(function ($receipt) {
            return $receipt->created_at->format('Y-m');
        });

        // Calculate statistics
        $stats = [
            'total_paid' => $receipts->where('verification_status', BuyerPaymentReceipt::STATUS_VERIFIED)->sum('received_amount'),
            'total_transactions' => $receipts->count(),
            'avg_transaction' => $receipts->count() > 0 ? $receipts->avg('received_amount') : 0,
            'verified_count' => $receipts->where('verification_status', BuyerPaymentReceipt::STATUS_VERIFIED)->count(),
            'pending_count' => $receipts->where('verification_status', BuyerPaymentReceipt::STATUS_PENDING)->count(),
        ];

        return view('buyer.payments.history', compact('receiptsByMonth', 'stats'));
    }
}
