@extends('buyer.layouts.app')

@section('title', 'Buyer Dashboard - FarmTradeX')

@section('content')
    <div class="container-fluid">
        <!-- Welcome Section -->
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="mb-2">Welcome back, {{ Auth::user()->name }}!</h2>
                <p class="text-muted">Your shopping dashboard at a glance.</p>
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
                                    <i class="bi bi-bag-check fs-4"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="text-muted mb-1">Active Orders</h6>
                                <h3 class="mb-0 fw-bold">{{ $stats['active_orders'] ?? 0 }}</h3>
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
                                <h6 class="text-muted mb-1">Pending Payments</h6>
                                <h3 class="mb-0 fw-bold">{{ $stats['pending_payment_orders'] ?? 0 }}</h3>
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
                                    <i class="bi bi-bag-fill fs-4"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="text-muted mb-1">Total Orders</h6>
                                <h3 class="mb-0 fw-bold">{{ $stats['total_orders'] ?? 0 }}</h3>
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
                                <h6 class="text-muted mb-1">Total Spent</h6>
                                <h3 class="mb-0 fw-bold">₹{{ number_format($stats['total_spent'] ?? 0) }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Recent Purchases -->
            <div class="col-xl-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Recent Purchases</h5>
                            <a href="{{ route('buyer.orders.history') }}" class="btn btn-sm btn-outline-primary">
                                View All <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        @if (isset($recentPurchases) && $recentPurchases->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Order #</th>
                                            <th>Date</th>
                                            <th>Sellers</th>
                                            <th>Status</th>
                                            <th>Amount</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($recentPurchases as $order)
                                            <tr>
                                                <td>
                                                    <a href="{{ route('buyer.orders.show', $order->id) }}"
                                                        class="text-primary fw-bold">{{ $order->order_number }}</a>
                                                </td>
                                                <td>{{ $order->created_at->format('d M, Y') }}</td>
                                                <td>
                                                    <small class="text-muted">
                                                        {{ $order->traderOrders->count() }} seller(s)
                                                    </small>
                                                </td>
                                                <td>
                                                    <span
                                                        class="badge bg-{{ $order->order_status === 'pending'
                                                            ? 'warning'
                                                            : ($order->order_status === 'delivered'
                                                                ? 'success'
                                                                : ($order->order_status === 'cancelled'
                                                                    ? 'danger'
                                                                    : 'info')) }}">
                                                        {{ ucfirst($order->order_status) }}
                                                    </span>
                                                </td>
                                                <td class="fw-bold">₹{{ number_format($order->total_amount, 2) }}</td>
                                                <td>
                                                    <a href="{{ route('buyer.orders.show', $order->id) }}"
                                                        class="btn btn-sm btn-outline-primary">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="bi bi-bag-x text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-3">No purchases yet</p>
                                <a href="{{ route('products.index') }}" class="btn btn-primary">
                                    Start Shopping
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Favorite Products -->
                @if (isset($favoriteProducts) && $favoriteProducts->count() > 0)
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0">Your Favorite Products</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                @foreach ($favoriteProducts as $product)
                                    <div class="col-md-4">
                                        <div class="card h-100">
                                            @if ($product->profile_image)
                                                <img src="{{ Storage::url($product->profile_image) }}" class="card-img-top"
                                                    alt="{{ $product->product_name }}"
                                                    style="height: 150px; object-fit: cover;">
                                            @else
                                                <div class="bg-light d-flex align-items-center justify-content-center"
                                                    style="height: 150px;">
                                                    <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                                                </div>
                                            @endif
                                            <div class="card-body">
                                                <h6 class="card-title">{{ $product->product_name }}</h6>
                                                <p class="card-text small text-muted mb-2">
                                                    Ordered {{ $product->order_items_count }} time(s)
                                                </p>
                                                <a href="{{ route('products.show', $product->id) }}"
                                                    class="btn btn-sm btn-outline-primary w-100">
                                                    View Product
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Quick Actions & Recommendations -->
            <div class="col-xl-4">
                <!-- Quick Actions -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('products.index') }}" class="btn btn-primary">
                                <i class="bi bi-search me-2"></i> Browse Products
                            </a>
                            <a href="{{ route('buyer.orders.active') }}" class="btn btn-outline-primary">
                                <i class="bi bi-bag-check me-2"></i> Active Orders
                            </a>
                            <a href="{{ route('buyer.shipping.pending-receipts') }}" class="btn btn-outline-primary">
                                <i class="bi bi-truck me-2"></i> Pending Receipts
                                @php
                                    $pendingReceiptsCount = \App\Models\TraderOrder::whereHas('parentOrder', function (
                                        $q,
                                    ) {
                                        $q->where('buyer_id', Auth::id());
                                    })
                                        ->where('fulfillment_status', 'shipped')
                                        ->where('goods_received_confirmed', false)
                                        ->count();
                                @endphp
                                @if ($pendingReceiptsCount > 0)
                                    <span class="badge bg-danger ms-2">{{ $pendingReceiptsCount }}</span>
                                @endif
                            </a>
                            <a href="{{ route('buyer.orders.tentative') }}" class="btn btn-outline-warning">
                                <i class="bi bi-clock-history me-2"></i> Tentative Orders
                                @if (($stats['pending_payment_orders'] ?? 0) > 0)
                                    <span class="badge bg-warning ms-2">{{ $stats['pending_payment_orders'] }}</span>
                                @endif
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Account Status -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">Account Status</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted">Email Verified</span>
                                @if (Auth::user()->email_verified_at)
                                    <span class="badge bg-success">Verified</span>
                                @else
                                    <span class="badge bg-warning">Not Verified</span>
                                @endif
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted">Account Status</span>
                                @if (Auth::user()->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </div>
                        </div>
                        <a href="{{ route('buyer.profile.edit') }}" class="btn btn-outline-primary w-100">
                            <i class="bi bi-person me-2"></i> Update Profile
                        </a>
                    </div>
                </div>

                <!-- Recommended Products -->
                @if (isset($recommendedProducts) && $recommendedProducts->count() > 0)
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0">Recommended for You</h5>
                        </div>
                        <div class="card-body">
                            <div class="list-group list-group-flush">
                                @foreach ($recommendedProducts->take(3) as $product)
                                    <a href="{{ route('products.show', $product->id) }}"
                                        class="list-group-item list-group-item-action px-0">
                                        <div class="d-flex align-items-center">
                                            @if ($product->profile_image)
                                                <img src="{{ Storage::url($product->profile_image) }}"
                                                    alt="{{ $product->product_name }}" class="rounded me-3"
                                                    style="width: 60px; height: 60px; object-fit: cover;">
                                            @else
                                                <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center"
                                                    style="width: 60px; height: 60px;">
                                                    <i class="bi bi-image text-muted"></i>
                                                </div>
                                            @endif
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1">{{ Str::limit($product->product_name, 30) }}</h6>
                                                    class="text-muted">Verified Seller</small>
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                            <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-primary w-100 mt-3">
                                View All Products
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
