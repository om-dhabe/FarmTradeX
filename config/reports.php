<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Reports Cache TTL
    |--------------------------------------------------------------------------
    |
    | The time-to-live (in seconds) for cached report data.
    | Default: 600 seconds (10 minutes)
    |
    */
    'cache_ttl' => env('REPORTS_CACHE_TTL', 600),

    /*
    |--------------------------------------------------------------------------
    | Export Chunk Size
    |--------------------------------------------------------------------------
    |
    | Number of rows to process at a time during export operations.
    | Default: 1000 rows
    |
    */
    'export_chunk_size' => env('REPORTS_EXPORT_CHUNK', 1000),

    /*
    |--------------------------------------------------------------------------
    | Export Maximum Rows
    |--------------------------------------------------------------------------
    |
    | Maximum number of rows allowed in a single export.
    | Default: 50000 rows
    |
    */
    'export_max_rows' => env('REPORTS_EXPORT_MAX', 50000),

    /*
    |--------------------------------------------------------------------------
    | Export Storage Path
    |--------------------------------------------------------------------------
    |
    | Path where exported files will be temporarily stored.
    |
    */
    'export_storage_path' => 'exports/reports',

    /*
    |--------------------------------------------------------------------------
    | Export Retention Hours
    |--------------------------------------------------------------------------
    |
    | Number of hours to keep exported files before auto-deletion.
    | Default: 24 hours
    |
    */
    'export_retention_hours' => 24,

    /*
    |--------------------------------------------------------------------------
    | Date Format
    |--------------------------------------------------------------------------
    |
    | Default date format for reports.
    |
    */
    'date_format' => 'd-m-Y',

    /*
    |--------------------------------------------------------------------------
    | DateTime Format
    |--------------------------------------------------------------------------
    |
    | Default datetime format for reports.
    |
    */
    'datetime_format' => 'd-m-Y H:i:s',

    /*
    |--------------------------------------------------------------------------
    | Currency Symbol
    |--------------------------------------------------------------------------
    |
    | Currency symbol to use in financial reports.
    |
    */
    'currency_symbol' => '₹',

    /*
    |--------------------------------------------------------------------------
    | Decimal Places
    |--------------------------------------------------------------------------
    |
    | Number of decimal places for monetary values.
    |
    */
    'decimal_places' => 2,

    /*
    |--------------------------------------------------------------------------
    | Chart Colors
    |--------------------------------------------------------------------------
    |
    | Color scheme for charts and visualizations.
    |
    */
    'chart_colors' => [
        'primary' => '#3B82F6',
        'success' => '#10B981',
        'warning' => '#F59E0B',
        'danger' => '#EF4444',
        'info' => '#06B6D4',
        'secondary' => '#6B7280',
    ],

    /*
    |--------------------------------------------------------------------------
    | Performance Score Weights
    |--------------------------------------------------------------------------
    |
    | Weights for calculating seller performance scores.
    |
    */
    'performance_weights' => [
        'fulfillment_rate' => 0.40,
        'delivery_time' => 0.30,
        'sales_volume' => 0.20,
        'cancellation_rate' => 0.10,
    ],

    /*
    |--------------------------------------------------------------------------
    | Audit Log Retention Days
    |--------------------------------------------------------------------------
    |
    | Number of days to keep audit logs before auto-deletion.
    | Default: 90 days
    |
    */
    'audit_log_retention_days' => env('REPORTS_AUDIT_RETENTION_DAYS', 90),

    /*
    |--------------------------------------------------------------------------
    | Enable Audit Logging
    |--------------------------------------------------------------------------
    |
    | Enable or disable audit logging for report access.
    | Default: true
    |
    */
    'enable_audit_logging' => env('REPORTS_ENABLE_AUDIT', true),
];
