<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyMaster;
use App\Models\ProvisionalPO;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AdminProvisionalPOController extends Controller
{
    /**
     * Display listing of provisional POs pending approval
     */
    public function index(Request $request)
    {
        $query = ProvisionalPO::with(['buyer', 'items'])->orderBy('created_at', 'desc');

        // Filter by status - map string status to integer constants
        $status = $request->get('status');
        $statusMap = [
            'pending' => ProvisionalPO::STATUS_PENDING_ADMIN_APPROVAL,
            'approved' => ProvisionalPO::STATUS_APPROVED_AWAITING_PAYMENT,
            'payment_submitted' => ProvisionalPO::STATUS_PAYMENT_SUBMITTED,
            'payment_verified' => ProvisionalPO::STATUS_PAYMENT_VERIFIED,
            'converted' => ProvisionalPO::STATUS_CONVERTED_TO_ORDER,
            'rejected' => ProvisionalPO::STATUS_REJECTED,
            'cancelled' => ProvisionalPO::STATUS_CANCELLED,
            'expired' => ProvisionalPO::STATUS_EXPIRED,
        ];

        if ($status && isset($statusMap[$status])) {
            $query->where('status', $statusMap[$status]);
        } elseif ($status && is_numeric($status)) {
            // Allow direct integer status for API/programmatic access
            $query->where('status', (int) $status);
        } else {
            // Default: show pending approval
            $query->where('status', ProvisionalPO::STATUS_PENDING_ADMIN_APPROVAL);
        }

        // Search by PO number or buyer
        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('po_number', 'like', "%{$search}%")
                    ->orWhereHas('buyer', function ($bq) use ($search) {
                        $bq->where('business_name', 'like', "%{$search}%")
                            ->orWhere('name', 'like', "%{$search}%");
                    });
            });
        }

        $provisionalPOs = $query->paginate(20);

        // Get status counts for tabs
        $statusCounts = [
            'pending' => ProvisionalPO::where('status', ProvisionalPO::STATUS_PENDING_ADMIN_APPROVAL)->count(),
            'approved' => ProvisionalPO::where('status', ProvisionalPO::STATUS_APPROVED_AWAITING_PAYMENT)->count(),
            'payment_submitted' => ProvisionalPO::where('status', ProvisionalPO::STATUS_PAYMENT_SUBMITTED)->count(),
            'rejected' => ProvisionalPO::where('status', ProvisionalPO::STATUS_REJECTED)->count(),
        ];

        return view('admin.provisional-pos.index', compact('provisionalPOs', 'statusCounts', 'status'));
    }

    /**
     * Show single provisional PO details for approval
     */
    public function show($id)
    {
        $provisionalPO = ProvisionalPO::with([
            'buyer',
            'items.trader',
            'items.product.subCategory',
            'items.inventory',
            'adminApprovedBy',
            'adminRejectedBy'
        ])->findOrFail($id);

        $itemsByTrader = $provisionalPO->itemsByTrader();
        $company = CompanyMaster::getInstance();

        // Calculate commission breakdown
        $commissionBreakdown = [];
        $totalCommission = 0;

        foreach ($provisionalPO->items as $item) {
            $subcategory = $item->product->subCategory ?? null;
            $commissionRate = $subcategory->our_margin ?? 0;
            $itemCommission = ($item->total * $commissionRate) / 100;
            $totalCommission += $itemCommission;

            $commissionBreakdown[] = [
                'product_name' => $item->product_name,
                'amount' => $item->total,
                'rate' => $commissionRate,
                'commission' => round($itemCommission, 2),
            ];
        }

        return view('admin.provisional-pos.show', compact(
            'provisionalPO',
            'itemsByTrader',
            'company',
            'commissionBreakdown',
            'totalCommission'
        ));
    }

    /**
     * Approve provisional PO and trigger payment request
     */
    public function approve(Request $request, $id)
    {
        $request->validate([
            'approval_notes' => 'nullable|string|max:1000',
        ]);

        $provisionalPO = ProvisionalPO::findOrFail($id);

        // Check if already approved or not in pending status
        if (!$provisionalPO->isPendingApproval()) {
            return redirect()->back()
                ->with('error', 'This PO is not in pending approval status.');
        }

        DB::beginTransaction();

        try {
            $admin = Auth::guard('admin')->user();

            // Update PO status to approved
            $provisionalPO->update([
                'status' => ProvisionalPO::STATUS_APPROVED_AWAITING_PAYMENT,
                'admin_approved_by' => $admin->id,
                'admin_approved_at' => now(),
                'admin_approval_notes' => $request->approval_notes,
            ]);

            DB::commit();

            // Clear pending approvals cache
            \Illuminate\Support\Facades\Cache::forget('pending_order_approvals');

            // TODO: Send email to buyer with payment request and company bank details

            return redirect()->route('admin.provisional-pos.index')
                ->with('success', "PO {$provisionalPO->po_number} approved successfully. Buyer has been notified to submit payment.");
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('PO approval failed: ' . $e->getMessage(), [
                'po_id' => $id,
                'admin_id' => $admin->id ?? null,
            ]);

            return redirect()->back()
                ->with('error', 'Failed to approve PO. Please try again.');
        }
    }

    /**
     * Reject provisional PO
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $provisionalPO = ProvisionalPO::findOrFail($id);

        // Check if in pending status
        if (!$provisionalPO->isPendingApproval()) {
            return redirect()->back()
                ->with('error', 'This PO is not in pending approval status.');
        }

        DB::beginTransaction();

        try {
            $admin = Auth::guard('admin')->user();

            // Update PO status to rejected
            $provisionalPO->update([
                'status' => ProvisionalPO::STATUS_REJECTED,
                'admin_rejected_by' => $admin->id,
                'admin_rejected_at' => now(),
                'admin_rejection_reason' => $request->rejection_reason,
            ]);

            DB::commit();

            // TODO: Send email to buyer with rejection reason

            return redirect()->route('admin.provisional-pos.index')
                ->with('success', "PO {$provisionalPO->po_number} rejected. Buyer has been notified.");
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('PO rejection failed: ' . $e->getMessage(), [
                'po_id' => $id,
                'admin_id' => $admin->id ?? null,
            ]);

            return redirect()->back()
                ->with('error', 'Failed to reject PO. Please try again.');
        }
    }

    /**
     * Download provisional PO PDF
     */
    public function downloadPdf($id)
    {
        $provisionalPO = ProvisionalPO::findOrFail($id);

        if (!$provisionalPO->pdf_path || !file_exists($provisionalPO->pdf_full_path)) {
            return redirect()->back()
                ->with('error', 'PDF file not found.');
        }

        return response()->download(
            $provisionalPO->pdf_full_path,
            $provisionalPO->pdf_filename ?? "PO-{$provisionalPO->po_number}.pdf"
        );
    }
}
