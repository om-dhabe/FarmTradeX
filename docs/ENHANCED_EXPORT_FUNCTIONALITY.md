# Enhanced Export Functionality

## Overview

The enhanced export functionality provides robust support for exporting large datasets with automatic chunking, queue processing, and multiple format support (CSV, Excel, PDF).

## Features

### 1. Multiple Format Support

- **CSV**: UTF-8 encoded with BOM for Excel compatibility
- **Excel**: Formatted with styling, headers, and metadata
- **PDF**: Landscape orientation with headers and footers

### 2. Automatic Chunking

The system automatically handles large datasets:

- **Small datasets (< 1,000 rows)**: Immediate export
- **Medium datasets (1,000 - 10,000 rows)**: Chunked export with progress
- **Large datasets (> 10,000 rows)**: Queued export with email notification
- **Maximum limit**: 50,000 rows (configurable)

### 3. Export Metadata

All exports include metadata:
- Report name and type
- Generation date and time
- Applied filters and date range
- Total record count

### 4. Queue Processing

For large exports (>10,000 rows):
- Export is queued in the background
- User receives immediate feedback
- Email notification when export is ready
- Download link expires after 24 hours

## Usage

### In Controllers

Use the base `ReportController::handleExport()` method:

```php
public function export(Request $request, string $format)
{
    $this->validateDateRange($request);
    
    // Build your query
    $query = Model::query()
        ->with(['relations'])
        ->orderBy('created_at', 'desc');
    
    // Apply filters
    $this->applyDateFilter($query, $request);
    $this->applyStatusFilter($query, $request);
    
    // Define headers
    $headers = ['Column 1', 'Column 2', 'Column 3'];
    
    // Additional metadata
    $metadata = [
        'Custom Field' => 'Custom Value',
    ];
    
    // Handle export with automatic chunking
    return $this->handleExport(
        $query,
        $request,
        'report_name',
        $headers,
        $metadata
    );
}
```

### In Views

Use the export buttons component:

```blade
@include('admin.reports.partials.export-buttons', [
    'exportRoute' => route('admin.reports.your-report.export'),
    'formats' => ['csv', 'excel', 'pdf'], // Optional, defaults to all
    'label' => 'Export', // Optional
    'size' => 'md', // Optional: sm, md, lg
    'align' => 'right' // Optional: left, center, right
])
```

### Direct ExportService Usage

For custom exports:

```php
use App\Services\ExportService;

$exportService = app(ExportService::class);

// Small dataset - immediate export
$data = collect([...]);
$path = $exportService->export(
    $data,
    'csv',
    'filename',
    ['Header 1', 'Header 2'],
    ['Metadata Key' => 'Value']
);

// Large dataset - chunked export
$query = Model::query();
$path = $exportService->exportLargeDataset(
    $query,
    'excel',
    'filename',
    ['Header 1', 'Header 2'],
    ['Metadata Key' => 'Value'],
    1000 // chunk size
);
```

## Configuration

Edit `config/reports.php`:

```php
return [
    'cache_ttl' => 600, // 10 minutes
    'export_chunk_size' => 1000, // Rows per chunk
    'export_max_rows' => 50000, // Maximum exportable rows
    'export_storage_path' => 'exports/reports',
    'export_retention_hours' => 24, // Auto-delete after 24 hours
];
```

## Queue Configuration

Ensure your queue is configured and running:

```bash
# Start queue worker
php artisan queue:work

# Or use supervisor for production
```

## Export Job

The `ExportReportJob` handles large exports:

- Processes export in background
- Sends email notification on completion
- Logs all export activities
- Handles failures gracefully
- Retries up to 3 times

## File Cleanup

Old exports are automatically cleaned up. You can also manually trigger cleanup:

```php
$exportService = app(ExportService::class);
$deleted = $exportService->cleanupOldExports();
```

Or schedule it in `app/Console/Kernel.php`:

```php
$schedule->call(function () {
    app(ExportService::class)->cleanupOldExports();
})->daily();
```

## Error Handling

The system handles various error scenarios:

- **Dataset too large**: User-friendly error message with suggestion
- **Invalid format**: Validation error
- **Export failure**: Logged with full trace
- **Queue failure**: Email notification to user

## Performance Considerations

### Database Optimization

Ensure proper indexes on filtered columns:
```sql
CREATE INDEX idx_created_at ON table_name(created_at);
CREATE INDEX idx_status ON table_name(status);
```

### Memory Management

- Chunking prevents memory exhaustion
- Streaming for CSV exports
- Generator-based processing

### Caching

Report data is cached for 10 minutes to improve performance for repeated exports.

## Security

- All exports require authentication
- Admin middleware protection
- Audit logging for sensitive reports
- Automatic file cleanup after 24 hours
- Secure download URLs

## Testing

Test the export functionality:

```bash
# Test small export
curl "http://localhost/admin/reports/shipments/export?format=csv"

# Test with filters
curl "http://localhost/admin/reports/shipments/export?format=excel&from_date=2024-01-01&to_date=2024-12-31"

# Test large dataset (will be queued)
# Ensure queue worker is running
php artisan queue:work
```

## Troubleshooting

### Export not downloading

- Check storage permissions: `storage/app/exports/reports`
- Verify queue is running for large exports
- Check logs: `storage/logs/laravel.log`

### Memory errors

- Reduce `export_chunk_size` in config
- Increase PHP memory limit
- Use queue for smaller datasets

### Queue not processing

- Start queue worker: `php artisan queue:work`
- Check queue configuration in `.env`
- Verify database queue table exists

## Future Enhancements

- [ ] Real-time progress tracking
- [ ] Email notifications with download links
- [ ] Scheduled exports
- [ ] Custom export templates
- [ ] Export history and management
- [ ] Compression for large files
- [ ] Cloud storage integration (S3, etc.)
