<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\LogsReportAccess;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

class ReportController extends Controller
{
    use LogsReportAccess;
    /**
     * Apply date range filter to query
     */
    protected function applyDateFilter(Builder $query, Request $request, string $column = 'created_at'): Builder
    {
        if ($request->filled('from_date')) {
            $query->whereDate($column, '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate($column, '<=', $request->to_date);
        }

        return $query;
    }

    /**
     * Apply status filter to query
     */
    protected function applyStatusFilter(Builder $query, Request $request, string $field = 'status'): Builder
    {
        if ($request->filled('status')) {
            $query->where($field, $request->status);
        }

        return $query;
    }

    /**
     * Apply search filter across multiple fields
     */
    protected function applySearchFilter(Builder $query, Request $request, array $fields): Builder
    {
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search, $fields) {
                foreach ($fields as $field) {
                    if (str_contains($field, '.')) {
                        // Handle relationship fields
                        [$relation, $column] = explode('.', $field);
                        $q->orWhereHas($relation, function ($subQuery) use ($column, $search) {
                            $subQuery->where($column, 'LIKE', "%{$search}%");
                        });
                    } else {
                        $q->orWhere($field, 'LIKE', "%{$search}%");
                    }
                }
            });
        }

        return $query;
    }

    /**
     * Get paginated results
     */
    protected function getPaginatedResults(Builder $query, int $perPage = 20)
    {
        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Format currency value
     */
    protected function formatCurrency(float $value): string
    {
        return config('reports.currency_symbol') . number_format($value, config('reports.decimal_places'));
    }

    /**
     * Calculate percentage
     */
    protected function calculatePercentage(float $value, float $total): float
    {
        if ($total == 0) {
            return 0;
        }
        return round(($value / $total) * 100, 2);
    }

    /**
     * Calculate growth percentage
     */
    protected function calculateGrowth(float $current, float $previous): float
    {
        if ($previous == 0) {
            return $current > 0 ? 100 : 0;
        }
        return round((($current - $previous) / $previous) * 100, 2);
    }

    /**
     * Get date range label
     */
    protected function getDateRangeLabel(Request $request): string
    {
        if ($request->filled('from_date') && $request->filled('to_date')) {
            return date('d M Y', strtotime($request->from_date)) . ' - ' . date('d M Y', strtotime($request->to_date));
        }

        if ($request->filled('from_date')) {
            return 'From ' . date('d M Y', strtotime($request->from_date));
        }

        if ($request->filled('to_date')) {
            return 'Until ' . date('d M Y', strtotime($request->to_date));
        }

        return 'All Time';
    }

    /**
     * Validate date range
     */
    protected function validateDateRange(Request $request): void
    {
        $request->validate([
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date|after_or_equal:from_date',
        ], [
            'to_date.after_or_equal' => 'End date must be after or equal to start date.',
        ]);
    }

    /**
     * Handle export with automatic chunking for large datasets
     */
    protected function handleExport(
        $query,
        Request $request,
        string $reportName,
        array $headers = [],
        array $additionalMetadata = []
    ) {
        $format = $request->get('format', 'csv');
        $exportService = app(\App\Services\ExportService::class);
        
        // Generate filename
        $filename = $exportService->generateFilename($reportName);
        
        // Prepare metadata
        $metadata = array_merge([
            'Report Type' => ucwords(str_replace('_', ' ', $reportName)),
            'Generated On' => now()->format('d-m-Y H:i:s'),
            'Date Range' => $this->getDateRangeLabel($request),
            'Filters Applied' => $this->getAppliedFilters($request),
        ], $additionalMetadata);
        
        try {
            // Count total rows
            $totalRows = is_object($query) && method_exists($query, 'count') ? $query->count() : 0;
            $maxRows = config('reports.export_max_rows', 50000);
            $queueThreshold = 10000;
            
            // Check if dataset is too large
            if ($totalRows > $maxRows) {
                return back()->with('error', "Dataset too large ({$totalRows} rows). Maximum {$maxRows} rows allowed. Please narrow your filters.");
            }
            
            // For very large datasets (>10,000 rows), queue the export
            if ($totalRows > $queueThreshold) {
                \App\Jobs\ExportReportJob::dispatch(
                    $query,
                    $format,
                    $filename,
                    $headers,
                    $metadata,
                    auth()->user()->email ?? 'admin@example.com',
                    $reportName
                );
                
                return back()->with('success', "Export queued! You will receive an email with the download link when it's ready. (Processing {$totalRows} rows)");
            }
            
            // For smaller datasets, export immediately
            if ($totalRows > 1000) {
                // Use chunked export
                $path = $exportService->exportLargeDataset(
                    $query,
                    $format,
                    $filename,
                    $headers,
                    $metadata
                );
            } else {
                // Use regular export
                $data = is_object($query) && method_exists($query, 'get') ? $query->get() : collect($query);
                $path = $exportService->export($data, $format, $filename, $headers, $metadata);
            }
            
            // Return file download
            return response()->download(storage_path('app/' . $path))->deleteFileAfterSend(false);
            
        } catch (\Exception $e) {
            \Log::error("Export failed for {$reportName}", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return back()->with('error', 'Export failed: ' . $e->getMessage());
        }
    }

    /**
     * Get applied filters as string
     */
    protected function getAppliedFilters(Request $request): string
    {
        $filters = [];
        
        if ($request->filled('status')) {
            $filters[] = 'Status: ' . $request->status;
        }
        
        if ($request->filled('search')) {
            $filters[] = 'Search: ' . $request->search;
        }
        
        if ($request->filled('trader_id')) {
            $filters[] = 'Trader ID: ' . $request->trader_id;
        }
        
        if ($request->filled('category_id')) {
            $filters[] = 'Category ID: ' . $request->category_id;
        }
        
        return empty($filters) ? 'None' : implode(', ', $filters);
    }
}
