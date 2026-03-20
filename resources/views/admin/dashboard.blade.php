@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Dashboard</h1>
    <div class="text-muted" id="current-time-display">
        <i class="bi bi-calendar3"></i>
        <span id="live-date-time">Loading...</span>
    </div>
</div>

<script>
    function updateTime() {
        const now = new Date();
        const options = { 
            weekday: 'long', 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric', 
            hour: '2-digit', 
            minute: '2-digit', 
            second: '2-digit' 
        };
        document.getElementById('live-date-time').innerText = now.toLocaleDateString('en-US', options);
    }
    
    // Update immediately and then every second
    updateTime();
    setInterval(updateTime, 1000);
</script>

<!-- Approvals Section -->
<div class="row mb-4">
    <div class="col-12">
        <h4 class="text-primary-custom mb-3">
            <i class="bi bi-check-circle me-2"></i>
            Approvals
        </h4>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-primary text-white rounded-circle p-3">
                            <i class="bi bi-person-plus fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="fw-semibold">{{ $stats['pending_trader_approvals'] }}</div>
                        <div class="small text-muted">Pending Member Approvals</div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="{{ route('admin.orders.index', ['admin_confirmed' => 'no']) }}" class="btn btn-sm btn-outline-primary w-100">
                    <i class="bi bi-arrow-right me-1"></i>
                    View Details
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-warning text-white rounded-circle p-3">
                            <i class="bi bi-bank fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="fw-semibold">{{ $stats['pending_bank_details_approvals'] }}</div>
                        <div class="small text-muted">Pending Bank Details</div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="{{ route('admin.verifications.index') }}" class="btn btn-sm btn-outline-warning w-100">
                    <i class="bi bi-arrow-right me-1"></i>
                    View Details
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-success text-white rounded-circle p-3">
                            <i class="bi bi-check-circle fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="fw-semibold">{{ $stats['approved_traders'] }}</div>
                        <div class="small text-muted">Approved Traders</div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="{{ route('admin.traders.index') }}" class="btn btn-sm btn-outline-success w-100">
                    <i class="bi bi-arrow-right me-1"></i>
                    View Details
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-danger text-white rounded-circle p-3">
                            <i class="bi bi-x-circle fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="fw-semibold">{{ $stats['rejected_traders'] }}</div>
                        <div class="small text-muted">Rejected Traders</div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="{{ route('admin.traders.index') }}" class="btn btn-sm btn-outline-danger w-100">
                    <i class="bi bi-arrow-right me-1"></i>
                    View Details
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Payments Section -->
<div class="row mb-4">
    <div class="col-12">
        <h4 class="text-primary-custom mb-3">
            <i class="bi bi-credit-card me-2"></i>
            Payments
        </h4>
    </div>
    <div class="col-lg-6 col-md-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-warning text-white rounded-circle p-3">
                            <i class="bi bi-arrow-down-circle fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="fw-semibold">₹{{ number_format($stats['pending_receivables']) }}</div>
                        <div class="small text-muted">Pending Receivables</div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="{{ route('admin.payments.index') }}" class="btn btn-sm btn-outline-warning w-100">
                    <i class="bi bi-arrow-right me-1"></i>
                    View Details
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-6 col-md-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-info text-white rounded-circle p-3">
                            <i class="bi bi-arrow-up-circle fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="fw-semibold">₹{{ number_format($stats['pending_payables']) }}</div>
                        <div class="small text-muted">Pending Payables</div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="{{ route('admin.payments.index') }}" class="btn btn-sm btn-outline-info w-100">
                    <i class="bi bi-arrow-right me-1"></i>
                    View Details
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Items/Products Section -->
<div class="row mb-4">
    <div class="col-12">
        <h4 class="text-primary-custom mb-3">
            <i class="bi bi-box me-2"></i>
            Products & Items
        </h4>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-success text-white rounded-circle p-3">
                            <i class="bi bi-check-square fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="fw-semibold">{{ $stats['active_items'] }}</div>
                        <div class="small text-muted">Active Items</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-warning text-white rounded-circle p-3">
                            <i class="bi bi-clock fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="fw-semibold">{{ $stats['expired_items'] }}</div>
                        <div class="small text-muted">Expired Items</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-primary text-white rounded-circle p-3">
                            <i class="bi bi-check-circle fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="fw-semibold">{{ $stats['approved_items'] }}</div>
                        <div class="small text-muted">Approved Items</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-secondary text-white rounded-circle p-3">
                            <i class="bi bi-x-square fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="fw-semibold">{{ $stats['discontinued_items'] }}</div>
                        <div class="small text-muted">Discontinued Items</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Orders Section -->
<div class="row mb-4">
    <div class="col-12">
        <h4 class="text-primary-custom mb-3">
            <i class="bi bi-cart me-2"></i>
            Orders
        </h4>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-info text-white rounded-circle p-3">
                            <i class="bi bi-cart-check fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="fw-semibold">{{ $stats['active_buyer_orders'] }}</div>
                        <div class="small text-muted">Active Buyer Orders</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-success text-white rounded-circle p-3">
                            <i class="bi bi-truck fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="fw-semibold">{{ $stats['active_supplier_orders'] }}</div>
                        <div class="small text-muted">Active Supplier Orders</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-primary text-white rounded-circle p-3">
                            <i class="bi bi-check-all fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="fw-semibold">{{ $stats['closed_buyer_orders'] }}</div>
                        <div class="small text-muted">Closed Buyer Orders</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-secondary text-white rounded-circle p-3">
                            <i class="bi bi-archive fs-4"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <div class="fw-semibold">{{ $stats['closed_supplier_orders'] }}</div>
                        <div class="small text-muted">Closed Supplier Orders</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions and Recent Activity -->
<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-bottom">
                <h5 class="card-title mb-0">
                    <i class="bi bi-lightning me-2"></i>
                    Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.orders.index', ['admin_confirmed' => 'no']) }}" class="btn btn-outline-primary">
                        <i class="bi bi-check-circle me-2"></i>
                        Review Pending Approvals
                    </a>
                    <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-success">
                        <i class="bi bi-credit-card me-2"></i>
                        Manage Payments
                    </a>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-info">
                        <i class="bi bi-box me-2"></i>
                        Manage Products
                    </a>
                    <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-warning">
                        <i class="bi bi-graph-up me-2"></i>
                        View Reports
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-bottom">
                <h5 class="card-title mb-0">
                    <i class="bi bi-activity me-2"></i>
                    Recent Activity
                </h5>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="d-flex mb-3">
                        <div class="flex-shrink-0">
                            <div class="bg-primary text-white rounded-circle p-2">
                                <i class="bi bi-person-plus fs-6"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="fw-semibold">{{ $stats['recent_registrations'] }} new trader registrations</div>
                            <div class="small text-muted">In the last 24 hours</div>
                        </div>
                    </div>

                    <div class="d-flex mb-3">
                        <div class="flex-shrink-0">
                            <div class="bg-success text-white rounded-circle p-2">
                                <i class="bi bi-cart-check fs-6"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="fw-semibold">{{ $stats['recent_orders'] }} new orders placed</div>
                            <div class="small text-muted">Today</div>
                        </div>
                    </div>

                    <div class="d-flex">
                        <div class="flex-shrink-0">
                            <div class="bg-warning text-white rounded-circle p-2">
                                <i class="bi bi-credit-card fs-6"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="fw-semibold">{{ $stats['recent_payments'] }} payments processed</div>
                            <div class="small text-muted">Today</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection