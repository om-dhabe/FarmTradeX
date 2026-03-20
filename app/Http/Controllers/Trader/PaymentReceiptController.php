<?php

namespace App\Http\Controllers\Trader;

use App\Http\Controllers\Controller;
use App\Models\SupplierPaymentRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class PaymentReceiptController extends Controller
{
    /**
     * Display payment receipts list
     */
    public function index(Request $request)
    {
        $trader = Auth::guard('trader')->user();

        $query = SupplierPaymentRecord::forTrader($trader->id)
            ->with(['order', 'traderOrder', 'bankDetail', 'paymentTransaction']);

        // Filter by payment status
        if ($request->filled('status')) {
            $query->where('payment_status', $request->status);
        }

        // Filter by date range
        if ($request->filled('from_date')) {
            $query->whereDate('payment_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('payment_date', '<=', $request->to_date);
        }

        // Filter by payment method
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        // Search by order ID or reference
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('payment_reference', 'like', "%{$search}%")
                    ->orWhere('utr_number', 'like', "%{$search}%")
                    ->orWhereHas('order', function ($oq) use ($search) {
                        $oq->where('order_number', 'like', "%{$search}%");
                    })
                    ->orWhereHas('traderOrder', function ($toq) use ($search) {
                        $toq->where('supplier_po_number', 'like', "%{$search}%");
                    });
            });
        }

        // Sort by payment date (newest first by default)
        $sortBy = $request->get('sort_by', 'payment_date');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $payments = $query->paginate(20)->appends($request->query());

        // Calculate statistics
        $stats = [
            'total_received' => SupplierPaymentRecord::forTrader($trader->id)
                ->paid()
                ->sum('net_payable'),
            'pending_amount' => SupplierPaymentRecord::forTrader($trader->id)
                ->pending()
                ->sum('net_payable'),
            'processing_amount' => SupplierPaymentRecord::forTrader($trader->id)
                ->where('payment_status', SupplierPaymentRecord::STATUS_PROCESSING)
                ->sum('net_payable'),
            'total_count' => SupplierPaymentRecord::forTrader($trader->id)->count(),
            'paid_count' => SupplierPaymentRecord::forTrader($trader->id)->paid()->count(),
        ];

        // Payment methods for filter
        $paymentMethods = [
            SupplierPaymentRecord::METHOD_NEFT => 'NEFT',
            SupplierPaymentRecord::METHOD_RTGS => 'RTGS',
            SupplierPaymentRecord::METHOD_IMPS => 'IMPS',
            SupplierPaymentRecord::METHOD_UPI => 'UPI',
            SupplierPaymentRecord::METHOD_CHEQUE => 'Cheque',
            SupplierPaymentRecord::METHOD_ONLINE => 'Online',
        ];

        return view('trader.payments.receipts.index', compact('payments', 'stats', 'paymentMethods'));
    }

    /**
     * Display payment receipt details
     */
    public function show($id)
    {
        $trader = Auth::guard('trader')->user();

        $payment = SupplierPaymentRecord::forTrader($trader->id)
            ->with([
                'order',
                'traderOrder.items.product',
                'traderOrder.items.inventory',
                'bankDetail',
                'paymentTransaction',
                'approvedBy',
                'processedBy'
            ])
            ->findOrFail($id);

        return view('trader.payments.receipts.show', compact('payment'));
    }

    /**
     * Download payment receipt as PDF
     */
    public function downloadPdf($id)
    {
        $trader = Auth::guard('trader')->user();

        $payment = SupplierPaymentRecord::forTrader($trader->id)
            ->with([
                'order',
                'traderOrder.items.product',
                'traderOrder.items.inventory',
                'trader',
                'bankDetail',
                'paymentTransaction'
            ])
            ->findOrFail($id);

        // Generate PDF
        $pdf = Pdf::loadView('trader.payments.receipts.pdf', compact('payment'));

        $filename = 'payment-receipt-' . $payment->id . '-' . date('Ymd') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Request payment for a specific order
     */
    public function requestPayment(Request $request, $id)
    {
        $trader = Auth::guard('trader')->user();

        $payment = SupplierPaymentRecord::forTrader($trader->id)->findOrFail($id);

        // Check if already requested
        if ($payment->isPaymentRequested()) {
            return redirect()->back()->with('error', 'Payment already requested.');
        }

        // Check if goods received
        if (!$payment->isGoodsReceived()) {
            return redirect()->back()->with('error', 'Cannot request payment before goods are received by buyer.');
        }

        $request->validate([
            'remarks' => 'nullable|string|max:500',
        ]);

        $payment->requestPayment($request->remarks);

        return redirect()->back()->with('success', 'Payment request submitted successfully. Admin will review your request.');
    }

    /**
     * Download payment statement for a date range
     */
    public function downloadStatement(Request $request)
    {
        $trader = Auth::guard('trader')->user();

        $request->validate([
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
        ]);

        $payments = SupplierPaymentRecord::forTrader($trader->id)
            ->with(['order', 'traderOrder'])
            ->whereBetween('payment_date', [$request->from_date, $request->to_date])
            ->paid()
            ->orderBy('payment_date', 'asc')
            ->get();

        if ($payments->isEmpty()) {
            return redirect()->back()->with('error', 'No payments found for the selected date range.');
        }

        // Generate PDF statement
        $pdf = Pdf::loadView('trader.payments.receipts.statement', compact('payments', 'trader', 'request'));

        $filename = 'payment-statement-' . $request->from_date . '-to-' . $request->to_date . '.pdf';

        return $pdf->download($filename);
    }
}
