@extends('trader.layouts.app')

@section('title', 'Trader Dashboard - FarmTradeX')

@section('content')
    <div class="container-fluid">
        <!-- Welcome Section -->
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="mb-2">Welcome back,
                    {{ Auth::guard('trader')->user()->business_name ?? Auth::guard('trader')->user()->name }}!
                </h2>
                <p class="text-muted">Here's what's happening with your business today.</p>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row g-4 mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                                    <i class="bi bi-box-seam fs-4"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="text-muted mb-1">Total Products</h6>
                                <h3 class="mb-0 fw-bold">{{ $stats['total_products'] ?? 0 }}</h3>
                                @if (($stats['pending_approval_products'] ?? 0) > 0)
                                    <small class="text-warning">
                                        <i class="bi bi-clock"></i> {{ $stats['pending_approval_products'] }} pending
                                        approval
                                    </small>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-success bg-opacity-10 text-success rounded-3 p-3">
                                    <i class="bi bi-bag-check fs-4"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="text-muted mb-1">Active Orders</h6>
                                <h3 class="mb-0 fw-bold">{{ $stats['active_supplier_orders'] ?? 0 }}</h3>
                                <small class="text-muted">Total: {{ $stats['total_orders'] ?? 0 }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3">
                                    <i class="bi bi-clock-history fs-4"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="text-muted mb-1">Pending Orders</h6>
                                <h3 class="mb-0 fw-bold">{{ $stats['pending_orders'] ?? 0 }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="bg-info bg-opacity-10 text-info rounded-3 p-3">
                                    <i class="bi bi-currency-rupee fs-4"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="text-muted mb-1">Total Revenue</h6>
                                <h3 class="mb-0 fw-bold">₹{{ number_format($stats['total_revenue'] ?? 0) }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alerts Row -->
        @if (
            (isset($lowStockProducts) && $lowStockProducts->count() > 0) ||
                (isset($expiringProducts) && $expiringProducts->count() > 0))
            <div class="row g-4 mb-4">
                <!-- Low Stock Alert -->
                @if (isset($lowStockProducts) && $lowStockProducts->count() > 0)
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm border-start border-warning border-4">
                            <div class="card-header bg-white py-3">
                                <h5 class="mb-0 text-warning">
                                    <i class="bi bi-exclamation-triangle"></i> Low Stock Alert
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="list-group list-group-flush">
                                    @foreach ($lowStockProducts as $product)
                                        <div class="list-group-item px-0">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <strong>{{ $product->product_name }}</strong>
                                                    <br>
                                                    <small class="text-muted">
                                                        Stock: {{ $product->inventory->sum('available_quantity') }} units
                                                    </small>
                                                </div>
                                                <a href="{{ route('trader.products.edit', $product->id) }}"
                                                    class="btn btn-sm btn-outline-primary">
                                                    Restock
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Expiring Products Alert -->
                @if (isset($expiringProducts) && $expiringProducts->count() > 0)
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm border-start border-danger border-4">
                            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 text-danger">
                                    <i class="bi bi-calendar-x"></i> Expiring Soon
                                </h5>
                                <a href="{{ route('trader.products.expired') }}" class="btn btn-sm btn-outline-danger">
                                    View All
                                </a>
                            </div>
                            <div class="card-body">
                                <div class="list-group list-group-flush">
                                    @foreach ($expiringProducts as $product)
                                        <div class="list-group-item px-0">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <strong>{{ $product->product_name }}</strong>
                                                    <br>
                                                    <small class="text-danger">
                                                        Expires:
                                                        {{ \Carbon\Carbon::parse($product->expires_at)->format('d M Y') }}
                                                        ({{ \Carbon\Carbon::parse($product->expires_at)->diffForHumans() }})
                                                    </small>
                                                </div>
                                                <a href="{{ route('trader.products.expired') }}"
                                                    class="btn btn-sm btn-outline-primary">
                                                    Manage
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        @endif

        <!-- Orders Section -->
        <div class="row g-4 mb-4">
            <!-- Left Column: Orders -->
            <div class="col-xl-8">
                <div class="row g-4">
                    <!-- My Purchase Orders (First) -->
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white py-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0"><i class="bi bi-bag-check me-2 text-success"></i>My Purchase Orders</h5>
                                    <a href="{{ route('trader.orders.index') }}" class="btn btn-sm btn-light">
                                        View All <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                @if (isset($recentPurchaseOrders) && $recentPurchaseOrders->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-hover table-sm mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Order #</th>
                                                    <th>Date</th>
                                                    <th>Items</th>
                                                    <th>Status</th>
                                                    <th class="text-end">Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($recentPurchaseOrders as $order)
                                                    <tr>
                                                        <td>
                                                            <a href="{{ route('trader.orders.show', $order->id) }}"
                                                                class="text-primary fw-bold">{{ $order->order_number }}</a>
                                                        </td>
                                                        <td><small>{{ $order->created_at->format('d M, Y') }}</small></td>
                                                        <td><small>{{ $order->items->count() }} items</small></td>
                                                        <td>
                                                            <span
                                                                class="badge rounded-pill bg-{{ $order->order_status === 'pending'
                                                                    ? 'warning'
                                                                    : ($order->order_status === 'confirmed'
                                                                        ? 'info'
                                                                        : ($order->order_status === 'delivered'
                                                                            ? 'success'
                                                                            : ($order->order_status === 'cancelled'
                                                                                ? 'danger'
                                                                                : 'secondary'))) }}">
                                                                {{ ucfirst($order->order_status) }}
                                                            </span>
                                                        </td>
                                                        <td class="fw-bold text-end">₹{{ number_format((float) $order->total_amount, 2) }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="text-center py-4">
                                        <i class="bi bi-cart-x text-muted" style="font-size: 2.5rem;"></i>
                                        <p class="text-muted mt-2 mb-2">No purchase orders yet</p>
                                        <a href="{{ route('home') }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-shop me-1"></i> Start Browsing
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Orders To Fulfill (Second) -->
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white py-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0"><i class="bi bi-box-seam me-2 text-primary"></i>Orders To Fulfill</h5>
                                    <a href="{{ route('trader.seller-orders.index') }}" class="btn btn-sm btn-light">
                                        View All <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                @if (isset($recentOrders) && $recentOrders->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-hover table-sm mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Order #</th>
                                                    <th>Buyer</th>
                                                    <th>Date</th>
                                                    <th>Status</th>
                                                    <th class="text-end">Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($recentOrders as $order)
                                                    <tr>
                                                        <td>
                                                            <a href="{{ route('trader.seller-orders.show', $order->id) }}"
                                                                class="text-primary fw-bold">{{ $order->trader_order_number }}</a>
                                                        </td>
                                                        <td><small>{{ $order->parentOrder->buyer->name ?? 'N/A' }}</small></td>
                                                        <td><small>{{ $order->created_at->format('d M, Y') }}</small></td>
                                                        <td>
                                                            <span
                                                                class="badge rounded-pill bg-{{ $order->fulfillment_status === 'pending'
                                                                    ? 'warning'
                                                                    : ($order->fulfillment_status === 'confirmed'
                                                                        ? 'info'
                                                                        : ($order->fulfillment_status === 'delivered'
                                                                            ? 'success'
                                                                            : ($order->fulfillment_status === 'cancelled'
                                                                                ? 'danger'
                                                                                : 'secondary'))) }}">
                                                                {{ ucfirst($order->fulfillment_status) }}
                                                            </span>
                                                        </td>
                                                        <td class="fw-bold text-end">₹{{ number_format((float) $order->total_amount, 2) }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="text-center py-4">
                                        <i class="bi bi-bag-x text-muted" style="font-size: 2.5rem;"></i>
                                        <p class="text-muted mt-2">No orders to fulfill yet</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Account Status & Quick Actions -->
            <div class="col-xl-4">
                <!-- Account Status -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">Account Status</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted">Verification Status</span>
                            @if (Auth::guard('trader')->user()->is_approved)
                                <span class="badge bg-success">Approved</span>
                            @else
                                <span class="badge bg-warning">Pending</span>
                            @endif
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Account Status</span>
                            @if (Auth::guard('trader')->user()->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Inactive</span>
                            @endif
                        </div>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('trader.products.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-2"></i> Add Product
                            </a>
                            <a href="{{ route('cart.index') }}" class="btn btn-outline-primary">
                                <i class="bi bi-list-check me-2"></i> Preference List
                            </a>
                            <a href="{{ route('trader.profile.edit') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-person me-2"></i> Profile
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
