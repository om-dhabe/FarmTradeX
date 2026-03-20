<?php

namespace App\Traits;

use App\Services\ReportAuditService;
use Illuminate\Http\Request;

trait LogsReportAccess
{
    /**
     * Log report view access
     */
    protected function logReportView(string $reportType, Request $request, ?int $recordCount = null): void
    {
        try {
            $auditService = app(ReportAuditService::class);
            $auditService->logView($reportType, $request, $recordCount);
        } catch (\Exception $e) {
            // Silently fail - audit logging should not break report functionality
            \Log::warning('Failed to log report access', [
                'report_type' => $reportType,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Log report export
     */
    protected function logReportExport(
        string $reportType,
        Request $request,
        string $format,
        ?int $recordCount = null
    ): void {
        try {
            $auditService = app(ReportAuditService::class);
            $auditService->logExport($reportType, $request, $format, $recordCount);
        } catch (\Exception $e) {
            \Log::warning('Failed to log report export', [
                'report_type' => $reportType,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Log custom report generation
     */
    protected function logReportGeneration(string $reportType, Request $request, ?int $recordCount = null): void
    {
        try {
            $auditService = app(ReportAuditService::class);
            $auditService->logGenerate($reportType, $request, $recordCount);
        } catch (\Exception $e) {
            \Log::warning('Failed to log report generation', [
                'report_type' => $reportType,
                'error' => $e->getMessage()
            ]);
        }
    }
}
