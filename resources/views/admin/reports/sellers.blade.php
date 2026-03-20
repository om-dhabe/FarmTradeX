@extends('admin.layouts.app')

@section('title', 'Seller Performance Report')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Seller Performance Report</h1>
            <p class="text-muted mb-0">Evaluate seller performance metrics and rankings</p>
        </div>
        <div>
            @include('admin.reports.partials.export-buttons', ['exportRoute' => url('admin/reports/sellers/export/{format}')])
        </div>
    </div>

    <!-- Summary Stats -->
    <div class="row mb-4">
        <div class="col-xl mb-3">
            <div class="card border-start border-primary border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-primary text-uppercase mb-1">Total Sellers</div>
                            <div class="h5 mb-0 fw-bold">{{ number_format($stats['total_sellers']) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-store fa-2x text-secondary opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl mb-3">
            <div class="card border-start border-success border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">Total Orders</div>
                            <div class="h5 mb-0 fw-bold">{{ number_format($stats['total_orders']) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-secondary opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl mb-3">
            <div class="card border-start border-info border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-info text-uppercase mb-1">Total Revenue</div>
                            <div class="h5 mb-0 fw-bold">₹{{ number_format($stats['total_revenue'], 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-rupee-sign fa-2x text-secondary opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl mb-3">
            <div class="card border-start border-warning border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-warning text-uppercase mb-1">Avg Fulfillment</div>
                            <div class="h5 mb-0 fw-bold">{{ number_format($stats['avg_fulfillment_rate'], 1) }}%</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-secondary opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl mb-3">
            <div class="card border-start border-danger border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-danger text-uppercase mb-1">Avg Delivery</div>
                            <div class="h5 mb-0 fw-bold">{{ number_format($stats['avg_delivery_time'], 1) }} days</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-truck fa-2x text-secondary opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 fw-bold text-primary">Filters</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.sellers') }}">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label for="from_date" class="form-label">From Date</label>
                        <input type="date" name="from_date" id="from_date" value="{{ request('from_date') }}" 
                            class="form-control">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="to_date" class="form-label">To Date</label>
                        <input type="date" name="to_date" id="to_date" value="{{ request('to_date') }}" 
                            class="form-control">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="search" class="form-label">Search</label>
                        <input type="text" name="search" id="search" value="{{ request('search') }}" 
                            placeholder="Seller name, ID, email..."
                            class="form-control">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="sort_by" class="form-label">Sort By</label>
                        <select name="sort_by" id="sort_by" class="form-control">
                            <option value="">Default</option>
                            <option value="performance_score" {{ request('sort_by') == 'performance_score' ? 'selected' : '' }}>Performance Score</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter me-2"></i>Apply Filters
                    </button>
                    <a href="{{ route('admin.reports.sellers') }}" class="btn btn-secondary">
                        <i class="fas fa-times me-2"></i>Clear
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Seller Performance Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 fw-bold text-primary">Seller Rankings</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 80px;">Rank</th>
                            <th>Seller</th>
                            <th>Location</th>
                            <th>Orders</th>
                            <th>Sales Volume</th>
                            <th>Revenue</th>
                            <th>Fulfillment</th>
                            <th class="text-center">Avg Delivery</th>
                            <th class="text-center">Cancelled</th>
                            <th>Score</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sellers as $index => $seller)
                        <tr>
                            <td class="text-center">
                                <span class="badge bg-{{ $index < 3 ? 'warning' : 'secondary' }}" style="font-size: 16px; padding: 10px 15px; min-width: 40px; display: inline-block;">
                                    {{ ($sellers->currentPage() - 1) * $sellers->perPage() + $index + 1 }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $seller->business_name }}</div>
                                <small class="text-muted">{{ $seller->trader_id }}</small>
                            </td>
                            <td>
                                @if($seller->city_id && $seller->city && is_object($seller->city))
                                    {{ $seller->city->city_name }}{{ $seller->state ? ', ' . $seller->state->state_name : '' }}
                                @elseif($seller->city && is_string($seller->city))
                                    {{ $seller->city }}{{ $seller->state ? ', ' . $seller->state->state_name : '' }}
                                @else
                                    N/A
                                @endif
                            </td>
                            <td>{{ number_format($seller->total_orders) }}</td>
                            <td>{{ number_format($seller->total_sales_volume) }} units</td>
                            <td class="fw-bold">₹{{ number_format($seller->total_revenue, 2) }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <div class="small fw-bold">{{ number_format($seller->fulfillment_rate, 1) }}%</div>
                                        <div class="progress" style="height: 8px;">
                                            <div class="progress-bar bg-{{ $seller->fulfillment_rate >= 80 ? 'success' : ($seller->fulfillment_rate >= 60 ? 'warning' : 'danger') }}" 
                                                role="progressbar" style="width: {{ $seller->fulfillment_rate }}%" 
                                                aria-valuenow="{{ $seller->fulfillment_rate }}" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-{{ $seller->avg_delivery_time <= 7 ? 'success' : 'warning' }}" style="font-size: 14px; padding: 8px 12px; min-width: 70px; display: inline-block;">
                                    {{ number_format($seller->avg_delivery_time, 1) }} days
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-{{ $seller->cancelled_orders == 0 ? 'success' : 'danger' }}" style="font-size: 14px; padding: 8px 12px; min-width: 50px; display: inline-block;">
                                    {{ $seller->cancelled_orders }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <div class="small fw-bold">{{ number_format($seller->performance_score, 1) }}</div>
                                        <div class="progress" style="height: 8px;">
                                            <div class="progress-bar bg-{{ $seller->performance_score >= 80 ? 'success' : ($seller->performance_score >= 60 ? 'warning' : 'danger') }}" 
                                                role="progressbar" style="width: {{ $seller->performance_score }}%" 
                                                aria-valuenow="{{ $seller->performance_score }}" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <a href="{{ route('admin.reports.sellers.show', $seller->id) }}?from_date={{ request('from_date') }}&to_date={{ request('to_date') }}" 
                                    class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye me-1"></i>View
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="11" class="text-center py-5">
                                <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                                <p class="text-muted">No sellers found matching your criteria.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($sellers->hasPages())
            <div class="mt-3">
                {{ $sellers->links() }}
            </div>
            @endif
        </div>
    </div>

    <!-- Performance Score Legend -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 fw-bold text-primary">Performance Score Calculation</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <div class="d-flex align-items-start">
                        <div class="flex-shrink-0">
                            <div class="d-flex align-items-center justify-content-center bg-primary text-white rounded" style="width: 50px; height: 50px;">
                                <strong>40%</strong>
                            </div>
                        </div>
                        <div class="ms-3">
                            <p class="mb-0 fw-bold">Fulfillment Rate</p>
                            <small class="text-muted">Orders successfully delivered</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="d-flex align-items-start">
                        <div class="flex-shrink-0">
                            <div class="d-flex align-items-center justify-content-center bg-success text-white rounded" style="width: 50px; height: 50px;">
                                <strong>30%</strong>
                            </div>
                        </div>
                        <div class="ms-3">
                            <p class="mb-0 fw-bold">Delivery Time</p>
                            <small class="text-muted">Average days to deliver</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="d-flex align-items-start">
                        <div class="flex-shrink-0">
                            <div class="d-flex align-items-center justify-content-center bg-info text-white rounded" style="width: 50px; height: 50px;">
                                <strong>20%</strong>
                            </div>
                        </div>
                        <div class="ms-3">
                            <p class="mb-0 fw-bold">Sales Volume</p>
                            <small class="text-muted">Total units sold</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="d-flex align-items-start">
                        <div class="flex-shrink-0">
                            <div class="d-flex align-items-center justify-content-center bg-danger text-white rounded" style="width: 50px; height: 50px;">
                                <strong>10%</strong>
                            </div>
                        </div>
                        <div class="ms-3">
                            <p class="mb-0 fw-bold">Cancellation Rate</p>
                            <small class="text-muted">Orders cancelled</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
