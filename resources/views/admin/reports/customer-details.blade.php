@extends('admin.layouts.app')

@section('title', 'Customer Details - ' . ($customer->organization_name ?: $customer->trader_name))

@section('content')
<div class="container-fluid">
    <!-- Breadcrumbs -->
    @include('admin.reports.partials.breadcrumbs', [
        'breadcrumbs' => [
            ['title' => 'Customer Analytics', 'url' => route('admin.reports.customers'), 'icon' => 'fas fa-users'],
            ['title' => $customer->organization_name ?: $customer->trader_name, 'icon' => 'fas fa-user']
        ]
    ])

    <!-- Header -->
    <div class="mb-4">
        <div class="d-flex align-items-center mb-3">
            <a href="{{ route('admin.reports.customers') }}" class="btn btn-sm btn-secondary me-3">
                <i class="fas fa-arrow-left"></i> Back to Customers
            </a>
        </div>
        <h1 class="h3 mb-0">{{ $customer->organization_name ?: $customer->trader_name }}</h1>
        <p class="text-muted mt-1">Customer ID: {{ $customer->trader_id }}</p>
    </div>

    <!-- Customer Info Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 fw-bold text-primary">Customer Information</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <p class="text-muted mb-1">Email</p>
                    <p class="fw-bold">{{ $customer->email }}</p>
                </div>
                <div class="col-md-4 mb-3">
                    <p class="text-muted mb-1">Phone</p>
                    <p class="fw-bold">{{ $customer->mobile_no }}</p>
                </div>
                <div class="col-md-4 mb-3">
                    <p class="text-muted mb-1">GST Number</p>
                    <p class="fw-bold">{{ $customer->gst_number ?? 'N/A' }}</p>
                </div>
                <div class="col-md-4 mb-3">
                    <p class="text-muted mb-1">Location</p>
                    <p class="fw-bold">
                        {{ $customer->city ?? 'N/A' }}{{ $customer->state_id ? ', ' . ($customer->state->state_name ?? '') : '' }}
                    </p>
                </div>
                <div class="col-md-4 mb-3">
                    <p class="text-muted mb-1">Status</p>
                    <span class="badge bg-{{ $customer->is_active ? 'success' : 'danger' }}">
                        {{ $customer->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>
                <div class="col-md-4 mb-3">
                    <p class="text-muted mb-1">Registered On</p>
                    <p class="fw-bold">{{ $customer->created_at->format('d-m-Y') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Metrics Cards -->
    <div class="row mb-4">
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card border-start border-primary border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-primary text-uppercase mb-1">Total Orders</div>
                            <div class="h5 mb-0 fw-bold">{{ number_format($metrics['total_orders']) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-secondary opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card border-start border-success border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">Total Revenue</div>
                            <div class="h5 mb-0 fw-bold text-success">₹{{ number_format($metrics['total_revenue'], 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-rupee-sign fa-2x text-secondary opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card border-start border-info border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-info text-uppercase mb-1">Avg Order Value</div>
                            <div class="h5 mb-0 fw-bold text-info">₹{{ number_format($metrics['avg_order_value'], 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-secondary opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card border-start border-warning border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-warning text-uppercase mb-1">First Order</div>
                            <div class="h6 mb-0 fw-bold">
                                {{ $metrics['first_order_date'] ? $metrics['first_order_date']->format('d-m-Y') : 'N/A' }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-check fa-2x text-secondary opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card border-start border-danger border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-danger text-uppercase mb-1">Last Order</div>
                            <div class="h6 mb-0 fw-bold">
                                {{ $metrics['last_order_date'] ? $metrics['last_order_date']->format('d-m-Y') : 'N/A' }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-secondary opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card border-start border-primary border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-primary text-uppercase mb-1">Purchase Frequency</div>
                            <div class="h6 mb-0 fw-bold">{{ $metrics['purchase_frequency'] }} days</div>
                            <small class="text-muted">Avg between orders</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-secondary opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Purchase History -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 fw-bold text-primary">Purchase History</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Date</th>
                            <th>Items</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr>
                            <td class="fw-medium">{{ $order->order_number }}</td>
                            <td>{{ $order->created_at->format('d-m-Y') }}</td>
                            <td>{{ $order->items->count() }} items</td>
                            <td class="fw-medium">₹{{ number_format($order->total_amount, 2) }}</td>
                            <td>
                                @php
                                    $statusColors = [
                                        'pending' => 'warning',
                                        'confirmed' => 'info',
                                        'processing' => 'primary',
                                        'shipped' => 'secondary',
                                        'delivered' => 'success',
                                        'cancelled' => 'danger',
                                    ];
                                    $colorClass = $statusColors[$order->order_status] ?? 'secondary';
                                @endphp
                                <span class="badge bg-{{ $colorClass }}">
                                    {{ ucfirst($order->order_status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.orders.show', $order->id) }}" 
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye me-1"></i>View
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fas fa-shopping-cart fa-3x mb-3 d-block"></i>
                                <p>No orders found.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($orders->hasPages())
            <div class="mt-3">
                {{ $orders->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
