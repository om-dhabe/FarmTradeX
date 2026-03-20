@extends('trader.layouts.app')

@section('title', 'Expired Products')

@section('content')
    <div class="container-fluid py-4">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Expired Products Management</h2>
                <p class="text-muted mb-0">Manage products that have expired or are expiring soon</p>
            </div>
            <div>
                <a href="{{ route('trader.products.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Back to Products
                </a>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card border-danger">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Expired Products</h6>
                                <h3 class="mb-0">{{ $stats['expired_count'] }}</h3>
                            </div>
                            <div class="text-danger">
                                <i class="fas fa-exclamation-triangle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-warning">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Expiring in 7 Days</h6>
                                <h3 class="mb-0">{{ $stats['expiring_soon_7_days'] }}</h3>
                            </div>
                            <div class="text-warning">
                                <i class="fas fa-clock fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-info">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Expiring in 30 Days</h6>
                                <h3 class="mb-0">{{ $stats['expiring_soon_30_days'] }}</h3>
                            </div>
                            <div class="text-info">
                                <i class="fas fa-hourglass-half fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('trader.products.expired') }}" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="expired" {{ request('status', 'expired') == 'expired' ? 'selected' : '' }}>
                                Expired Only</option>
                            <option value="expiring_soon" {{ request('status') == 'expiring_soon' ? 'selected' : '' }}>
                                Expiring Soon</option>
                            <option value="all_with_expiry" {{ request('status') == 'all_with_expiry' ? 'selected' : '' }}>
                                All With Expiry</option>
                        </select>
                    </div>

                    @if (request('status') == 'expiring_soon')
                        <div class="col-md-2">
                            <label class="form-label">Days</label>
                            <select name="days" class="form-select">
                                <option value="7" {{ request('days', 7) == 7 ? 'selected' : '' }}>7 Days</option>
                                <option value="15" {{ request('days') == 15 ? 'selected' : '' }}>15 Days</option>
                                <option value="30" {{ request('days') == 30 ? 'selected' : '' }}>30 Days</option>
                                <option value="60" {{ request('days') == 60 ? 'selected' : '' }}>60 Days</option>
                            </select>
                        </div>
                    @endif

                    <div class="col-md-3">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-select">
                            <option value="">All Categories</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->category_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Search</label>
                        <input type="text" name="search" class="form-control" placeholder="Product name, code, HSN..."
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-1 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-filter"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Products List -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    @if (request('status', 'expired') == 'expired')
                        Expired Products
                    @elseif(request('status') == 'expiring_soon')
                        Products Expiring in {{ request('days', 7) }} Days
                    @else
                        All Products with Expiry Date
                    @endif
                    <span class="badge bg-secondary">{{ $products->total() }}</span>
                </h5>
            </div>
            <div class="card-body">
                @if ($products->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th style="width: 60px;">Image</th>
                                    <th>Product Details</th>
                                    <th>Category</th>
                                    <th>Expires At</th>
                                    <th>Status</th>
                                    <th>Inventory</th>
                                    <th style="width: 200px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($products as $product)
                                    <tr>
                                        <td>
                                            @if ($product->image_primary)
                                                <img src="{{ asset('storage/' . $product->image_primary) }}"
                                                    alt="{{ $product->product_name }}" class="img-thumbnail"
                                                    style="width: 50px; height: 50px; object-fit: cover;">
                                            @else
                                                <div class="bg-light d-flex align-items-center justify-content-center"
                                                    style="width: 50px; height: 50px;">
                                                    <i class="fas fa-image text-muted"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $product->product_name }}</strong>
                                                <br>
                                                <small class="text-muted">
                                                    Code: {{ $product->product_code }}
                                                    @if ($product->hsn_code)
                                                        | HSN: {{ $product->hsn_code }}
                                                    @endif
                                                </small>
                                            </div>
                                        </td>
                                        <td>
                                            <span
                                                class="badge bg-info">{{ $product->category->category_name ?? 'N/A' }}</span>
                                            @if ($product->subCategory)
                                                <br><small
                                                    class="text-muted">{{ $product->subCategory->sub_category_name }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $product->expires_at ? $product->expires_at->format('d M Y') : 'N/A' }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $product->expiry_time_human }}</small>
                                                @if ($product->daysUntilExpiry() !== null)
                                                    <br>
                                                    <small
                                                        class="fw-bold {{ $product->daysUntilExpiry() < 0 ? 'text-danger' : 'text-warning' }}">
                                                        ({{ abs($product->daysUntilExpiry()) }} days
                                                        {{ $product->daysUntilExpiry() < 0 ? 'ago' : 'left' }})
                                                    </small>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $product->expiry_status_badge }}">
                                                {{ $product->expiry_status_label }}
                                            </span>
                                            <br>
                                            <span class="badge bg-{{ $product->is_active ? 'success' : 'secondary' }}">
                                                {{ $product->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary">
                                                {{ $product->inventory->count() }} Items
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group-vertical btn-group-sm" role="group">
                                                <!-- Extend Expiry -->
                                                <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#extendModal{{ $product->id }}">
                                                    <i class="fas fa-calendar-plus"></i> Extend
                                                </button>

                                                <!-- Remove Expiry -->
                                                <form action="{{ route('trader.products.remove-expiry', $product->id) }}"
                                                    method="POST" class="d-inline"
                                                    onsubmit="return confirm('Remove expiry date? This will make the product permanent.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-info btn-sm w-100">
                                                        <i class="fas fa-infinity"></i> Remove Expiry
                                                    </button>
                                                </form>

                                                <!-- Edit Product -->
                                                <a href="{{ route('trader.products.edit', $product->id) }}"
                                                    class="btn btn-warning btn-sm">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>

                                                <!-- View Product -->
                                                <a href="{{ route('trader.products.show', $product->id) }}"
                                                    class="btn btn-primary btn-sm">
                                                    <i class="fas fa-eye"></i> View
                                                </a>
                                            </div>

                                            <!-- Extend Expiry Modal -->
                                            <div class="modal fade" id="extendModal{{ $product->id }}" tabindex="-1">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <form
                                                            action="{{ route('trader.products.extend-expiry', $product->id) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('PATCH')
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Extend Expiry:
                                                                    {{ $product->product_name }}</h5>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <p class="text-muted">
                                                                    Current Expiry:
                                                                    <strong>{{ $product->formatted_expiry_date }}</strong>
                                                                </p>
                                                                <div class="mb-3">
                                                                    <label for="days{{ $product->id }}"
                                                                        class="form-label">Extend by (days) <span
                                                                            class="text-danger">*</span></label>
                                                                    <select name="days" id="days{{ $product->id }}"
                                                                        class="form-select" required>
                                                                        <option value="7">7 Days</option>
                                                                        <option value="15">15 Days</option>
                                                                        <option value="30" selected>30 Days</option>
                                                                        <option value="60">60 Days</option>
                                                                        <option value="90">90 Days</option>
                                                                        <option value="180">180 Days</option>
                                                                        <option value="365">365 Days</option>
                                                                    </select>
                                                                </div>
                                                                <div class="alert alert-info mb-0">
                                                                    <i class="fas fa-info-circle"></i>
                                                                    @if ($product->isExpired())
                                                                        New expiry will be calculated from today's date.
                                                                    @else
                                                                        Days will be added to the current expiry date.
                                                                    @endif
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-bs-dismiss="modal">Cancel</button>
                                                                <button type="submit" class="btn btn-success">
                                                                    <i class="fas fa-check"></i> Extend Expiry
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-3">
                        {{ $products->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-calendar-check fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">
                            @if (request('status', 'expired') == 'expired')
                                No expired products found
                            @elseif(request('status') == 'expiring_soon')
                                No products expiring in the selected timeframe
                            @else
                                No products with expiry date found
                            @endif
                        </h5>
                        <p class="text-muted">
                            @if (request('status', 'expired') == 'expired')
                                Great! All your products are active.
                            @else
                                Try adjusting your filters or check back later.
                            @endif
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Success/Error Messages -->
    @if (session('success'))
        <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
            <div class="toast show" role="alert">
                <div class="toast-header bg-success text-white">
                    <i class="fas fa-check-circle me-2"></i>
                    <strong class="me-auto">Success</strong>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                </div>
                <div class="toast-body">
                    {{ session('success') }}
                </div>
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
            <div class="toast show" role="alert">
                <div class="toast-header bg-danger text-white">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong class="me-auto">Error</strong>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                </div>
                <div class="toast-body">
                    {{ session('error') }}
                </div>
            </div>
        </div>
    @endif

    @push('scripts')
        <script>
            // Auto-hide toasts after 5 seconds
            document.addEventListener('DOMContentLoaded', function() {
                const toasts = document.querySelectorAll('.toast');
                toasts.forEach(toast => {
                    setTimeout(() => {
                        toast.classList.remove('show');
                    }, 5000);
                });
            });
        </script>
    @endpush

@endsection
