@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('page-header')
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h1 class="mb-2">
            <i class="fas fa-tachometer-alt me-3"></i>
            Welcome back, {{ auth('admin')->user()->name }}!
        </h1>
        <p class="mb-0 opacity-75">
            <i class="fas fa-calendar me-2"></i>
            {{ now()->format('l, F j, Y') }}
        </p>
    </div>
    <div class="text-end">
        <div class="badge bg-light text-dark fs-6">
            <i class="fas fa-clock me-1"></i>
            {{ now()->format('g:i A') }}
        </div>
    </div>
</div>
@endsection

@section('content')
<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="stats-icon bg-primary me-3">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div>
                    <h4 class="mb-0">{{ $stats['total_traders'] ?? 0 }}</h4>
                    <small class="text-muted">Total Traders</small>
                    @if(isset($stats['pending_traders']) && $stats['pending_traders'] > 0)
                    <div class="mt-1">
                        <span class="badge bg-warning">{{ $stats['pending_traders'] }} Pending</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="stats-icon bg-success me-3">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div>
                    <h4 class="mb-0">{{ $stats['total_orders'] ?? 0 }}</h4>
                    <small class="text-muted">Total Orders</small>
                    @if(isset($stats['pending_orders']) && $stats['pending_orders'] > 0)
                    <div class="mt-1">
                        <span class="badge bg-info">{{ $stats['pending_orders'] }} Pending</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="stats-icon bg-info me-3">
                    <i class="fas fa-box"></i>
                </div>
                <div>
                    <h4 class="mb-0">{{ $stats['total_products'] ?? 0 }}</h4>
                    <small class="text-muted">Total Products</small>
                    @if(isset($stats['active_products']))
                    <div class="mt-1">
                        <span class="badge bg-success">{{ $stats['active_products'] }} Active</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex align-items-center">
                <div class="stats-icon bg-warning me-3">
                    <i class="fas fa-tags"></i>
                </div>
                <div>
                    <h4 class="mb-0">{{ $stats['total_categories'] ?? 0 }}</h4>
                    <small class="text-muted">Categories</small>
                    @if(isset($stats['total_subcategories']))
                    <div class="mt-1">
                        <span class="badge bg-secondary">{{ $stats['total_subcategories'] }} Sub</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Activities -->
    <div class="col-lg-8 mb-4">
        <div class="card h-100">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="fas fa-clock me-2"></i>
                    Recent Activities
                </h5>
            </div>
            <div class="card-body">
                @if(isset($recent_activities) && count($recent_activities) > 0)
                <div class="list-group list-group-flush">
                    @foreach($recent_activities as $activity)
                    <div class="list-group-item border-0 py-3">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                @switch($activity['type'])
                                @case('trader_registration')
                                <div class="badge bg-primary rounded-pill p-2">
                                    <i class="fas fa-user-plus"></i>
                                </div>
                                @break
                                @case('order_placed')
                                <div class="badge bg-success rounded-pill p-2">
                                    <i class="fas fa-shopping-cart"></i>
                                </div>
                                @break
                                @case('payment_received')
                                <div class="badge bg-info rounded-pill p-2">
                                    <i class="fas fa-credit-card"></i>
                                </div>
                                @break
                                @default
                                <div class="badge bg-secondary rounded-pill p-2">
                                    <i class="fas fa-bell"></i>
                                </div>
                                @endswitch
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-1">{{ $activity['title'] }}</h6>
                                <p class="mb-1 text-muted small">{{ $activity['description'] }}</p>
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    {{ $activity['time'] }}
                                </small>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-5">
                    <i class="fas fa-clock text-muted" style="font-size: 3rem;"></i>
                    <h5 class="mt-3 text-muted">No Recent Activities</h5>
                    <p class="text-muted">Recent system activities will appear here.</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="fas fa-bolt me-2"></i>
                    Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    @if(auth('admin')->user()->hasPermission('approval'))
                    <a href="{{ route('admin.approvals.traders.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-check-circle me-2"></i>
                        Review Trader Approvals
                        @if(isset($stats['pending_traders']) && $stats['pending_traders'] > 0)
                        <span class="badge bg-warning ms-2">{{ $stats['pending_traders'] }}</span>
                        @endif
                    </a>
                    @endif

                    <a href="{{ route('admin.traders.create') }}" class="btn btn-outline-success">
                        <i class="fas fa-user-plus me-2"></i>
                        Add New Trader
                    </a>

                    @if(auth('admin')->user()->hasPermission('masters'))
                    <a href="{{ route('admin.categories.create') }}" class="btn btn-outline-info">
                        <i class="fas fa-tags me-2"></i>
                        Add New Category
                    </a>
                    @endif

                    @if(auth('admin')->user()->hasPermission('reports'))
                    <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-warning">
                        <i class="fas fa-chart-bar me-2"></i>
                        View Reports
                    </a>
                    @endif

                    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-shopping-cart me-2"></i>
                        Manage Orders
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Pending Approvals Section -->
@if(auth('admin')->user()->hasPermission('approval') && isset($pending_approvals) && count($pending_approvals) > 0)
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h5 class="card-title mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Pending Approvals - Immediate Attention Required
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Trader</th>
                                <th>Email</th>
                                <th>Organization</th>
                                <th>Registration Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pending_approvals as $trader)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="user-avatar me-2 bg-warning">
                                            {{ substr($trader->trader_name, 0, 2) }}
                                        </div>
                                        <div>
                                            <div class="fw-semibold">{{ $trader->trader_name }}</div>
                                            <small class="text-muted">{{ $trader->trader_id }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $trader->email }}</td>
                                <td>{{ $trader->organization_name ?? 'N/A' }}</td>
                                <td>{{ $trader->created_at->format('M j, Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.traders.show', $trader) }}"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                        Review
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="text-end mt-3">
                    <a href="{{ route('admin.approvals.traders.index') }}" class="btn btn-warning">
                        <i class="fas fa-list me-2"></i>
                        View All Pending Approvals
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    // Auto-refresh dashboard every 5 minutes
    setTimeout(function () {
        location.reload();
    }, 300000);

    // Initialize any dashboard-specific functionality
    $(document).ready(function () {
        // Add any dashboard-specific JavaScript here

        // Example: Real-time clock update
        function updateTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            $('.badge .fas.fa-clock').parent().html('<i class="fas fa-clock me-1"></i>' + timeString);
        }

        // Update time every minute
        setInterval(updateTime, 60000);
    });
</script>
@endpush