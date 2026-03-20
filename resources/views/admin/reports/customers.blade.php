@extends('admin.layouts.app')

@section('title', 'Repeat Customer Analysis')

@section('content')
<div class="container-fluid">
    <!-- Breadcrumbs -->
    @include('admin.reports.partials.breadcrumbs', [
        'breadcrumbs' => [
            ['title' => 'Customer Analytics', 'icon' => 'fas fa-users']
        ]
    ])

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Repeat Customer Analysis</h1>
            <p class="text-muted mb-0">Identify loyal customers and understand purchasing patterns</p>
        </div>
        @include('admin.reports.partials.export-buttons', ['exportRoute' => url('admin/reports/customers/export/{format}')])
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Repeat Customers</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['total_repeat_customers']) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Revenue</div>
                            <div class="h5 mb-0 font-weight-bold text-success">₹{{ number_format($stats['total_revenue'], 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-rupee-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Avg Orders/Customer</div>
                            <div class="h5 mb-0 font-weight-bold text-info">{{ number_format($stats['avg_orders_per_customer'], 1) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Avg Revenue/Customer</div>
                            <div class="h5 mb-0 font-weight-bold text-primary">₹{{ number_format($stats['avg_revenue_per_customer'], 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    @include('admin.reports.partials.filters', [
        'action' => route('admin.reports.customers'),
        'searchPlaceholder' => 'Search by name, email...',
        'additionalFilters' => '
            <div class="col-md-3 mb-3">
                <label for="sort_by" class="form-label">Sort By</label>
                <select name="sort_by" id="sort_by" class="form-control">
                    <option value="total_revenue" ' . (request('sort_by') == 'total_revenue' ? 'selected' : '') . '>Total Revenue</option>
                    <option value="order_count" ' . (request('sort_by') == 'order_count' ? 'selected' : '') . '>Order Count</option>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label for="sort_order" class="form-label">Order</label>
                <select name="sort_order" id="sort_order" class="form-control">
                    <option value="desc" ' . (request('sort_order') == 'desc' ? 'selected' : '') . '>Highest First</option>
                    <option value="asc" ' . (request('sort_order') == 'asc' ? 'selected' : '') . '>Lowest First</option>
                </select>
            </div>
        '
    ])

    <!-- Data Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Repeat Customers</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Contact</th>
                            <th class="text-center">Total Orders</th>
                            <th class="text-right">Total Revenue</th>
                            <th class="text-right">Avg Order Value</th>
                            <th class="text-center">Customer Since</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers as $customer)
                        @php
                            $avgOrderValue = $customer->order_count > 0 ? ($customer->total_revenue ?? 0) / $customer->order_count : 0;
                            $customerName = $customer->organization_name ?: $customer->trader_name;
                        @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="mr-3">
                                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" 
                                             style="width: 40px; height: 40px; font-size: 14px; font-weight: 600;">
                                            {{ strtoupper(substr($customerName, 0, 2)) }}
                                        </div>
                                    </div>
                                    <div>
                                        <div class="font-weight-bold">{{ $customerName }}</div>
                                        <small class="text-muted">ID: {{ $customer->trader_id }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>{{ $customer->email }}</div>
                                <small class="text-muted">{{ $customer->mobile_no }}</small>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-primary" style="font-size: 13px; padding: 6px 12px;">
                                    {{ $customer->order_count }} orders
                                </span>
                            </td>
                            <td class="text-right font-weight-bold">
                                ₹{{ number_format($customer->total_revenue ?? 0, 2) }}
                            </td>
                            <td class="text-right">
                                ₹{{ number_format($avgOrderValue, 2) }}
                            </td>
                            <td class="text-center">
                                {{ $customer->created_at->format('d-m-Y') }}
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.reports.customers.show', $customer->id) }}" 
                                   class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> View Details
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fas fa-users fa-3x mb-3 d-block"></i>
                                    <p class="mb-0">No repeat customers found matching your criteria.</p>
                                    <small>Customers with more than one paid order will appear here.</small>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($customers->hasPages())
            <div class="d-flex justify-content-center mt-3">
                {{ $customers->links() }}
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
