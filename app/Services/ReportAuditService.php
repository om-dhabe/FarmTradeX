<?php

namespace App\Services;

use App\Models\ReportAuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportAuditService
{
    /**
     * Log report access
     */
    public function logAccess(
        string $reportType,
        string $action,
        Request $request,
        ?int $recordCount = null,
        ?string $exportFormat = null
    ): ?ReportAuditLog {
        // Check if audit logging is enabled
        if (!config('reports.enable_audit_logging', true)) {
            return null;
        }

        return ReportAuditLog::create([
            'admin_user_id' => Auth::guard('admin')->id(),
            'report_type' => $reportType,
            'action' => $action,
            'export_format' => $exportFormat,
            'filters' => $this->extractFilters($request),
            'record_count' => $recordCount,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'accessed_at' => now(),
        ]);
    }

    /**
     * Log report view
     */
    public function logView(string $reportType, Request $request, ?int $recordCount = null): ?ReportAuditLog
    {
        return $this->logAccess($reportType, 'view', $request, $recordCount);
    }

    /**
     * Log report export
     */
    public function logExport(
        string $reportType,
        Request $request,
        string $exportFormat,
        ?int $recordCount = null
    ): ?ReportAuditLog {
        return $this->logAccess($reportType, 'export', $request, $recordCount, $exportFormat);
    }

    /**
     * Log custom report generation
     */
    public function logGenerate(string $reportType, Request $request, ?int $recordCount = null): ?ReportAuditLog
    {
        return $this->logAccess($reportType, 'generate', $request, $recordCount);
    }

    /**
     * Extract relevant filters from request
     */
    protected function extractFilters(Request $request): array
    {
        $filters = [];
        
        // Common filter fields
        $filterFields = [
            'from_date',
            'to_date',
            'status',
            'search',
            'trader_id',
            'category_id',
            'subcategory_id',
            'product_id',
            'buyer_id',
            'seller_id',
            'payment_method',
            'payment_status',
            'order_status',
            'approval_status',
            'period',
            'group_by',
            'sort_by',
            'sort_order',
        ];

        foreach ($filterFields as $field) {
            if ($request->filled($field)) {
                $filters[$field] = $request->input($field);
            }
        }

        return $filters;
    }

    /**
     * Get audit logs for a specific report
     */
    public function getLogsForReport(string $reportType, int $limit = 50)
    {
        return ReportAuditLog::forReport($reportType)
            ->with('adminUser')
            ->orderBy('accessed_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get audit logs for a specific admin user
     */
    public function getLogsForAdmin(int $adminUserId, int $limit = 50)
    {
        return ReportAuditLog::byAdmin($adminUserId)
            ->with('adminUser')
            ->orderBy('accessed_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get recent audit logs
     */
    public function getRecentLogs(int $days = 30, int $limit = 100)
    {
        return ReportAuditLog::recent($days)
            ->with('adminUser')
            ->orderBy('accessed_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get audit statistics
     */
    public function getStatistics(int $days = 30): array
    {
        $logs = ReportAuditLog::recent($days)->get();

        return [
            'total_accesses' => $logs->count(),
            'unique_users' => $logs->pluck('admin_user_id')->unique()->count(),
            'total_exports' => $logs->where('action', 'export')->count(),
            'total_views' => $logs->where('action', 'view')->count(),
            'most_accessed_reports' => $logs->groupBy('report_type')
                ->map->count()
                ->sortDesc()
                ->take(10),
            'most_active_users' => $logs->groupBy('admin_user_id')
                ->map->count()
                ->sortDesc()
                ->take(10),
            'export_formats' => $logs->whereNotNull('export_format')
                ->groupBy('export_format')
                ->map->count(),
        ];
    }

    /**
     * Clean old audit logs
     */
    public function cleanOldLogs(?int $daysToKeep = null): int
    {
        $daysToKeep = $daysToKeep ?? config('reports.audit_log_retention_days', 90);
        return ReportAuditLog::where('accessed_at', '<', now()->subDays($daysToKeep))->delete();
    }
}
