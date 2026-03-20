@extends('trader.layouts.app')

@section('title', 'My Seller Orders')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">My Seller Orders</h1>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        @endif

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Orders</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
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

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-info shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">In Progress</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    {{ $stats['confirmed'] + $stats['processing'] + $stats['shipped'] }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-cog fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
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

        <!-- Order Tabs -->
        <ul class="nav nav-tabs mb-3" role="tablist">
            <li class="nav-item">
                <a class="nav-link {{ request('tab', 'active') == 'active' ? 'active' : '' }}"
                    href="{{ route('trader.seller-orders.index', array_merge(request()->except('tab', 'page'), ['tab' => 'active'])) }}">
                    <i class="fas fa-clipboard-list"></i> Active Orders
                    <span class="badge badge-primary ml-1">
                        {{ $stats['pending'] + $stats['confirmed'] + $stats['processing'] + $stats['shipped'] }}
                    </span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request('tab') == 'closed' ? 'active' : '' }}"
                    href="{{ route('trader.seller-orders.index', array_merge(request()->except('tab', 'page'), ['tab' => 'closed'])) }}">
                    <i class="fas fa-check-circle"></i> Closed Orders
                    <span class="badge badge-success ml-1">{{ $stats['delivered'] }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request('tab') == 'all' ? 'active' : '' }}"
                    href="{{ route('trader.seller-orders.index', array_merge(request()->except('tab', 'page'), ['tab' => 'all'])) }}">
                    <i class="fas fa-list"></i> All Orders
                    <span class="badge badge-secondary ml-1">{{ $stats['total'] }}</span>
                </a>
            </li>
        </ul>

        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center bg-primary">
                <h6 class="m-0 font-weight-bold text-white">Filters</h6>
                <a href="{{ route('trader.seller-orders.export', request()->all()) }}" class="btn btn-sm btn-success">
                    <i class="fas fa-file-excel"></i> Export to CSV
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('trader.seller-orders.index') }}" method="GET">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Status</label>
                                <select name="status" class="form-control">
                                    <option value="">All Statuses</option>
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending
                                    </option>
                                    <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>
                                        Confirmed</option>
                                    <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>
                                        Processing</option>
                                    <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Shipped
                                    </option>
                                    <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>
                                        Delivered</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>From Date</label>
                                <input type="date" name="from_date" class="form-control"
                                    value="{{ request('from_date') }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>To Date</label>
                                <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Search</label>
                                <input type="text" name="search" class="form-control" placeholder="Order number..."
                                    value="{{ request('search') }}">
                            </div>
                        </div>
                    </div>
                    <div class="text-right">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Apply Filters
                        </button>
                        <a href="{{ route('trader.seller-orders.index') }}" class="btn btn-secondary">
                            <i class="fas fa-redo"></i> Clear
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Orders List -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-primary">
                <h6 class="m-0 font-weight-bold text-white">Orders to Fulfill</h6>
            </div>
            <div class="card-body">
                @if ($traderOrders->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>PO #</th>
                                    <th>Order Date</th>
                                    <th>Buyer</th>
                                    <th>Items</th>
                                    <th>Subtotal</th>
                                    <th>Tax</th>
                                    <th>Total Amount</th>
                                    <th>Status</th>
                                    <th>Tracking</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($traderOrders as $traderOrder)
                                    <tr>
                                        <td>
                                            <strong>{{ $traderOrder->trader_order_number }}</strong><br>
                                            <small class="text-muted">Parent:
                                                {{ $traderOrder->parentOrder->order_number }}</small>
                                        </td>
                                        <td>
                                            @if ($traderOrder->supplier_po_number)
                                                <span class="font-weight-bold text-dark">{{ $traderOrder->supplier_po_number }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>{{ $traderOrder->created_at->format('d M Y') }}</td>
                                        <td>
                                            {{ $traderOrder->buyer_details['business_name'] ?? ($traderOrder->parentOrder->buyer->business_name ?? ($traderOrder->parentOrder->buyer->name ?? 'N/A')) }}<br>
                                            <small class="text-muted">{{ $traderOrder->shipping_address['city'] ?? ($traderOrder->parentOrder->buyer->city ?? '') }}</small>
                                        </td>
                                        <td>{{ $traderOrder->items->count() }} items</td>
                                        <td>₹{{ number_format((float) $traderOrder->subtotal, 2) }}</td>
                                        <td>₹{{ number_format((float) $traderOrder->tax_amount, 2) }}</td>
                                        <td><strong>₹{{ number_format((float) $traderOrder->total_amount, 2) }}</strong>
                                        </td>
                                        <td>
                                            @php
                                                $statusColors = [
                                                    'pending' => 'warning',
                                                    'confirmed' => 'info',
                                                    'processing' => 'primary',
                                                    'shipped' => 'secondary',
                                                    'delivered' => 'success',
                                                    'cancelled' => 'danger'
                                                ];
                                                $color = $statusColors[$traderOrder->fulfillment_status] ?? 'secondary';
                                            @endphp
                                            <span class="font-weight-bold text-{{ $color }} text-uppercase">
                                                {{ $traderOrder->fulfillment_status }}
                                            </span>
                                        </td>
                                        <td>
                                            @if ($traderOrder->tracking_number)
                                                <span class="text-success">{{ $traderOrder->tracking_number }}</span><br>
                                                <small class="text-muted">{{ $traderOrder->courier_name }}</small>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('trader.seller-orders.show', $traderOrder->id) }}"
                                                class="btn btn-sm btn-info mb-1">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                            <a href="{{ route('trader.seller-orders.download-pdf', $traderOrder->id) }}"
                                                class="btn btn-sm btn-danger mb-1">
                                                <i class="fas fa-file-pdf"></i> PDF
                                            </a>
                                            <a href="{{ route('trader.seller-orders.packing-slip', $traderOrder->id) }}"
                                                class="btn btn-sm btn-secondary mb-1" target="_blank">
                                                <i class="fas fa-print"></i> Print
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
                    <div class="text-center py-5">
                        <i class="fas fa-inbox fa-4x text-gray-300 mb-3"></i>
                        <h5 class="text-gray-500">No orders found</h5>
                        <p class="text-muted">Orders will appear here once admin splits buyer orders to you.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
