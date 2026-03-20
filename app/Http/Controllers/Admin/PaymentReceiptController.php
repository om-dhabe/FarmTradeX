<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BuyerPaymentReceipt;
use App\Models\ProvisionalPO;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PaymentReceiptController extends Controller
{
    /**
     * Display listing of payment receipts pending verification
     */
    public function index(Request $request)
    {
        $query = BuyerPaymentReceipt::with(['provisionalPo', 'buyer', 'verifiedBy'])
            ->orderBy('submitted_at', 'desc');

        // Filter by status
        $status = $request->get('status');
        if ($status) {
            $query->where('verification_status', $status);
        } else {
            // Default: show pending verification
            $query->pending();
        }

        // Search by receipt number, PO number, or buyer
        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('receipt_number', 'like', "%{$search}%")
                    ->orWhere('reference_number', 'like', "%{$search}%")
                    ->orWhereHas('provisionalPo', function ($pq) use ($search) {
                        $pq->where('po_number', 'like', "%{$search}%");
                    })
                    ->orWhereHas('buyer', function ($bq) use ($search) {
                        $bq->where('business_name', 'like', "%{$search}%")
                            ->orWhere('name', 'like', "%{$search}%");
                    });
            });
        }

        $receipts = $query->paginate(20);

        // Get status counts for tabs
        $statusCounts = [
            'pending' => BuyerPaymentReceipt::pending()->count(),
            'verified' => BuyerPaymentReceipt::verified()->count(),
            'rejected' => BuyerPaymentReceipt::rejected()->count(),
        ];

        return view('admin.payments.receipts.index', compact('receipts', 'statusCounts', 'status'));
    }

    /**
     * Show single payment receipt for verification
     */
    public function show($id)
    {
        $receipt = BuyerPaymentReceipt::with([
            'provisionalPo.items.product.subCategory',
            'provisionalPo.items.trader',
            'buyer',
            'verifiedBy',
            'submittedBy'
        ])->findOrFail($id);

        $provisionalPO = $receipt->provisionalPo;

        return view('admin.payments.receipts.show', compact('receipt', 'provisionalPO'));
    }

    /**
     * Verify payment receipt and trigger order creation
     * This operation is IDEMPOTENT - safe to call multiple times
     */
    public function verify(Request $request, $id)
    {
        $request->validate([
            'verification_remarks' => 'nullable|string|max:1000',
        ]);

        $receipt = BuyerPaymentReceipt::with(['provisionalPo.order', 'order'])->findOrFail($id);

        // IDEMPOTENT: If already verified with order created, return success
        if ($receipt->isVerified() && $receipt->order_id) {
            return redirect()->route('admin.payments.receipts.index')
                ->with('success', "Payment already verified successfully! Order: {$receipt->order->order_number}");
        }

        // Check if already verified (but no order - should not happen, but handle it)
        if ($receipt->isVerified()) {
            return redirect()->route('admin.payments.receipts.show', $id)
                ->with('info', 'This payment has already been verified.');
        }

        // Check if receipt is in pending status (only then can verify)
        if (!$receipt->isPending()) {
            return redirect()->back()
                ->with('error', 'This payment receipt is not in pending status.');
        }

        $provisionalPO = $receipt->provisionalPo;

        // Check if PO is in valid state for payment verification
        // Allow if: STATUS_PAYMENT_SUBMITTED OR (STATUS_APPROVED_AWAITING_PAYMENT + receipt exists)
        // Also allow if already converted (idempotent operation)
        if (!$provisionalPO->isReadyForPaymentVerification() && !$provisionalPO->isConverted()) {
            $statusLabel = $provisionalPO->status_label ?? 'Unknown';
            return redirect()->back()
                ->with('error', "Provisional PO is not in a valid state for payment verification. Current status: {$statusLabel}");
        }

        DB::beginTransaction();

        try {
            $admin = Auth::guard('admin')->user();

            // Mark receipt as verified
            $receipt->markAsVerified($admin->id, $request->verification_remarks);

            // Check if order already exists (in case of retry)
            if ($provisionalPO->isConverted() && $provisionalPO->order_id) {
                $order = $provisionalPO->order;
                $receipt->update(['order_id' => $order->id]);

                DB::commit();

                return redirect()->route('admin.payments.receipts.index')
                    ->with('success', "Payment verified successfully! Order {$order->order_number} already created.");
            }

            // Ensure PO status is properly set to PAYMENT_SUBMITTED before marking verified
            // This handles cases where status wasn't updated correctly
            if (!$provisionalPO->isPaymentSubmitted()) {
                $provisionalPO->update([
                    'status' => ProvisionalPO::STATUS_PAYMENT_SUBMITTED,
                ]);
            }

            // Update provisional PO with verification details
            $provisionalPO->update([
                'status' => ProvisionalPO::STATUS_PAYMENT_VERIFIED,
                'payment_verified_by' => $admin->id,
                'payment_verified_at' => now(),
                'payment_verification_notes' => $request->verification_remarks,
            ]);

            // Auto-convert PO to order (Task #9)
            $order = $provisionalPO->convertToOrder();

            // Link receipt to order
            $receipt->update([
                'order_id' => $order->id,
            ]);

            // Update OrderPaymentSummary with commission details
            $orderSummary = \App\Models\OrderPaymentSummary::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'order_total' => $order->total_amount,
                    'total_received' => $receipt->received_amount,
                    'balance_due' => max(0, $order->total_amount - $receipt->received_amount),
                    'receipt_count' => 1,
                    'receivable_status' => $receipt->received_amount >= $order->total_amount ? 'paid' : 'partial',
                    'total_commission' => $receipt->commission_amount,
                    'total_payable' => $receipt->net_payable,
                ]
            );

            DB::commit();

            // Dispatch payment receipt issued event
            event(new \App\Events\PaymentReceiptIssued(
                $order,
                $order->buyer,
                [
                    'receipt_id' => $receipt->id,
                    'amount_received' => $receipt->received_amount,
                    'payment_reference' => $receipt->payment_reference_number,
                    'verified_at' => $receipt->verified_at,
                    'verified_by' => $admin->name,
                ]
            ));

            return redirect()->route('admin.payments.receipts.index')
                ->with('success', "Payment verified successfully! Order {$order->order_number} has been created.");
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Payment verification failed: ' . $e->getMessage(), [
                'receipt_id' => $id,
                'po_id' => $provisionalPO->id ?? null,
                'admin_id' => $admin->id ?? null,
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()
                ->with('error', 'Failed to verify payment. Please try again. Error: ' . $e->getMessage());
        }
    }

    /**
     * Reject payment receipt
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $receipt = BuyerPaymentReceipt::with('provisionalPo')->findOrFail($id);

        // Check if pending
        if (!$receipt->isPending()) {
            return redirect()->back()
                ->with('error', 'This payment receipt is not in pending status.');
        }

        DB::beginTransaction();

        try {
            $admin = Auth::guard('admin')->user();

            // Mark receipt as rejected
            $receipt->markAsRejected($admin->id, $request->rejection_reason);

            // Revert PO status to approved awaiting payment (buyer can resubmit)
            $receipt->provisionalPo->update([
                'status' => ProvisionalPO::STATUS_APPROVED_AWAITING_PAYMENT,
                'payment_proof_path' => null,
                'paid_amount' => null,
                'payment_reference_number' => null,
                'payment_notes' => null,
                'payment_submitted_at' => null,
            ]);

            DB::commit();

            // Dispatch payment failed event
            $order = $receipt->provisionalPo->order ?? $receipt->order;
            if ($order && $order->buyer) {
                event(new \App\Events\PaymentFailed(
                    $order,
                    $order->buyer,
                    $request->rejection_reason
                ));
            }

            return redirect()->route('admin.payments.receipts.index')
                ->with('success', 'Payment receipt rejected. Buyer has been notified to resubmit payment proof.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Payment rejection failed: ' . $e->getMessage(), [
                'receipt_id' => $id,
                'admin_id' => $admin->id ?? null,
            ]);

            return redirect()->back()
                ->with('error', 'Failed to reject payment. Please try again.');
        }
    }

    /**
     * Download payment proof document
     */
    public function downloadProof($id)
    {
        $receipt = BuyerPaymentReceipt::findOrFail($id);

        if (!$receipt->attachment_path) {
            return redirect()->back()
                ->with('error', 'Payment proof not found.');
        }

        $filePath = storage_path('app/public/' . $receipt->attachment_path);

        if (!file_exists($filePath)) {
            return redirect()->back()
                ->with('error', 'Payment proof file not found on server.');
        }

        return response()->download(
            $filePath,
            "Payment-Proof-{$receipt->receipt_number}." . pathinfo($receipt->attachment_path, PATHINFO_EXTENSION)
        );
    }
}
