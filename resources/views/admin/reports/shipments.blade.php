@extends('admin.layouts.app')

@section('title', 'Shipment Reports')

@section('content')
<div class="container-fluid">
    <!-- Breadcrumbs -->
    @include('admin.reports.partials.breadcrumbs', [
        'breadcrumbs' => [
            ['title' => 'Shipment Reports', 'icon' => 'fas fa-shipping-fast']
        ]
    ])

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Shipment Reports</h1>
            <p class="text-muted mb-0">Track delivery performance and logistics</p>
        </div>
        @include('admin.reports.partials.export-buttons', ['exportRoute' => url('admin/reports/shipments/export/{format}')])
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md mb-3">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Shipments</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['total_shipments']) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shipping-fast fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md mb-3">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Delivered</div>
                            <div class="h5 mb-0 font-weight-bold text-success">{{ number_format($stats['delivered_shipments']) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md mb-3">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pending</div>
                            <div class="h5 mb-0 font-weight-bold text-warning">{{ number_format($stats['pending_shipments']) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md mb-3">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Avg Delivery Time</div>
                            <div class="h5 mb-0 font-weight-bold text-info">{{ $stats['avg_delivery_time'] }} days</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md mb-3">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">On-Time Rate</div>
                            <div class="h5 mb-0 font-weight-bold text-primary">{{ $stats['on_time_rate'] }}%</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-percentage fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    @include('admin.reports.partials.filters', [
        'action' => route('admin.reports.shipments'),
        'statuses' => [
            'pending' => 'Pending',
            'confirmed' => 'Confirmed',
            'processing' => 'Processing',
            'shipped' => 'Shipped',
            'delivered' => 'Delivered',
        ],
        'additionalFilters' => '
            <div class="col-md-3 mb-3">
                <label for="trader_id" class="form-label">Seller</label>
                <select name="trader_id" id="trader_id" class="form-control">
                    <option value="">All Sellers</option>
                    ' . $traders->map(fn($t) => '<option value="' . $t->id . '" ' . (request('trader_id') == $t->id ? 'selected' : '') . '>' . e($t->business_name) . '</option>')->join('') . '
                </select>
            </div>
        ',
        'searchPlaceholder' => 'Search by order number, tracking number...'
    ])

    <!-- Data Table -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>Order #</th>
                            <th>Buyer</th>
                            <th>Seller</th>
                            <th>Status</th>
                            <th>Tracking</th>
                            <th>Shipped</th>
                            <th>Delivered</th>
                            <th>Days</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($shipments as $shipment)
                        <tr>
                            <td>
                                <div class="font-weight-bold">{{ $shipment->trader_order_number }}</div>
                                <small class="text-muted">{{ $shipment->parentOrder->order_number ?? 'N/A' }}</small>
                            </td>
                            <td>{{ $shipment->parentOrder->buyer->business_name ?? 'N/A' }}</td>
                            <td>{{ $shipment->trader->business_name ?? 'N/A' }}</td>
                            <td>
                                @php
                                    $statusConfig = [
                                        'pending' => ['color' => 'warning', 'icon' => 'clock'],
                                        'confirmed' => ['color' => 'info', 'icon' => 'check'],
                                        'processing' => ['color' => 'primary', 'icon' => 'cog fa-spin'],
                                        'shipped' => ['color' => 'info', 'icon' => 'shipping-fast'],
                                        'delivered' => ['color' => 'success', 'icon' => 'check-circle'],
                                        'cancelled' => ['color' => 'danger', 'icon' => 'times-circle'],
                                    ];
                                    $config = $statusConfig[$shipment->fulfillment_status] ?? ['color' => 'secondary', 'icon' => 'question'];
                                @endphp
                                <span class="badge rounded-pill bg-{{ $config['color'] }} text-white px-3 py-2" style="font-size: 0.85rem;">
                                    <i class="fas fa-{{ $config['icon'] }} me-1"></i>
                                    {{ ucfirst($shipment->fulfillment_status) }}
                                </span>
                            </td>
                            <td>
                                <div>{{ $shipment->tracking_number ?? 'N/A' }}</div>
                                @if($shipment->courier_name)
                                <small class="text-muted">{{ $shipment->courier_name }}</small>
                                @endif
                            </td>
                            <td>{{ $shipment->shipped_at ? $shipment->shipped_at->format('d-m-Y') : 'N/A' }}</td>
                            <td>{{ $shipment->delivered_at ? $shipment->delivered_at->format('d-m-Y') : 'N/A' }}</td>
                            <td>
                                @if($shipment->shipped_at && $shipment->delivered_at)
                                    {{ $shipment->shipped_at->diffInDays($shipment->delivered_at) }}
                                @else
                                    N/A
                                @endif
                            </td>
                            <td class="font-weight-bold">₹{{ number_format($shipment->total_amount, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                                <p class="text-muted">No shipments found matching your criteria.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

            <!-- Pagination -->
            @if($shipments->hasPages())
            <div class="d-flex justify-content-center mt-3">
                {{ $shipments->links() }}
            </div>
            @endif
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
</style>
@endpush
@endsection
