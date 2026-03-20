<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ReportAuditService;
use App\Models\ReportAuditLog;
use Illuminate\Http\Request;

class ReportAuditController extends Controller
{
    protected ReportAuditService $auditService;

    public function __construct(ReportAuditService $auditService)
    {
        $this->auditService = $auditService;
    }

    /**
     * Display audit logs
     */
    public function index(Request $request)
    {
        $query = ReportAuditLog::with('adminUser')
            ->orderBy('accessed_at', 'desc');

        // Apply filters
        if ($request->filled('report_type')) {
            $query->where('report_type', $request->report_type);
        }

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('admin_user_id')) {
            $query->where('admin_user_id', $request->admin_user_id);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('accessed_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('accessed_at', '<=', $request->to_date);
        }

        $logs = $query->paginate(50)->withQueryString();

        // Get statistics
        $days = $request->get('stats_days', 30);
        $statistics = $this->auditService->getStatistics($days);

        // Get unique report types for filter
        $reportTypes = ReportAuditLog::select('report_type')
            ->distinct()
            ->orderBy('report_type')
            ->pluck('report_type');

        return view('admin.reports.audit-logs', compact(
            'logs',
            'statistics',
            'reportTypes'
        ));
    }

    /**
     * Get audit statistics as JSON
     */
    public function statistics(Request $request)
    {
        $days = $request->get('days', 30);
        $statistics = $this->auditService->getStatistics($days);

        return response()->json($statistics);
    }
}
