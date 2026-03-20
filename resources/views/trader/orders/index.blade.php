@extends('layouts.app')

@section('title', 'My Orders - FarmTradeX')

@section('content')
    <div class="container my-5">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h1 class="display-5 fw-bold text-primary-custom mb-2">
                            <i class="bi bi-bag-check me-2"></i> My Orders
                        </h1>
                        <p class="text-muted mb-0">Track and manage all your orders</p>
                    </div>
                    <div class="mt-3 mt-md-0">
                        <a href="{{ route('home') }}" class="btn btn-outline-primary-custom">
                            <i class="bi bi-plus-circle me-2"></i> Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card hover-shadow transition-all border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="stat-icon bg-primary bg-opacity-10 text-primary-custom">
                                    <i class="bi bi-box-seam"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-0 text-muted small">Total Orders</h6>
                                <h3 class="mb-0 fw-bold">{{ $stats['total_orders'] ?? 0 }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card hover-shadow transition-all border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                                    <i class="bi bi-clock-history"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-0 text-muted small">Pending</h6>
                                <h3 class="mb-0 fw-bold">{{ $stats['pending_orders'] ?? 0 }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card hover-shadow transition-all border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="stat-icon bg-success bg-opacity-10 text-success">
                                    <i class="bi bi-check-circle"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-0 text-muted small">Completed</h6>
                                <h3 class="mb-0 fw-bold">{{ $stats['completed_orders'] ?? 0 }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card hover-shadow transition-all border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="stat-icon bg-info bg-opacity-10 text-info">
                                    <i class="bi bi-currency-rupee"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-0 text-muted small">Total Spent</h6>
                                <h3 class="mb-0 fw-bold">₹{{ number_format($stats['total_amount'] ?? 0, 0) }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="card hover-shadow transition-all border-0 shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('trader.orders.index') }}">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Order Status</label>
                            <select name="status" class="form-select">
                                <option value="">All Statuses</option>
                                <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Pending</option>
                                <option value="2" {{ request('status') == '2' ? 'selected' : '' }}>Processing</option>
                                <option value="3" {{ request('status') == '3' ? 'selected' : '' }}>Shipped</option>
                                <option value="4" {{ request('status') == '4' ? 'selected' : '' }}>Delivered</option>
                                <option value="5" {{ request('status') == '5' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Payment Status</label>
                            <select name="payment_status" class="form-select">
                                <option value="">All</option>
                                <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Paid
                                </option>
                                <option value="pending" {{ request('payment_status') == 'pending' ? 'selected' : '' }}>
                                    Pending
                                </option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold">From Date</label>
                            <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold">To Date</label>
                            <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                        </div>
                        <div class="col-md-2 d-flex align-items-end gap-2">
                            <button type="submit" class="btn btn-primary-custom flex-grow-1">
                                <i class="bi bi-funnel me-1"></i> Filter
                            </button>
                            <a href="{{ route('trader.orders.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle"></i>
                            </a>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <div class="input-group">
                                <input type="text" name="search" class="form-control"
                                    placeholder="Search by order number or product name..."
                                    value="{{ request('search') }}">
                                <button type="submit" class="btn btn-outline-primary-custom">
                                    <i class="bi bi-search"></i> Search
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Orders List -->
        @if ($orders->count() > 0)
            <div class="row">
                @foreach ($orders as $order)
                    <div class="col-12 mb-4">
                        <div class="card hover-shadow transition-all border-0 shadow-sm">
                            <div class="card-header bg-white border-0 py-3">
                                <div class="row align-items-center">
                                    <div class="col-md-3">
                                        <small class="text-muted d-block mb-1">Order Number</small>
                                        <a href="{{ route('trader.orders.show', $order->id) }}"
                                            class="fw-bold text-primary-custom text-decoration-none">
                                            {{ $order->order_number }}
                                        </a>
                                    </div>
                                    <div class="col-md-2">
                                        <small class="text-muted d-block mb-1">Order Date</small>
                                        <span class="fw-bold">{{ $order->order_date->format('d M, Y') }}</span>
                                    </div>
                                    <div class="col-md-2">
                                        <small class="text-muted d-block mb-1">Status</small>
                                        <span
                                            class="badge bg-{{ $order->order_status === 'pending' ? 'warning' : ($order->order_status === 'delivered' ? 'success' : ($order->order_status === 'cancelled' ? 'danger' : 'info')) }}">
                                            {{ $order->status_label }}
                                        </span>
                                    </div>
                                    <div class="col-md-2">
                                        <small class="text-muted d-block mb-1">Payment</small>
                                        <span class="badge bg-{{ $order->is_paid ? 'success' : 'warning' }}">
                                            {{ $order->is_paid ? 'Paid' : 'Pending' }}
                                        </span>
                                    </div>
                                    <div class="col-md-3 text-md-end">
                                        <small class="text-muted d-block mb-1">Total Amount</small>
                                        <h5 class="mb-0 text-primary-custom fw-bold">
                                            ₹{{ number_format($order->total_amount, 2) }}
                                        </h5>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <!-- Order Items Preview (first 3 items) -->
                                <div class="row mb-3">
                                    @foreach ($order->items->take(3) as $item)
                                        <div class="col-md-4 mb-2 mb-md-0">
                                            <div class="d-flex align-items-center">
                                                @if ($item->product_image)
                                                    <img src="{{ asset('storage/' . $item->product_image) }}"
                                                        alt="{{ $item->product_name }}" class="rounded me-2"
                                                        style="width: 40px; height: 40px; object-fit: cover;">
                                                @else
                                                    <div class="bg-light rounded me-2 d-flex align-items-center justify-content-center"
                                                        style="width: 40px; height: 40px;">
                                                        <i class="bi bi-box text-muted"></i>
                                                    </div>
                                                @endif
                                                <div class="flex-grow-1">
                                                    <small class="fw-bold d-block text-truncate"
                                                        style="max-width: 200px;">
                                                        {{ $item->product_name }}
                                                    </small>
                                                    <small class="text-muted">Qty: {{ $item->quantity }}</small>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                    @if ($order->items->count() > 3)
                                        <div class="col-md-4">
                                            <small class="text-muted">
                                                <i class="bi bi-plus-circle me-1"></i>
                                                {{ $order->items->count() - 3 }} more item(s)
                                            </small>
                                        </div>
                                    @endif
                                </div>

                                <!-- Action Buttons -->
                                <div class="d-flex gap-2 flex-wrap">
                                    <a href="{{ route('trader.orders.show', $order->id) }}"
                                        class="btn btn-sm btn-primary-custom">
                                        <i class="bi bi-eye me-1"></i> View Details
                                    </a>

                                    @if ($order->provisional_po_id)
                                        <a href="{{ route('checkout.provisional-po.download', $order->provisional_po_id) }}"
                                            class="btn btn-sm btn-outline-primary-custom">
                                            <i class="bi bi-file-earmark-pdf me-1"></i> Download PO
                                        </a>
                                    @endif

                                    @if ($order->canBeCancelled() && !$order->provisional_po_id)
                                        <button type="button" class="btn btn-sm btn-outline-danger cancel-order-btn"
                                            data-order-id="{{ $order->id }}"
                                            data-order-number="{{ $order->order_number }}">
                                            <i class="bi bi-x-circle me-1"></i> Cancel Order
                                        </button>
                                    @endif

                                    @if ($order->order_status === 'shipped')
                                        <button type="button" class="btn btn-sm btn-outline-info">
                                            <i class="bi bi-truck me-1"></i> Track Shipment
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center">
                {{ $orders->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <div class="mb-4">
                        <i class="bi bi-bag-x text-muted" style="font-size: 5rem;"></i>
                    </div>
                    <h4 class="mb-3">No Orders Found</h4>
                    <p class="text-muted mb-4">
                        @if (request()->hasAny(['status', 'payment_status', 'from_date', 'to_date', 'search']))
                            No orders match your current filters. Try adjusting your search criteria.
                        @else
                            You haven't placed any orders yet. Start shopping to see your orders here.
                        @endif
                    </p>
                    <div class="d-flex gap-2 justify-content-center">
                        @if (request()->hasAny(['status', 'payment_status', 'from_date', 'to_date', 'search']))
                            <a href="{{ route('trader.orders.index') }}" class="btn btn-outline-primary-custom">
                                <i class="bi bi-x-circle me-2"></i> Clear Filters
                            </a>
                        @endif
                        <a href="{{ route('home') }}" class="btn btn-primary-custom">
                            <i class="bi bi-shop me-2"></i> Start Browsing
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>

    @push('styles')
        <style>
            .stat-icon {
                width: 50px;
                height: 50px;
                border-radius: 10px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.5rem;
            }

            .card {
                transition: transform 0.2s ease, box-shadow 0.2s ease;
            }

            .card:hover {
                transform: translateY(-2px);
            }

            .hover-shadow:hover {
                box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
            }

            .transition-all {
                transition: all 0.3s ease;
            }

            @media (max-width: 768px) {
                .stat-icon {
                    width: 40px;
                    height: 40px;
                    font-size: 1.2rem;
                }

                .display-5 {
                    font-size: 1.8rem;
                }
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            // Handle order cancellation
            document.querySelectorAll('.cancel-order-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const orderId = this.dataset.orderId;
                    const orderNumber = this.dataset.orderNumber;

                    Swal.fire({
                        title: 'Cancel Order?',
                        html: `Are you sure you want to cancel order <strong>${orderNumber}</strong>?<br><br>This action cannot be undone.`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Yes, cancel it',
                        cancelButtonText: 'No, keep it',
                        input: 'textarea',
                        inputPlaceholder: 'Please provide a reason for cancellation',
                        inputAttributes: {
                            'aria-label': 'Cancellation reason',
                            'required': 'required'
                        },
                        inputValidator: (value) => {
                            if (!value) {
                                return 'Please provide a reason for cancellation'
                            }
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Show loading
                            Swal.fire({
                                title: 'Cancelling Order...',
                                text: 'Please wait',
                                allowOutsideClick: false,
                                allowEscapeKey: false,
                                showConfirmButton: false,
                                didOpen: () => {
                                    Swal.showLoading();
                                }
                            });

                            // Make AJAX request
                            fetch(`/trader/orders/${orderId}/cancel`, {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                        'Accept': 'application/json'
                                    },
                                    body: JSON.stringify({
                                        reason: result.value
                                    })
                                })
                                .then(response => response.json())
                                .then(data => {
                                    if (data.success) {
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Order Cancelled',
                                            text: data.message,
                                            confirmButtonColor: 'var(--primary-color, #28a745)'
                                        }).then(() => {
                                            // Reload page to show updated status
                                            window.location.reload();
                                        });
                                    } else {
                                        Swal.fire({
                                            icon: 'error',
                                            title: 'Error',
                                            text: data.message || 'Failed to cancel order',
                                            confirmButtonColor: 'var(--primary-color, #28a745)'
                                        });
                                    }
                                })
                                .catch(error => {
                                    console.error('Error:', error);
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: 'An error occurred while cancelling the order. Please try again.',
                                        confirmButtonColor: 'var(--primary-color, #28a745)'
                                    });
                                });
                        }
                    });
                });
            });
        </script>
    @endpush
@endsection
