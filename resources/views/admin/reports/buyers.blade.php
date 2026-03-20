@extends('admin.layouts.app')

@section('title', 'Buyer Activity Report')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Buyer Activity Report</h1>
            <p class="text-muted mb-0">Track buyer activity and engagement metrics</p>
        </div>
        <div>
            @include('admin.reports.partials.export-buttons', ['exportRoute' => url('admin/reports/buyers/export/{format}')])
        </div>
    </div>

    <!-- Summary Stats -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card border-start border-primary border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-primary text-uppercase mb-1">Active Buyers</div>
                            <div class="h5 mb-0 fw-bold">{{ number_format($metrics['total_active_buyers']) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-secondary opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card border-start border-success border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">New Buyers</div>
                            <div class="h5 mb-0 fw-bold">{{ number_format($metrics['new_buyers']) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-plus fa-2x text-secondary opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card border-start border-info border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-info text-uppercase mb-1">Avg Order Value</div>
                            <div class="h5 mb-0 fw-bold">₹{{ number_format($metrics['avg_order_value'], 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-rupee-sign fa-2x text-secondary opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card border-start border-warning border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-warning text-uppercase mb-1">Retention Rate</div>
                            <div class="h5 mb-0 fw-bold">{{ number_format($metrics['retention_rate'], 1) }}%</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-sync-alt fa-2x text-secondary opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Registration Trend Chart -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 fw-bold text-primary">New Buyer Registrations</h6>
        </div>
        <div class="card-body">
            <div style="height: 320px;">
                <canvas id="registrationTrendChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 fw-bold text-primary">Filters</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.buyers') }}">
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
                            placeholder="Buyer name, ID, email..."
                            class="form-control">
                    </div>

                    <div class="col-md-3 mb-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-filter me-2"></i>Apply Filters
                        </button>
                    </div>
                </div>

                <div>
                    <a href="{{ route('admin.reports.buyers') }}" class="btn btn-secondary">
                        <i class="fas fa-times me-2"></i>Clear Filters
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Top Buyers Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 fw-bold text-primary">Top Buyers by Purchase Amount</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 80px;">Rank</th>
                            <th>Buyer</th>
                            <th>Contact</th>
                            <th>Location</th>
                            <th class="text-center">Total Orders</th>
                            <th>Total Purchase</th>
                            <th>Avg Order Value</th>
                            <th>Last Purchase</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($buyers as $index => $buyer)
                        @php
                            $avgOrderValue = $buyer->order_count > 0 ? $buyer->total_purchase / $buyer->order_count : 0;
                            $lastPurchase = $buyer->orders->first()?->created_at;
                        @endphp
                        <tr>
                            <td class="text-center">
                                <span class="badge bg-{{ $index < 3 ? 'warning' : 'secondary' }}" style="font-size: 16px; padding: 10px 15px; min-width: 40px; display: inline-block;">
                                    {{ ($buyers->currentPage() - 1) * $buyers->perPage() + $index + 1 }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $buyer->trader_name ?? $buyer->organization_name }}</div>
                                <small class="text-muted">{{ $buyer->trader_id }}</small>
                            </td>
                            <td>
                                <div>{{ $buyer->email }}</div>
                                <small class="text-muted">{{ $buyer->mobile_no }}</small>
                            </td>
                            <td>
                                @if($buyer->city_id && $buyer->city && is_object($buyer->city))
                                    {{ $buyer->city->city_name }}{{ $buyer->state ? ', ' . $buyer->state->state_name : '' }}
                                @elseif($buyer->city && is_string($buyer->city))
                                    {{ $buyer->city }}{{ $buyer->state ? ', ' . $buyer->state->state_name : '' }}
                                @else
                                    N/A
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge bg-primary" style="font-size: 14px; padding: 8px 12px; min-width: 50px; display: inline-block;">
                                    {{ number_format($buyer->order_count) }}
                                </span>
                            </td>
                            <td class="fw-bold">₹{{ number_format($buyer->total_purchase ?? 0, 2) }}</td>
                            <td>₹{{ number_format($avgOrderValue, 2) }}</td>
                            <td>
                                @if($lastPurchase)
                                    <div>{{ $lastPurchase->format('d M Y') }}</div>
                                    <small class="text-muted">{{ $lastPurchase->diffForHumans() }}</small>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.reports.buyers.show', $buyer->id) }}?from_date={{ request('from_date') }}&to_date={{ request('to_date') }}" 
                                    class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye me-1"></i>View
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                                <p class="text-muted">No buyers found matching your criteria.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($buyers->hasPages())
            <div class="mt-3">
                {{ $buyers->links() }}
            </div>
            @endif
        </div>
    </div>

    <!-- Additional Metrics -->
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 fw-bold text-primary">Buyer Engagement</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3 d-flex justify-content-between align-items-center">
                        <span class="text-muted">Total Orders</span>
                        <span class="fw-bold">{{ number_format($metrics['total_orders']) }}</span>
                    </div>
                    <div class="mb-3 d-flex justify-content-between align-items-center">
                        <span class="text-muted">Total Revenue</span>
                        <span class="fw-bold">₹{{ number_format($metrics['total_revenue'], 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Repeat Buyers</span>
                        <span class="fw-bold">{{ number_format($metrics['repeat_buyers']) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 fw-bold text-primary">Key Insights</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3 d-flex align-items-start">
                        <i class="fas fa-check-circle text-success mt-1 me-2"></i>
                        <p class="mb-0">
                            <span class="fw-bold">{{ number_format($metrics['retention_rate'], 1) }}%</span> of buyers make repeat purchases
                        </p>
                    </div>
                    <div class="mb-3 d-flex align-items-start">
                        <i class="fas fa-chart-line text-primary mt-1 me-2"></i>
                        <p class="mb-0">
                            Average order value is <span class="fw-bold">₹{{ number_format($metrics['avg_order_value'], 2) }}</span>
                        </p>
                    </div>
                    <div class="d-flex align-items-start">
                        <i class="fas fa-user-plus text-info mt-1 me-2"></i>
                        <p class="mb-0">
                            <span class="fw-bold">{{ number_format($metrics['new_buyers']) }}</span> new buyers registered in this period
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Registration Trend Chart
    const registrationData = @json($registrationTrend);
    
    const ctx = document.getElementById('registrationTrendChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: registrationData.map(item => item.month),
            datasets: [{
                label: 'New Buyer Registrations',
                data: registrationData.map(item => item.count),
                borderColor: 'rgb(59, 130, 246)',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': ' + context.parsed.y + ' buyers';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
});
</script>
@endpush
@endsection
