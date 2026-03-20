<?php

namespace App\Http\Controllers\Trader;

use App\Http\Controllers\Controller;
use App\Models\ProformaInvoice;
use App\Models\TraderOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf; // TODO: Install dompdf package

class ProformaInvoiceController extends Controller
{
    /**
     * Display a listing of proforma invoices
     */
    public function index(Request $request)
    {
        $trader = Auth::guard('trader')->user();

        $query = ProformaInvoice::where('trader_id', $trader->id)
            ->with(['traderOrder', 'buyer'])
            ->orderBy('created_at', 'desc');

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        // Search by invoice number or buyer name
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhereHas('buyer', function ($q) use ($search) {
                        $q->where('business_name', 'like', "%{$search}%")
                            ->orWhere('name', 'like', "%{$search}%");
                    });
            });
        }

        $invoices = $query->paginate(20);

        // Calculate statistics
        $stats = [
            'total' => ProformaInvoice::where('trader_id', $trader->id)->count(),
            'draft' => ProformaInvoice::where('trader_id', $trader->id)->draft()->count(),
            'sent' => ProformaInvoice::where('trader_id', $trader->id)->sent()->count(),
            'accepted' => ProformaInvoice::where('trader_id', $trader->id)->accepted()->count(),
        ];

        return view('trader.proforma-invoices.index', compact('invoices', 'stats'));
    }

    /**
     * Show the form for creating a proforma invoice from an order
     */
    public function create(Request $request)
    {
        $trader = Auth::guard('trader')->user();

        // Get order ID from request
        $orderId = $request->get('order_id');

        if (!$orderId) {
            return redirect()->route('trader.seller-orders.index')
                ->with('error', 'Order ID is required to generate proforma invoice.');
        }

        // Get the order
        $order = TraderOrder::where('id', $orderId)
            ->where('trader_id', $trader->id)
            ->with(['parentOrder.buyer', 'items.product'])
            ->first();

        if (!$order) {
            return redirect()->route('trader.seller-orders.index')
                ->with('error', 'Order not found or you do not have permission to access it.');
        }

        // Check if invoice already exists for this order
        $existingInvoice = ProformaInvoice::where('trader_order_id', $order->id)->first();
        if ($existingInvoice) {
            return redirect()->route('trader.proforma-invoices.show', $existingInvoice->id)
                ->with('info', 'Proforma invoice already exists for this order.');
        }

        return view('trader.proforma-invoices.create', compact('order'));
    }

    /**
     * Store a newly created proforma invoice
     */
    public function store(Request $request)
    {
        $trader = Auth::guard('trader')->user();

        $validated = $request->validate([
            'trader_order_id' => 'required|exists:trader_orders,id',
            'valid_until' => 'required|date|after:today',
            'subtotal' => 'required|numeric|min:0',
            'tax_amount' => 'required|numeric|min:0',
            'shipping_charges' => 'nullable|numeric|min:0',
            'other_charges' => 'nullable|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'terms_conditions' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        // Verify trader owns the order
        $order = TraderOrder::where('id', $validated['trader_order_id'])
            ->where('trader_id', $trader->id)
            ->first();

        if (!$order) {
            return back()->with('error', 'Order not found or unauthorized.');
        }

        // Generate invoice number
        $invoiceNumber = ProformaInvoice::generateInvoiceNumber();

        // Create the proforma invoice
        $invoice = ProformaInvoice::create([
            'invoice_number' => $invoiceNumber,
            'trader_order_id' => $order->id,
            'trader_id' => $trader->id,
            'buyer_id' => $order->parentOrder->buyer_id ?? null,
            'invoice_date' => now(),
            'valid_until' => $validated['valid_until'],
            'subtotal' => $validated['subtotal'],
            'tax_amount' => $validated['tax_amount'],
            'shipping_charges' => $validated['shipping_charges'] ?? 0,
            'other_charges' => $validated['other_charges'] ?? 0,
            'total_amount' => $validated['total_amount'],
            'terms_conditions' => $validated['terms_conditions'],
            'notes' => $validated['notes'],
            'status' => 'draft',
        ]);

        return redirect()->route('trader.proforma-invoices.show', $invoice->id)
            ->with('success', 'Proforma invoice created successfully.');
    }

    /**
     * Display the specified proforma invoice
     */
    public function show(ProformaInvoice $proformaInvoice)
    {
        $trader = Auth::guard('trader')->user();

        // Verify trader owns this invoice
        if ($proformaInvoice->trader_id != $trader->id) {
            abort(403, 'Unauthorized access to this invoice.');
        }

        $proformaInvoice->load(['traderOrder.items.product', 'buyer', 'trader']);

        return view('trader.proforma-invoices.show', compact('proformaInvoice'));
    }

    /**
     * Generate PDF for the proforma invoice
     */
    public function downloadPDF(ProformaInvoice $proformaInvoice)
    {
        $trader = Auth::guard('trader')->user();

        // Verify trader owns this invoice
        if ($proformaInvoice->trader_id != $trader->id) {
            abort(403, 'Unauthorized access to this invoice.');
        }

        $proformaInvoice->load(['traderOrder.items.product', 'buyer', 'trader']);

        $pdf = Pdf::loadView('trader.proforma-invoices.pdf', compact('proformaInvoice'));
        $pdf->setOptions([
            'defaultFont' => 'Arial',
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => false,
            'isPhpEnabled' => false,
            'defaultPaperSize' => 'a4',
            'defaultPaperOrientation' => 'portrait',
            'dpi' => 96,
            'fontDir' => public_path('fonts'),
            'fontCache' => storage_path('fonts'),
            'tempDir' => sys_get_temp_dir(),
            'chroot' => realpath(base_path()),
        ]);

        return $pdf->download('proforma-invoice-' . $proformaInvoice->invoice_number . '.pdf');
    }

    /**
     * Send the proforma invoice to buyer
     */
    public function send(ProformaInvoice $proformaInvoice)
    {
        $trader = Auth::guard('trader')->user();

        // Verify trader owns this invoice
        if ($proformaInvoice->trader_id != $trader->id) {
            abort(403, 'Unauthorized access to this invoice.');
        }

        // Update status to sent
        $proformaInvoice->update([
            'status' => 'sent',
            'sent_at' => now(),
        ]);

        // TODO: Send email notification to buyer

        return redirect()->route('trader.proforma-invoices.show', $proformaInvoice->id)
            ->with('success', 'Proforma invoice sent to buyer successfully.');
    }

    /**
     * Delete the proforma invoice
     */
    public function destroy(ProformaInvoice $proformaInvoice)
    {
        $trader = Auth::guard('trader')->user();

        // Verify trader owns this invoice
        if ($proformaInvoice->trader_id != $trader->id) {
            abort(403, 'Unauthorized access to this invoice.');
        }

        // Only draft or rejected invoices can be deleted
        if (!in_array($proformaInvoice->status, ['draft', 'rejected'])) {
            return back()->with('error', 'Only draft or rejected invoices can be deleted.');
        }

        $proformaInvoice->delete();

        return redirect()->route('trader.proforma-invoices.index')
            ->with('success', 'Proforma invoice deleted successfully.');
    }
}
