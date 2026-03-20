@extends('buyer.layouts.app')

@section('title', 'Tentative Orders')

@section('content')
    <div class="container-fluid">
        <div class="mb-4">
            <h2><i class="fas fa-hourglass-half"></i> Tentative Orders</h2>
            <p class="text-muted">Orders pending payment submission</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($orders->isEmpty())
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-clipboard-list fa-4x text-muted mb-3"></i>
                    <h4>No Tentative Orders</h4>
                    <p class="text-muted">All your orders have been paid or processed</p>
                    <a href="{{ route('products.index') }}" class="btn btn-primary mt-3">
                        <i class="fas fa-shopping-cart"></i> Start Shopping
                    </a>
                </div>
            </div>
        @else
            <!-- Info Alert -->
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i>
                <strong>Note:</strong> These orders are awaiting payment confirmation. Please submit payment to proceed.
            </div>

            <div class="row">
                @foreach ($orders as $order)
                    <div class="col-md-6 mb-3">
                        <div class="card shadow-sm {{ $order->cancelled_at ? 'border-danger' : '' }}">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <div>
                                    <strong><i class="fas fa-receipt"></i> Order #{{ $order->order_number }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        Created: {{ $order->created_at->format('d M Y') }}
                                    </small>
                                </div>
                                <div>
                                    @if ($order->cancelled_at)
                                        <span class="badge bg-danger">Cancelled</span>
                                    @elseif($order->payment_status == 'pending')
                                        <span class="badge bg-warning text-dark">Payment Pending</span>
                                    @else
                                        <span class="badge bg-info">{{ ucfirst($order->payment_status) }}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="card-body">
                                <!-- Order Summary -->
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <small class="text-muted">Items:</small>
                                        <br>
                                        <strong>{{ $order->items->count() }} products</strong>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted">Total Amount:</small>
                                        <br>
                                        <strong
                                            class="text-primary">₹{{ number_format((float) $order->total_amount, 2) }}</strong>
                                    </div>
                                </div>

                                <!-- Items Preview -->
                                <div class="mb-3">
                                    <small class="text-muted">Order Items:</small>
                                    <div class="mt-2">
                                        @foreach ($order->items->take(2) as $item)
                                            <div class="d-flex mb-2">
                                                <img src="{{ $item->product->image_primary ?? asset('images/no-image.png') }}"
                                                    class="img-thumbnail me-2"
                                                    style="width: 40px; height: 40px; object-fit: cover;">
                                                <div class="small">
                                                    <strong>{{ $item->product->product_name }}</strong><br>
                                                    <span class="text-muted">
                                                        Qty: {{ $item->quantity }} ×
                                                        ₹{{ number_format((float) $item->unit_price, 2) }}
                                                    </span>
                                                </div>
                                            </div>
                                        @endforeach
                                        @if ($order->items->count() > 2)
                                            <small class="text-muted">
                                                + {{ $order->items->count() - 2 }} more items
                                            </small>
                                        @endif
                                    </div>
                                </div>

                                <!-- Sellers Info -->
                                @if ($order->traderOrders->count() > 0)
                                    <div class="mb-2">
                                        <small class="text-muted">
                                            <i class="fas fa-store"></i> Sellers:
                                            @foreach ($order->traderOrders as $to)
                                                Verified Seller@if (!$loop->last)
                                                    ,
                                                @endif
                                            @endforeach
                                        </small>
                                    </div>
                                @endif

                                <!-- Payment Info -->
                                @if ($order->provisional_po_id)
                                    <div class="alert alert-warning mb-0 mt-3">
                                        <small>
                                            <i class="fas fa-exclamation-triangle"></i>
                                            <strong>Action Required:</strong> Submit payment to confirm this order
                                        </small>
                                    </div>
                                @endif
                            </div>
                            <div class="card-footer bg-white">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <a href="{{ route('checkout.provisional-po', $order->provisional_po_id) }}"
                                            class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i> View Details
                                        </a>
                                    </div>
                                    <div>
                                        @if (!$order->cancelled_at && $order->payment_status == 'pending' && !$order->provisional_po_id)
                                            <a href="{{ route('checkout.provisional-po.payment-request', $order->provisional_po_id) }}"
                                                class="btn btn-sm btn-success">
                                                <i class="fas fa-credit-card"></i> Submit Payment
                                            </a>
                                            <button class="btn btn-sm btn-outline-danger"
                                                onclick="confirmCancelOrder({{ $order->id }})">
                                                <i class="fas fa-times"></i> Cancel
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if ($orders->hasPages())
                <div class="d-flex justify-content-center mt-3">
                    {{ $orders->links() }}
                </div>
            @endif
        @endif
    </div>

    <!-- Cancel Order Modal -->
    <div class="modal fade" id="cancelOrderModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="cancelOrderForm" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Cancel Tentative Order</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to cancel this tentative order?</p>
                        <div class="mb-3">
                            <label class="form-label">Reason for Cancellation</label>
                            <textarea name="cancellation_reason" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="alert alert-warning">
                            <small>
                                <i class="fas fa-exclamation-triangle"></i>
                                This action cannot be undone. The order will be cancelled permanently.
                            </small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-times-circle"></i> Cancel Order
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        function confirmCancelOrder(orderId) {
            const form = document.getElementById('cancelOrderForm');
            form.action = `/buyer/orders/${orderId}/cancel`;
            const modal = new bootstrap.Modal(document.getElementById('cancelOrderModal'));
            modal.show();
        }
    </script>
@endpush
