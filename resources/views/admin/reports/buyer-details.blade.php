@extends('admin.layouts.app')

@section('title', 'Buyer Details - ' . $buyer->trader_name)

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('admin.reports.buyers') }}?from_date={{ request('from_date') }}&to_date={{ request('to_date') }}" 
            class="btn btn-link text-gray-600 p-0 mr-3">
            <i class="fas fa-arrow-left fa-lg"></i>
        </a>
        <div>
            <h1 class="h3 mb-0 text-gray-800">{{ $buyer->trader_name ?? $buyer->organization_name }}</h1>
            <p class="text-muted mb-0">Buyer ID: {{ $buyer->trader_id }}</p>
        </div>
    </div>

    <!-- Buyer Info Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Buyer Information</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <p class="text-muted mb-1">Contact Person</p>
                    <p class="font-weight-bold mb-0">{{ $buyer->person_name ?? $buyer->name }}</p>
                </div>
                <div class="col-md-4 mb-3">
                    <p class="text-muted mb-1">Email</p>
                    <p class="font-weight-bold mb-0">{{ $buyer->email }}</p>
                </div>
                <div class="col-md-4 mb-3">
                    <p class="text-muted mb-1">Mobile</p>
                    <p class="font-weight-bold mb-0">{{ $buyer->mobile_no }}</p>
                </div>
                <div class="col-md-4 mb-3">
                    <p class="text-muted mb-1">Organization</p>
                    <p class="font-weight-bold mb-0">{{ $buyer->organization_name ?? 'N/A' }}</p>
                </div>
                <div class="col-md-4 mb-3">
                    <p class="text-muted mb-1">GST Number</p>
                    <p class="font-weight-bold mb-0">{{ $buyer->gst_number ?? 'N/A' }}</p>
                </div>
                <div class="col-md-4 mb-3">
                    <p class="text-muted mb-1">Location</p>
                    <p class="fw-bold mb-0">
                        @if($buyer->city_id && $buyer->city && is_object($buyer->city))
                            {{ $buyer->city->city_name }}{{ $buyer->state ? ', ' . $buyer->state->state_name : '' }}
                        @elseif($buyer->city && is_string($buyer->city))
                            {{ $buyer->city }}{{ $buyer->state ? ', ' . $buyer->state->state_name : '' }}
                        @else
                            N/A
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Activity Metrics -->
    <div class="row mb-4">
        <div class="col-xl-2 col-md-4 mb-3">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Orders</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($buyerMetrics['total_orders']) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-3">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Spent</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">₹{{ number_format($buyerMetrics['total_spent'], 0) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-rupee-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-3">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Avg Order Value</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">₹{{ number_format($buyerMetrics['avg_order_value'], 0) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-3">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Last Purchase</div>
                            <div class="small mb-0 font-weight-bold text-gray-800">
                                @if($buyerMetrics['last_purchase'])
                                    {{ \Carbon\Carbon::parse($buyerMetrics['last_purchase'])->format('d M Y') }}
                                @else
                                    N/A
                                @endif
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-3">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">First Order</div>
                            <div class="small mb-0 font-weight-bold text-gray-800">
                                @if($buyerMetrics['first_order'])
                                    {{ \Carbon\Carbon::parse($buyerMetrics['first_order'])->format('d M Y') }}
                                @else
                                    N/A
                                @endif
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-3">
            <div class="card border-left-secondary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">Frequency</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($buyerMetrics['purchase_frequency'], 1) }}/mo</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-sync-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Purchase History -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Purchase History</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Order Number</th>
                            <th>Date</th>
                            <th>Items</th>
                            <th>Amount</th>
                            <th class="text-center">Payment Status</th>
                            <th class="text-center">Order Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr>
                            <td class="font-weight-bold">{{ $order->order_number }}</td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                            <td>{{ $order->items->count() }} items</td>
                            <td class="font-weight-bold">₹{{ number_format($order->total_amount, 2) }}</td>
                            <td class="text-center">
                                @php
                                    $statusColors = [
                                        'paid' => 'success',
                                        'pending' => 'warning',
                                        'partial' => 'info',
                                        'failed' => 'danger',
                                    ];
                                    $color = $statusColors[$order->payment_status] ?? 'secondary';
                                @endphp
                                <span class="badge badge-{{ $color }}" style="font-size: 14px; padding: 8px 12px; min-width: 80px; display: inline-block;">
                                    {{ ucfirst($order->payment_status) }}
                                </span>
                            </td>
                            <td class="text-center">
                                @php
                                    $orderStatusColors = [
                                        'pending' => 'warning',
                                        'confirmed' => 'info',
                                        'processing' => 'primary',
                                        'shipped' => 'secondary',
                                        'delivered' => 'success',
                                        'cancelled' => 'danger',
                                    ];
                                    $orderColor = $orderStatusColors[$order->order_status] ?? 'secondary';
                                @endphp
                                <span class="badge badge-{{ $orderColor }}" style="font-size: 14px; padding: 8px 12px; min-width: 90px; display: inline-block;">
                                    {{ ucfirst($order->order_status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.orders.show', $order->id) }}" 
                                    class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye mr-1"></i>View
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                                <p class="text-muted">No orders found for this buyer.</p>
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

    <!-- Activity Timeline -->
    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Activity Timeline</h6>
        </div>
        <div class="card-body">
            <div class="row">
                @if($buyerMetrics['last_purchase'])
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="d-flex align-items-start">
                        <div class="mr-3">
                            <div class="d-flex align-items-center justify-content-center bg-success rounded-circle" style="width: 50px; height: 50px;">
                                <i class="fas fa-shopping-cart text-white fa-lg"></i>
                            </div>
                        </div>
                        <div>
                            <p class="mb-1 font-weight-bold">Last Purchase</p>
                            <p class="mb-0 small text-muted">{{ \Carbon\Carbon::parse($buyerMetrics['last_purchase'])->format('d M Y') }}</p>
                            <small class="text-muted">{{ \Carbon\Carbon::parse($buyerMetrics['last_purchase'])->diffForHumans() }}</small>
                        </div>
                    </div>
                </div>
                @endif

                @if($buyerMetrics['first_order'])
                <div class="col-md-4 mb-3 mb-md-0">
                    <div class="d-flex align-items-start">
                        <div class="mr-3">
                            <div class="d-flex align-items-center justify-content-center bg-primary rounded-circle" style="width: 50px; height: 50px;">
                                <i class="fas fa-star text-white fa-lg"></i>
                            </div>
                        </div>
                        <div>
                            <p class="mb-1 font-weight-bold">First Purchase</p>
                            <p class="mb-0 small text-muted">{{ \Carbon\Carbon::parse($buyerMetrics['first_order'])->format('d M Y') }}</p>
                            <small class="text-muted">{{ \Carbon\Carbon::parse($buyerMetrics['first_order'])->diffForHumans() }}</small>
                        </div>
                    </div>
                </div>
                @endif

                <div class="col-md-4">
                    <div class="d-flex align-items-start">
                        <div class="mr-3">
                            <div class="d-flex align-items-center justify-content-center bg-info rounded-circle" style="width: 50px; height: 50px;">
                                <i class="fas fa-user-plus text-white fa-lg"></i>
                            </div>
                        </div>
                        <div>
                            <p class="mb-1 font-weight-bold">Registered</p>
                            <p class="mb-0 small text-muted">{{ $buyer->created_at->format('d M Y') }}</p>
                            <small class="text-muted">{{ $buyer->created_at->diffForHumans() }}</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .border-left-primary {
        border-left: 0.25rem solid #4e73df !important;
    }
    .border-left-success {
        border-left: 0.25rem solid #1cc88a !important;
    }
    .border-left-info {
        border-left: 0.25rem solid #36b9cc !important;
    }
    .border-left-warning {
        border-left: 0.25rem solid #f6c23e !important;
    }
    .border-left-danger {
        border-left: 0.25rem solid #e74a3b !important;
    }
    .border-left-secondary {
        border-left: 0.25rem solid #858796 !important;
    }
    
    /* Enhanced badge visibility */
    .badge-success {
        background-color: #1cc88a !important;
        color: #ffffff !important;
        font-weight: 600 !important;
    }
    
    .badge-warning {
        background-color: #f6c23e !important;
        color: #1f2937 !important;
        font-weight: 700 !important;
    }
    
    .badge-info {
        background-color: #36b9cc !important;
        color: #ffffff !important;
        font-weight: 600 !important;
    }
    
    .badge-danger {
        background-color: #e74a3b !important;
        color: #ffffff !important;
        font-weight: 600 !important;
    }
    
    .badge-primary {
        background-color: #4e73df !important;
        color: #ffffff !important;
        font-weight: 600 !important;
    }
    
    .badge-secondary {
        background-color: #858796 !important;
        color: #ffffff !important;
        font-weight: 600 !important;
    }
</style>
@endpush
@endsection
