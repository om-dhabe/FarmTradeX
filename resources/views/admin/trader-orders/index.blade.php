@extends('admin.layouts.app')

@section('title', 'Trader Orders')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Trader Orders (Split Orders)</h1>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-xl-2 col-md-4 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Orders</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-4 mb-4">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pending</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['pending'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-clock fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-4 mb-4">
                <div class="card border-left-info shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Confirmed</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['confirmed'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-check fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-4 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Processing</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['processing'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-cog fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-4 mb-4">
                <div class="card border-left-info shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Shipped</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['shipped'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-truck fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-4 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Delivered</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['delivered'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters Card -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Filters</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.orders.trader-orders.index') }}" method="GET">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Trader</label>
                                <select name="trader_id" class="form-control">
                                    <option value="">All Traders</option>
                                    @foreach ($traders as $trader)
                                        <option value="{{ $trader->id }}"
                                            {{ request('trader_id') == $trader->id ? 'selected' : '' }}>
                                            {{ $trader->business_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Fulfillment Status</label>
                                <select name="fulfillment_status" class="form-control">
                                    <option value="">All Statuses</option>
                                    <option value="pending"
                                        {{ request('fulfillment_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="confirmed"
                                        {{ request('fulfillment_status') == 'confirmed' ? 'selected' : '' }}>
                                        Confirmed</option>
                                    <option value="processing"
                                        {{ request('fulfillment_status') == 'processing' ? 'selected' : '' }}>
                                        Processing</option>
                                    <option value="shipped"
                                        {{ request('fulfillment_status') == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                    <option value="delivered"
                                        {{ request('fulfillment_status') == 'delivered' ? 'selected' : '' }}>
                                        Delivered</option>
                                    <option value="cancelled"
                                        {{ request('fulfillment_status') == 'cancelled' ? 'selected' : '' }}>
                                        Cancelled</option>
                                    <option value="returned"
                                        {{ request('fulfillment_status') == 'returned' ? 'selected' : '' }}>Returned
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Search</label>
                                <input type="text" name="search" class="form-control" placeholder="Order number..."
                                    value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <div>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-search"></i> Apply Filters
                                    </button>
                                    <a href="{{ route('admin.orders.trader-orders.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-redo"></i> Clear
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Trader Orders Table -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Trader Orders List</h6>
            </div>
            <div class="card-body">
                @if ($traderOrders->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Trader Order #</th>
                                    <th>Parent Order</th>
                                    <th>Trader</th>
                                    <th>Buyer</th>
                                    <th>Order Date</th>
                                    <th>Subtotal</th>
                                    <th>Tax</th>
                                    <th>Total Amount</th>
                                    <th>Fulfillment Status</th>
                                    <th>Tracking</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($traderOrders as $traderOrder)
                                    <tr>
                                        <td>
                                            <strong>{{ $traderOrder->trader_order_number }}</strong>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.orders.show', $traderOrder->parent_order_id) }}"
                                                class="text-primary">
                                                {{ $traderOrder->parentOrder->order_number }}
                                            </a>
                                        </td>
                                        <td>{{ $traderOrder->trader->business_name }}</td>
                                        <td>{{ $traderOrder->parentOrder->buyer->name ?? 'N/A' }}</td>
                                        <td>{{ $traderOrder->created_at ? $traderOrder->created_at->format('d M Y') : 'N/A' }}
                                        </td>
                                        <td>₹{{ number_format($traderOrder->subtotal, 2) }}</td>
                                        <td>₹{{ number_format($traderOrder->tax_amount, 2) }}</td>
                                        <td><strong>₹{{ number_format($traderOrder->total_amount, 2) }}</strong></td>
                                        <td>
                                            @php
                                                $statusConfig = match($traderOrder->fulfillment_status) {
                                                    'delivered' => ['class' => 'success', 'bg' => '#28a745', 'color' => '#fff'],
                                                    'shipped', 'in_transit' => ['class' => 'info', 'bg' => '#17a2b8', 'color' => '#fff'],
                                                    'processing', 'confirmed' => ['class' => 'primary', 'bg' => '#007bff', 'color' => '#fff'],
                                                    'pending' => ['class' => 'warning', 'bg' => '#ffc107', 'color' => '#212529'],
                                                    'cancelled', 'failed' => ['class' => 'danger', 'bg' => '#dc3545', 'color' => '#fff'],
                                                    'returned' => ['class' => 'warning', 'bg' => '#ffc107', 'color' => '#212529'],
                                                    default => ['class' => 'secondary', 'bg' => '#6c757d', 'color' => '#fff']
                                                };
                                            @endphp
                                            <span class="badge badge-{{ $statusConfig['class'] }}" 
                                                  style="background-color: {{ $statusConfig['bg'] }}; color: {{ $statusConfig['color'] }}; font-size: 0.875rem; padding: 0.375rem 0.75rem; display: inline-block;">
                                                {{ ucfirst(str_replace('_', ' ', $traderOrder->fulfillment_status)) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if ($traderOrder->tracking_number)
                                                <span class="text-success">
                                                    <i class="fas fa-check-circle"></i>
                                                    {{ $traderOrder->tracking_number }}
                                                </span><br>
                                                <small class="text-muted">{{ $traderOrder->courier_name }}</small>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.orders.trader-orders.show', $traderOrder->id) }}"
                                                class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-3">
                        {{ $traderOrders->appends(request()->query())->links() }}
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-inbox fa-3x text-gray-300 mb-3"></i>
                        <p class="text-gray-500">No trader orders found.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
