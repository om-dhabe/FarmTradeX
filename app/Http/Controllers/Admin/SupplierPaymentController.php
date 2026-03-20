<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupplierPaymentRecord;
use App\Models\Trader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SupplierPaymentController extends Controller
{
    /**
     * Display list of all supplier payment records
     */
    public function index(Request $request)
    {
        $query = SupplierPaymentRecord::with(['order', 'traderOrder', 'trader'])
            ->orderBy('created_at', 'desc');

        // Filter by payment status
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // Filter by trader
        if ($request->filled('trader_id')) {
            $query->where('trader_id', $request->trader_id);
        }

        // Filter by payment requested
        if ($request->filled('payment_requested')) {
            $query->where('payment_requested', $request->payment_requested === 'yes');
        }

        // Filter by admin approved
        if ($request->filled('admin_approved')) {
            $query->where('admin_approved', $request->admin_approved === 'yes');
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('order', function ($q2) use ($search) {
                    $q2->where('order_number', 'like', "%{$search}%");
                })
                    ->orWhereHas('traderOrder', function ($q2) use ($search) {
                        $q2->where('trader_order_number', 'like', "%{$search}%");
                    })
                    ->orWhereHas('trader', function ($q2) use ($search) {
                        $q2->where('business_name', 'like', "%{$search}%")
                            ->orWhere('organization_name', 'like', "%{$search}%");
                    });
            });
        }

        $payments = $query->paginate(20);

        // Statistics
        $stats = [
            'total' => SupplierPaymentRecord::count(),
            'pending' => SupplierPaymentRecord::where('payment_status', SupplierPaymentRecord::STATUS_PENDING)->count(),
            'processing' => SupplierPaymentRecord::where('payment_status', SupplierPaymentRecord::STATUS_PROCESSING)->count(),
            'approved' => SupplierPaymentRecord::where('admin_approved', true)->where('payment_status', '!=', SupplierPaymentRecord::STATUS_PAID)->count(),
            'paid' => SupplierPaymentRecord::where('payment_status', SupplierPaymentRecord::STATUS_PAID)->count(),
            'on_hold' => SupplierPaymentRecord::where('payment_status', SupplierPaymentRecord::STATUS_ON_HOLD)->count(),
            'total_pending_amount' => SupplierPaymentRecord::whereIn('payment_status', [SupplierPaymentRecord::STATUS_PENDING, SupplierPaymentRecord::STATUS_PROCESSING])->sum('net_payable'),
            'total_paid_amount' => SupplierPaymentRecord::where('payment_status', SupplierPaymentRecord::STATUS_PAID)->sum('net_payable'),
        ];

        // Get all traders for filter
        $traders = Trader::orderBy('organization_name')->orderBy('trader_name')->get();

        return view('admin.supplier-payments.index', compact('payments', 'stats', 'traders'));
    }

    /**
     * Display individual supplier payment record
     */
    public function show($id)
    {
        $payment = SupplierPaymentRecord::with([
            'order.buyer',
            'traderOrder.items.product',
            'trader.bankDetails',
            'approvedBy',
            'rejectedBy',
            'processedBy'
        ])->findOrFail($id);

        return view('admin.supplier-payments.show', compact('payment'));
    }

    /**
     * Approve payment request from supplier
     */
    public function approve(Request $request, $id)
    {
        $payment = SupplierPaymentRecord::findOrFail($id);

        // Validate
        if (!$payment->isPaymentRequested()) {
            return back()->with('error', 'Payment has not been requested by supplier');
        }

        if ($payment->isAdminApproved()) {
            return back()->with('error', 'Payment is already approved');
        }

        if ($payment->isPaid()) {
            return back()->with('error', 'Payment is already completed');
        }

        $validated = $request->validate([
            'approval_remarks' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            $admin = Auth::guard('admin')->user();
            $payment->approvePayment($admin->id, $validated['approval_remarks'] ?? null);

            DB::commit();

            Log::info("Supplier payment approved", [
                'payment_id' => $payment->id,
                'trader_id' => $payment->trader_id,
                'amount' => $payment->net_payable,
                'admin_id' => $admin->id,
            ]);

            // TODO: Send notification to supplier about approval
            // TODO: Send notification to accounts team

            return back()->with('success', 'Payment request approved successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Payment approval failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to approve payment. Please try again.');
        }
    }

    /**
     * Reject payment request from supplier
     */
    public function reject(Request $request, $id)
    {
        $payment = SupplierPaymentRecord::findOrFail($id);

        // Validate
        if (!$payment->isPaymentRequested()) {
            return back()->with('error', 'Payment has not been requested by supplier');
        }

        if ($payment->isPaid()) {
            return back()->with('error', 'Payment is already completed');
        }

        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            $admin = Auth::guard('admin')->user();
            $payment->rejectPayment($admin->id, $validated['rejection_reason']);

            DB::commit();

            Log::info("Supplier payment rejected", [
                'payment_id' => $payment->id,
                'trader_id' => $payment->trader_id,
                'reason' => $validated['rejection_reason'],
                'admin_id' => $admin->id,
            ]);

            // TODO: Send notification to supplier about rejection

            return back()->with('success', 'Payment request rejected');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Payment rejection failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to reject payment. Please try again.');
        }
    }

    /**
     * Mark payment as paid (release payment)
     */
    public function markAsPaid(Request $request, $id)
    {
        $payment = SupplierPaymentRecord::findOrFail($id);

        // Validate
        if (!$payment->isAdminApproved()) {
            return back()->with('error', 'Payment must be approved before marking as paid');
        }

        if ($payment->isPaid()) {
            return back()->with('error', 'Payment is already completed');
        }

        $validated = $request->validate([
            'payment_reference' => 'required|string|max:100',
            'utr_number' => 'nullable|string|max:50',
            'payment_method' => 'required|string|in:neft,rtgs,imps,upi,cheque,online',
            'payment_remarks' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            $admin = Auth::guard('admin')->user();

            $payment->update([
                'payment_reference' => $validated['payment_reference'],
                'utr_number' => $validated['utr_number'] ?? null,
                'payment_remarks' => $validated['payment_remarks'] ?? null,
            ]);

            $payment->markAsPaid(
                $admin->id,
                $validated['payment_reference'],
                $validated['payment_method']
            );

            DB::commit();

            Log::info("Supplier payment completed", [
                'payment_id' => $payment->id,
                'trader_id' => $payment->trader_id,
                'amount' => $payment->net_payable,
                'reference' => $validated['payment_reference'],
                'method' => $validated['payment_method'],
                'admin_id' => $admin->id,
            ]);

            // TODO: Send payment confirmation to supplier
            // TODO: Generate payment receipt PDF

            return back()->with('success', 'Payment marked as paid successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Mark payment as paid failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to process payment. Please try again.');
        }
    }

    /**
     * Put payment on hold
     */
    public function putOnHold(Request $request, $id)
    {
        $payment = SupplierPaymentRecord::findOrFail($id);

        // Validate
        if ($payment->isPaid()) {
            return back()->with('error', 'Cannot put completed payment on hold');
        }

        $validated = $request->validate([
            'hold_reason' => 'required|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            $payment->putOnHold($validated['hold_reason']);

            DB::commit();

            Log::info("Supplier payment put on hold", [
                'payment_id' => $payment->id,
                'trader_id' => $payment->trader_id,
                'reason' => $validated['hold_reason'],
                'admin_id' => Auth::id(),
            ]);

            // TODO: Send notification to supplier

            return back()->with('success', 'Payment put on hold');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Put payment on hold failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to put payment on hold. Please try again.');
        }
    }

    /**
     * Remove hold from payment
     */
    public function removeHold($id)
    {
        $payment = SupplierPaymentRecord::findOrFail($id);

        // Validate
        if ($payment->payment_status !== SupplierPaymentRecord::STATUS_ON_HOLD) {
            return back()->with('error', 'Payment is not on hold');
        }

        DB::beginTransaction();
        try {
            $payment->update([
                'payment_status' => $payment->isPaymentRequested()
                    ? SupplierPaymentRecord::STATUS_PROCESSING
                    : SupplierPaymentRecord::STATUS_PENDING,
                'hold_reason' => null,
            ]);

            DB::commit();

            Log::info("Hold removed from supplier payment", [
                'payment_id' => $payment->id,
                'trader_id' => $payment->trader_id,
                'admin_id' => Auth::id(),
            ]);

            // TODO: Send notification to supplier

            return back()->with('success', 'Hold removed from payment');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Remove hold failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to remove hold. Please try again.');
        }
    }

    /**
     * Bulk approve payments
     */
    public function bulkApprove(Request $request)
    {
        $validated = $request->validate([
            'payment_ids' => 'required|array',
            'payment_ids.*' => 'exists:supplier_payment_records,id',
            'bulk_remarks' => 'nullable|string|max:500',
        ]);

        $admin = Auth::guard('admin')->user();
        $approved = 0;
        $failed = 0;

        DB::beginTransaction();
        try {
            foreach ($validated['payment_ids'] as $paymentId) {
                $payment = SupplierPaymentRecord::find($paymentId);

                if ($payment && $payment->isPaymentRequested() && !$payment->isAdminApproved() && !$payment->isPaid()) {
                    $payment->approvePayment($admin->id, $validated['bulk_remarks'] ?? null);
                    $approved++;
                } else {
                    $failed++;
                }
            }

            DB::commit();

            Log::info("Bulk payment approval", [
                'approved' => $approved,
                'failed' => $failed,
                'admin_id' => $admin->id,
            ]);

            $message = "Approved {$approved} payment(s)";
            if ($failed > 0) {
                $message .= " ({$failed} skipped)";
            }

            return back()->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Bulk approval failed: ' . $e->getMessage());
            return back()->with('error', 'Bulk approval failed. Please try again.');
        }
    }
}
