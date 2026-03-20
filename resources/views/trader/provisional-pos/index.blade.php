@extends('layouts.app')

@section('title', 'My Provisional POs - FarmTradeX')

@section('content')
<div class="container my-5">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h1 class="display-5 fw-bold text-primary-custom mb-2">
                        <i class="bi bi-file-earmark-text me-2"></i> Provisional Purchase Orders
                    </h1>
                    <p class="text-muted mb-0">View and manage your provisional POs</p>
                </div>
                <div class="mt-3 mt-md-0">
                    <a href="{{ route('cart.index') }}" class="btn btn-outline-primary-custom">
                        <i class="bi bi-list-check me-2"></i> View Preference List
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-4 col-sm-6 mb-3">
            <div class="card hover-shadow transition-all border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                                <i class="bi bi-file-earmark-text"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-0 text-muted small">Pending POs</h6>
                            <h3 class="mb-0 fw-bold">{{ $stats['pending_pos'] ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-6 mb-3">
            <div class="card hover-shadow transition-all border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="stat-icon bg-success bg-opacity-10 text-success">
                                <i class="bi bi-check-circle"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-0 text-muted small">Converted to Orders</h6>
                            <h3 class="mb-0 fw-bold">{{ $stats['converted_pos'] ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-sm-6 mb-3">
            <div class="card hover-shadow transition-all border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="stat-icon bg-info bg-opacity-10 text-info">
                                <i class="bi bi-currency-rupee"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-0 text-muted small">Total Value</h6>
                            <h3 class="mb-0 fw-bold">₹{{ number_format($stats['total_value'] ?? 0, 0) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card hover-shadow transition-all border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('trader.provisional-pos.index') }}">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">PO Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="1" {{ request('status')=='1' ? 'selected' : '' }}>Pending</option>
                            <option value="2" {{ request('status')=='2' ? 'selected' : '' }}>Paid/Converted</option>
                            <option value="3" {{ request('status')=='3' ? 'selected' : '' }}>Cancelled</option>
                            <option value="4" {{ request('status')=='4' ? 'selected' : '' }}>Expired</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Conversion Status</label>
                        <select name="converted" class="form-select">
                            <option value="">All</option>
                            <option value="yes" {{ request('converted')=='yes' ? 'selected' : '' }}>Converted to Order
                            </option>
                            <option value="no" {{ request('converted')=='no' ? 'selected' : '' }}>Not Converted</option>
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
                        <a href="{{ route('trader.provisional-pos.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle"></i>
                        </a>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-12">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control"
                                placeholder="Search by PO number or product name..." value="{{ request('search') }}">
                            <button type="submit" class="btn btn-outline-primary-custom">
                                <i class="bi bi-search"></i> Search
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Provisional POs List -->
    @if($provisionalPOs->count() > 0)
    <div class="row">
        @foreach($provisionalPOs as $po)
        <div class="col-12 mb-4">
            <div class="card hover-shadow transition-all border-0 shadow-sm
                        {{ $po->isExpired() ? 'border-danger' : '' }}
                        {{ $po->isPaid() ? 'border-success' : '' }}">
                <div class="card-header bg-white border-0 py-3">
                    <div class="row align-items-center">
                        <div class="col-md-3">
                            <small class="text-muted d-block mb-1">PO Number</small>
                            <a href="{{ route('trader.provisional-pos.show', $po->id) }}"
                                class="fw-bold text-primary-custom text-decoration-none">
                                {{ $po->po_number }}
                            </a>
                        </div>
                        <div class="col-md-2">
                            <small class="text-muted d-block mb-1">PO Date</small>
                            <span class="fw-bold">{{ $po->po_date->format('d M, Y') }}</span>
                        </div>
                        <div class="col-md-2">
                            <small class="text-muted d-block mb-1">Expires At</small>
                            <span class="fw-bold {{ $po->isExpired() ? 'text-danger' : '' }}">
                                {{ $po->expires_at->format('h:i A') }}
                                @if($po->isExpired())
                                <i class="bi bi-exclamation-triangle text-danger"></i>
                                @endif
                            </span>
                        </div>
                        <div class="col-md-2">
                            <small class="text-muted d-block mb-1">Status</small>
                            <span
                                class="badge bg-{{ $po->status === 1 ? 'warning' : ($po->status === 2 ? 'success' : ($po->status === 3 ? 'secondary' : 'danger')) }}">
                                {{ $po->status_label }}
                            </span>
                        </div>
                        <div class="col-md-3 text-md-end">
                            <small class="text-muted d-block mb-1">Total Amount</small>
                            <h5 class="mb-0 text-primary-custom fw-bold">₹{{ number_format($po->total_amount, 2) }}</h5>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- PO Items Preview -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <small class="text-muted fw-bold d-block mb-2">Items ({{ $po->items->count() }})</small>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($po->items->take(5) as $item)
                                <span class="badge bg-light text-dark border">
                                    {{ $item->product_name }} ({{ $item->quantity }})
                                </span>
                                @endforeach
                                @if($po->items->count() > 5)
                                <span class="badge bg-light text-dark border">
                                    +{{ $po->items->count() - 5 }} more
                                </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Conversion Info -->
                    @if($po->order_id)
                    <div class="alert alert-success mb-3 small">
                        <i class="bi bi-check-circle-fill me-1"></i>
                        <strong>Converted to Order:</strong>
                        <a href="{{ route('trader.orders.show', $po->order_id) }}" class="alert-link">
                            {{ $po->order->order_number }}
                        </a>
                    </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('trader.provisional-pos.show', $po->id) }}"
                            class="btn btn-sm btn-primary-custom">
                            <i class="bi bi-eye me-1"></i> View Details
                        </a>

                        @if($po->pdf_path)
                        <a href="{{ route('checkout.provisional-po.download', $po->id) }}"
                            class="btn btn-sm btn-outline-primary-custom">
                            <i class="bi bi-file-earmark-pdf me-1"></i> Download PDF
                        </a>
                        <a href="{{ route('checkout.provisional-po.view-pdf', $po->id) }}"
                            class="btn btn-sm btn-outline-primary-custom" target="_blank">
                            <i class="bi bi-eye me-1"></i> View PDF
                        </a>
                        @endif

                        @if($po->isPending() && !$po->isExpired())
                        <a href="{{ route('checkout.provisional-po', $po->id) }}" class="btn btn-sm btn-success">
                            <i class="bi bi-credit-card me-1"></i> Complete Payment
                        </a>
                        @endif

                        @if($po->isPending() && !$po->order_id)
                        <button type="button" class="btn btn-sm btn-outline-danger cancel-po-btn"
                            data-po-id="{{ $po->id }}" data-po-number="{{ $po->po_number }}">
                            <i class="bi bi-x-circle me-1"></i> Cancel PO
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
        {{ $provisionalPOs->links() }}
    </div>
    @else
    <!-- Empty State -->
    <div class="card border-0 shadow-sm">
        <div class="card-body text-center py-5">
            <div class="mb-4">
                <i class="bi bi-file-earmark-x text-muted" style="font-size: 5rem;"></i>
            </div>
            <h4 class="mb-3">No Provisional POs Found</h4>
            <p class="text-muted mb-4">
                @if(request()->hasAny(['status', 'converted', 'from_date', 'to_date', 'search']))
                No provisional POs match your current filters. Try adjusting your search criteria.
                @else
                You haven't created any provisional purchase orders yet. Add items to your preference list and checkout to create
                one.
                @endif
            </p>
            <div class="d-flex gap-2 justify-content-center">
                @if(request()->hasAny(['status', 'converted', 'from_date', 'to_date', 'search']))
                <a href="{{ route('trader.provisional-pos.index') }}" class="btn btn-outline-primary-custom">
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

    .border-danger {
        border-left: 4px solid #dc3545 !important;
    }

    .border-success {
        border-left: 4px solid #28a745 !important;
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
    // Handle PO cancellation
    document.querySelectorAll('.cancel-po-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const poId = this.dataset.poId;
            const poNumber = this.dataset.poNumber;

            Swal.fire({
                title: 'Cancel Provisional PO?',
                html: `Are you sure you want to cancel <strong>${poNumber}</strong>?<br><br>This action cannot be undone.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, cancel it',
                cancelButtonText: 'No, keep it',
                input: 'textarea',
                inputPlaceholder: 'Please provide a reason for cancellation (optional)',
                inputAttributes: {
                    'aria-label': 'Cancellation reason'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    Swal.fire({
                        title: 'Cancelling PO...',
                        text: 'Please wait',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Make AJAX request
                    fetch(`/checkout/provisional-po/${poId}/cancel`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            reason: result.value || null
                        })
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'PO Cancelled',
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
                                    text: data.message || 'Failed to cancel PO',
                                    confirmButtonColor: 'var(--primary-color, #28a745)'
                                });
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'An error occurred while cancelling the PO. Please try again.',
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