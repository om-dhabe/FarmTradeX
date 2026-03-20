@extends('admin.layouts.app')

@section('title', 'Seller Details - ' . $seller->business_name)

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('admin.reports.sellers') }}?from_date={{ request('from_date') }}&to_date={{ request('to_date') }}" 
            class="btn btn-link p-0 me-3">
            <i class="fas fa-arrow-left fa-lg"></i>
        </a>
        <div>
            <h1 class="h3 mb-0">{{ $seller->business_name }}</h1>
            <p class="text-muted mb-0">{{ $seller->trader_id }} • {{ $seller->email }}</p>
        </div>
    </div>

    <!-- Seller Info Card -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h6 class="text-muted mb-2">Contact Information</h6>
                    <p class="mb-1"><i class="fas fa-phone me-2"></i>{{ $seller->mobile_no }}</p>
                    <p class="mb-0"><i class="fas fa-envelope me-2"></i>{{ $seller->email }}</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h6 class="text-muted mb-2">Location</h6>
                    <p class="mb-0">{{ $seller->full_address }}</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h6 class="text-muted mb-2">Registration</h6>
                    <p class="mb-1">Joined: {{ $seller->created_at->format('d M Y') }}</p>
                    <p class="mb-0">Status: 
                        <span class="badge bg-success">
                            {{ $seller->status_label }}
                        </span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Performance Metrics -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-start border-primary border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-primary text-uppercase mb-1">Performance Score</div>
                            <div class="h5 mb-0 fw-bold">{{ number_format($metrics->performance_score, 1) }}</div>
                            <div class="progress mt-2" style="height: 8px;">
                                <div class="progress-bar bg-{{ $metrics->performance_score >= 80 ? 'success' : ($metrics->performance_score >= 60 ? 'warning' : 'danger') }}" 
                                    role="progressbar" style="width: {{ $metrics->performance_score }}%" 
                                    aria-valuenow="{{ $metrics->performance_score }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-star fa-2x text-secondary opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-start border-success border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">Total Orders</div>
                            <div class="h5 mb-0 fw-bold">{{ number_format($metrics->total_orders) }}</div>
                            <small class="text-muted">{{ number_format($metrics->fulfilled_orders) }} fulfilled</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-secondary opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-start border-info border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-info text-uppercase mb-1">Total Revenue</div>
                            <div class="h5 mb-0 fw-bold">₹{{ number_format($metrics->total_revenue, 0) }}</div>
                            <small class="text-muted">{{ number_format($metrics->total_sales_volume) }} units sold</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-rupee-sign fa-2x text-secondary opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-start border-warning border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-warning text-uppercase mb-1">Fulfillment Rate</div>
                            <div class="h5 mb-0 fw-bold">{{ number_format($metrics->fulfillment_rate, 1) }}%</div>
                            <div class="progress mt-2" style="height: 8px;">
                                <div class="progress-bar bg-{{ $metrics->fulfillment_rate >= 80 ? 'success' : ($metrics->fulfillment_rate >= 60 ? 'warning' : 'danger') }}" 
                                    role="progressbar" style="width: {{ $metrics->fulfillment_rate }}%" 
                                    aria-valuenow="{{ $metrics->fulfillment_rate }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-secondary opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Metrics -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card shadow h-100">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-uppercase mb-1">Avg Delivery Time</div>
                            <div class="h5 mb-0 fw-bold">{{ number_format($metrics->avg_delivery_time, 1) }} days</div>
                            <small class="{{ $metrics->avg_delivery_time <= 7 ? 'text-success' : 'text-warning' }}">
                                <i class="fas fa-{{ $metrics->avg_delivery_time <= 7 ? 'check' : 'clock' }}"></i>
                                {{ $metrics->avg_delivery_time <= 7 ? 'On-time delivery' : 'Needs improvement' }}
                            </small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-truck fa-2x text-secondary opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow h-100">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-uppercase mb-1">Cancelled Orders</div>
                            <div class="h5 mb-0 fw-bold">{{ number_format($metrics->cancelled_orders) }}</div>
                            <small class="text-muted">{{ number_format($metrics->cancellation_rate, 1) }}% cancellation rate</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-times-circle fa-2x text-secondary opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow h-100">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-uppercase mb-1">Sales Volume</div>
                            <div class="h5 mb-0 fw-bold">{{ number_format($metrics->total_sales_volume) }}</div>
                            <small class="text-muted">Total units sold</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-box fa-2x text-secondary opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 fw-bold text-primary">Recent Orders</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Order Number</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Shipped</th>
                            <th>Delivered</th>
                            <th>Delivery Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $order->trader_order_number }}</div>
                                <small class="text-muted">{{ $order->parentOrder->order_number ?? 'N/A' }}</small>
                            </td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                            <td class="fw-bold">₹{{ number_format($order->total_amount, 2) }}</td>
                            <td>
                                <span class="badge bg-{{ $order->fulfillment_status == 'delivered' ? 'success' : 
                                   ($order->fulfillment_status == 'shipped' ? 'primary' : 
                                   ($order->fulfillment_status == 'cancelled' ? 'danger' : 'warning')) }}">
                                    {{ ucfirst($order->fulfillment_status) }}
                                </span>
                            </td>
                            <td>{{ $order->shipped_at ? $order->shipped_at->format('d M Y') : '-' }}</td>
                            <td>{{ $order->delivered_at ? $order->delivered_at->format('d M Y') : '-' }}</td>
                            <td>
                                @if($order->shipped_at && $order->delivered_at)
                                    {{ $order->shipped_at->diffInDays($order->delivered_at) }} days
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                                <p class="text-muted">No orders found for this seller in the selected period.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
