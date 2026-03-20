<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Trader;
use App\Models\TraderDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Notifications\TraderApprovalNotification;

class TraderApprovalController extends Controller
{
    /**
     * Display pending traders awaiting approval
     */
    public function index(Request $request)
    {
        $query = Trader::with(['country', 'state', 'city', 'bankDetails', 'statutoryDetails', 'documents'])
            ->byProfileStatus(Trader::PROFILE_UNDER_REVIEW);

        // Apply filters
        if ($request->filled('user_type')) {
            $query->where('user_type', $request->user_type);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('trader_name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%")
                    ->orWhere('mobile_no', 'LIKE', "%{$search}%")
                    ->orWhere('trader_id', 'LIKE', "%{$search}%")
                    ->orWhere('organization_name', 'LIKE', "%{$search}%")
                    ->orWhere('gst_number', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $pendingTraders = $query->latest()->paginate(15)->withQueryString();

        // Get counts for dashboard
        $counts = [
            'pending' => Trader::byProfileStatus(Trader::PROFILE_UNDER_REVIEW)->count(),
            'approved' => Trader::where('is_approved', true)->count(),
            'rejected' => Trader::byProfileStatus(Trader::PROFILE_REJECTED)->where('is_approved', false)->count(),
        ];

        return view('admin.approvals.traders.index', compact('pendingTraders', 'counts'));
    }

    /**
     * Display approved traders
     */
    public function approved(Request $request)
    {
        $query = Trader::with(['country', 'state', 'city', 'approvedBy'])
            ->byProfileStatus(Trader::PROFILE_APPROVED);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('trader_name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%")
                    ->orWhere('trader_id', 'LIKE', "%{$search}%");
            });
        }

        $approvedTraders = $query->latest('approved_at')->paginate(15)->withQueryString();

        return view('admin.approvals.traders.approved', compact('approvedTraders'));
    }

    /**
     * Display rejected traders
     */
    public function rejected(Request $request)
    {
        $query = Trader::with(['country', 'state', 'city'])
            ->byProfileStatus(Trader::PROFILE_REJECTED)
            ->where('is_approved', false);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('trader_name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%")
                    ->orWhere('trader_id', 'LIKE', "%{$search}%");
            });
        }

        $rejectedTraders = $query->latest()->paginate(15)->withQueryString();

        return view('admin.approvals.traders.rejected', compact('rejectedTraders'));
    }

    /**
     * Show trader details for approval
     */
    public function show(Trader $trader)
    {
        $trader->load([
            'country',
            'state',
            'city',
            'bankDetails',
            'statutoryDetails',
            'documents.verifiedBy',
            'approvedBy'
        ]);

        // Get documents grouped by type
        $documents = [
            'pan_card' => $trader->documents()->where('document_type', TraderDocument::DOC_PAN_CARD)->where('is_active', true)->first(),
            'gst_certificate' => $trader->documents()->where('document_type', TraderDocument::DOC_GST_CERTIFICATE)->where('is_active', true)->first(),
            'aadhaar_card' => $trader->documents()->where('document_type', TraderDocument::DOC_AADHAAR_CARD)->where('is_active', true)->first(),
            'cancelled_cheque' => $trader->documents()->where('document_type', TraderDocument::DOC_CANCELLED_CHEQUE)->where('is_active', true)->first(),
            'others' => $trader->documents()->whereNotIn('document_type', [
                TraderDocument::DOC_PAN_CARD,
                TraderDocument::DOC_GST_CERTIFICATE,
                TraderDocument::DOC_AADHAAR_CARD,
                TraderDocument::DOC_CANCELLED_CHEQUE,
            ])->where('is_active', true)->get(),
        ];

        return view('admin.approvals.traders.show', compact('trader', 'documents'));
    }

    /**
     * Approve trader with document verification
     */
    public function approve(Request $request, Trader $trader)
    {
        $request->validate([
            'bank_verified' => 'boolean',
            'pan_verified' => 'boolean',
            'gst_verified' => 'boolean',
            'aadhaar_verified' => 'boolean',
            'cheque_verified' => 'boolean',
            'admin_remarks' => 'nullable|string|max:1000',
        ]);

        try {
            DB::beginTransaction();

            $adminId = Auth::guard('admin')->id();
            $allVerified = true;
            $verificationErrors = [];

            // Verify Bank Details (align with model fields)
            if (!$trader->bankDetails) {
                $allVerified = false;
                $verificationErrors[] = 'Bank details not found';
            } elseif ($request->boolean('bank_verified')) {
                $trader->bankDetails->verify($adminId);
            } else {
                $allVerified = false;
                $verificationErrors[] = 'Bank account not verified';
            }

            // Verify PAN Document
            $panDoc = $trader->documents()->byType(TraderDocument::DOC_PAN_CARD)->first();
            if (!$panDoc) {
                $allVerified = false;
                $verificationErrors[] = 'PAN card document not found';
            } elseif ($request->boolean('pan_verified')) {
                $panDoc->verify($adminId, 'PAN card verified');
            } else {
                $allVerified = false;
                $verificationErrors[] = 'PAN card not verified';
            }

            // Verify GST Document (only if not TYPE_NON_GST)
            if ($trader->requiresGstVerification()) {
                $gstDoc = $trader->documents()->byType(TraderDocument::DOC_GST_CERTIFICATE)->first();
                if (!$gstDoc) {
                    $allVerified = false;
                    $verificationErrors[] = 'GST certificate document not found';
                } elseif ($request->boolean('gst_verified')) {
                    $gstDoc->verify($adminId, 'GST certificate verified');

                    // Also verify statutory details GST
                    if ($trader->statutoryDetails) {
                        $trader->statutoryDetails->verify($adminId);
                    }
                } else {
                    $allVerified = false;
                    $verificationErrors[] = 'GST certificate not verified';
                }
            }

            // Verify Aadhaar Document
            $aadhaarDoc = $trader->documents()->byType(TraderDocument::DOC_AADHAAR_CARD)->first();
            if ($request->boolean('aadhaar_verified')) {
                if ($aadhaarDoc) {
                    $aadhaarDoc->verify($adminId, 'Aadhaar card verified');
                }
            }

            // Verify Cancelled Cheque Document
            $chequeDoc = $trader->documents()->byType(TraderDocument::DOC_CANCELLED_CHEQUE)->first();
            if (!$chequeDoc) {
                $allVerified = false;
                $verificationErrors[] = 'Cancelled cheque document not found';
            } elseif ($request->boolean('cheque_verified')) {
                $chequeDoc->verify($adminId, 'Cancelled cheque verified');
            } else {
                $allVerified = false;
                $verificationErrors[] = 'Cancelled cheque not verified';
            }

            // Update trader status - approve regardless of verification status
            $trader->profile_status = Trader::PROFILE_APPROVED;
            $trader->is_approved = true;
            $trader->approved_by = $adminId;
            $trader->approved_at = now();
            $trader->user_verified_at = now();
            $trader->status_remark = $request->admin_remarks ?? 'Approved by admin';
            $trader->save();

            DB::commit();

            // Send approval email notification
            $trader->notify(new TraderApprovalNotification($trader, 'approved'));

            Log::info('Trader approved successfully', [
                'trader_id' => $trader->id,
                'trader_name' => $trader->trader_name,
                'is_approved' => $trader->is_approved,
                'profile_status' => $trader->profile_status,
                'redirect_to' => 'admin.traders.index'
            ]);

            return redirect()->route('admin.traders.index')
                ->with('success', "Trader {$trader->trader_name} has been approved successfully!");
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Trader approval failed: ' . $e->getMessage(), [
                'trader_id' => $trader->id,
                'exception' => $e,
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()
                ->with('error', 'Failed to approve trader: ' . $e->getMessage());
        }
    }

    /**
     * Reject trader with reason
     */
    public function reject(Request $request, Trader $trader)
    {
        $request->validate([
            'rejection_reason' => 'required|string|min:10|max:1000',
        ]);

        try {
            DB::beginTransaction();

            $trader->profile_status = Trader::PROFILE_REJECTED;
            $trader->is_approved = false;
            $trader->status_remark = $request->rejection_reason;
            $trader->save();

            // Mark bank details as rejected
            if ($trader->bankDetails) {
                // Mark as not verified
                $trader->bankDetails->account_verified = false;
                $trader->bankDetails->save();
            }

            // Mark statutory details as rejected
            if ($trader->statutoryDetails) {
                $trader->statutoryDetails->reject($request->rejection_reason, Auth::guard('admin')->id());
            }

            DB::commit();

            // Send rejection email notification
            $trader->notify(new TraderApprovalNotification($trader, 'rejected', $request->rejection_reason));

            return redirect()->route('admin.approvals.traders.index')
                ->with('success', "Trader {$trader->trader_name} has been rejected.");
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Trader rejection failed: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Failed to reject trader. Please try again.');
        }
    }

    /**
     * Verify individual document
     */
    public function verifyDocument(Request $request, TraderDocument $document)
    {
        $request->validate([
            'action' => 'required|in:verify,reject',
            'remarks' => 'nullable|string|max:500',
        ]);

        try {
            $adminId = Auth::guard('admin')->id();

            if ($request->action === 'verify') {
                $document->verify($adminId, $request->remarks);
                $message = 'Document verified successfully.';
            } else {
                $document->reject($request->remarks ?? 'Document rejected', $adminId);
                $message = 'Document rejected.';
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'document' => $document->fresh(),
            ]);
        } catch (\Exception $e) {
            Log::error('Document verification failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to verify document.',
            ], 500);
        }
    }

    /**
     * Bulk approve traders
     */
    public function bulkApprove(Request $request)
    {
        $request->validate([
            'trader_ids' => 'required|array',
            'trader_ids.*' => 'exists:traders,id',
        ]);

        try {
            $adminId = Auth::guard('admin')->id();
            $count = 0;

            foreach ($request->trader_ids as $traderId) {
                $trader = Trader::find($traderId);

                if ($trader && $trader->profile_status == Trader::PROFILE_UNDER_REVIEW) {
                    $trader->update([
                        'profile_status' => Trader::PROFILE_APPROVED,
                        'is_approved' => true,
                        'approved_by' => $adminId,
                        'approved_at' => now(),
                        'user_verified_at' => now(),
                    ]);
                    $count++;
                }
            }

            return redirect()->back()
                ->with('success', "{$count} traders approved successfully.");
        } catch (\Exception $e) {
            Log::error('Bulk approval failed: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Failed to approve traders. Please try again.');
        }
    }

    /**
     * Disable a trader (soft-suspend)
     */
    public function disable(Trader $trader)
    {
        try {
            $trader->is_active = false;
            $trader->save();
            // Send disable notification
            $trader->notify(new TraderApprovalNotification($trader, 'disabled'));
            return redirect()->back()->with('success', 'Trader disabled successfully.');
        } catch (\Exception $e) {
            Log::error('Disable trader failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to disable trader.');
        }
    }

    /**
     * Impersonate as a trader (admin logs in as trader)
     */
    public function impersonate(Trader $trader)
    {
        try {
            // Store admin id to session to allow revert
            session(['impersonator_admin_id' => Auth::guard('admin')->id()]);
            // Login as trader
            Auth::guard('web')->login($trader);
            return redirect('/')->with('info', 'You are now logged in as trader ' . $trader->trader_name);
        } catch (\Exception $e) {
            Log::error('Impersonation failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to login as trader.');
        }
    }

    /**
     * Stop impersonation and return to admin session
     */
    public function stopImpersonation()
    {
        try {
            $adminId = session('impersonator_admin_id');
            if ($adminId) {
                Auth::guard('web')->logout();
                session()->forget('impersonator_admin_id');
                Auth::guard('admin')->loginUsingId($adminId);
                return redirect()->route('admin.dashboard')->with('success', 'Returned to admin session.');
            }
            return redirect()->route('admin.dashboard');
        } catch (\Exception $e) {
            Log::error('Stop impersonation failed: ' . $e->getMessage());
            return redirect()->route('admin.dashboard')->with('error', 'Failed to return to admin session.');
        }
    }

    /**
     * View document securely
     */
    public function viewDocument(TraderDocument $document)
    {
        // Check if admin has permission to view this document
        // The document belongs to a trader, so admin should be able to view it

        if (!$document->file_path || !Storage::disk('public')->exists($document->file_path)) {
            abort(404, 'Document not found');
        }

        $path = Storage::disk('public')->path($document->file_path);
        $fileName = $document->file_name ?: 'document.' . pathinfo($path, PATHINFO_EXTENSION);

        return response()->file($path, [
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
            'Content-Type' => mime_content_type($path),
        ]);
    }
}
