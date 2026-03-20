@extends('admin.layouts.app')

@section('title', 'Report Audit Logs')

@section('content')
<div class="container-fluid">
    <!-- Breadcrumbs -->
    @include('admin.reports.partials.breadcrumbs', ['title' => 'Audit Logs'])

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted">Total Accesses</h6>
                    <h3>{{ number_format($statistics['total_accesses']) }}</h3>
                    <small class="text-muted">Last 30 days</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted">Unique Users</h6>
                    <h3>{{ number_format($statistics['unique_users']) }}</h3>
                    <small class="text-muted">Last 30 days</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted">Total Exports</h6>
                    <h3>{{ number_format($statistics['total_exports']) }}</h3>
                    <small class="text-muted">Last 30 days</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted">Total Views</h6>
                    <h3>{{ number_format($statistics['total_views']) }}</h3>
                    <small class="text-muted">Last 30 days</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.audit-logs') }}">
                <div class="row">
                    <div class="col-md-3">
                        <label>Report Type</label>
                        <select name="report_type" class="form-control">
                            <option value="">All Reports</option>
                            @foreach($reportTypes as $type)
                                <option value="{{ $type }}" {{ request('report_type') == $type ? 'selected' : '' }}>
                                    {{ ucwords(str_replace(['_', '-'], ' ', $type)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label>Action</label>
                        <select name="action" class="form-control">
                            <option value="">All Actions</option>
                            <option value="view" {{ request('action') == 'view' ? 'selected' : '' }}>View</option>
                            <option value="export" {{ request('action') == 'export' ? 'selected' : '' }}>Export</option>
                            <option value="generate" {{ request('action') == 'generate' ? 'selected' : '' }}>Generate</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label>From Date</label>
                        <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                    </div>
                    <div class="col-md-2">
                        <label>To Date</label>
                        <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                    </div>
                    <div class="col-md-3">
                        <label>&nbsp;</label>
                        <div>
                            <button type="submit" class="btn btn-primary">Filter</button>
                            <a href="{{ route('admin.reports.audit-logs') }}" class="btn btn-secondary">Reset</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Audit Logs Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Audit Logs</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Date & Time</th>
                            <th>User</th>
                            <th>Report Type</th>
                            <th>Action</th>
                            <th>Format</th>
                            <th>Records</th>
                            <th>IP Address</th>
                            <th>Filters</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td>{{ $log->accessed_at->format('d-m-Y H:i:s') }}</td>
                                <td>{{ $log->adminUser->name ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge badge-info">
                                        {{ $log->report_type_label }}
                                    </span>
                                </td>
                                <td>
                                    @if($log->action == 'view')
                                        <span class="badge badge-primary">{{ $log->action_label }}</span>
                                    @elseif($log->action == 'export')
                                        <span class="badge badge-success">{{ $log->action_label }}</span>
                                    @else
                                        <span class="badge badge-warning">{{ $log->action_label }}</span>
                                    @endif
                                </td>
                                <td>{{ $log->export_format ? strtoupper($log->export_format) : '-' }}</td>
                                <td>{{ $log->record_count ? number_format($log->record_count) : '-' }}</td>
                                <td><small>{{ $log->ip_address }}</small></td>
                                <td>
                                    @if($log->filters && count($log->filters) > 0)
                                        <button class="btn btn-sm btn-link" 
                                                data-toggle="tooltip" 
                                                title="{{ json_encode($log->filters, JSON_PRETTY_PRINT) }}">
                                            View Filters
                                        </button>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">No audit logs found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-3">
                {{ $logs->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>
@endpush
