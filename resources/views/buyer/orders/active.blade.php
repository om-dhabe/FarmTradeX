@extends('buyer.layouts.app')

@section('title', 'Active Orders')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-clock"></i> Active Orders</h2>
            <a href="{{ route('buyer.orders.history') }}" class="btn btn-outline-primary">
                <i class="fas fa-history"></i> View All Orders
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Search Bar -->
        <div class="card mb-3">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-10">
                        <input type="text" name="search" class="form-control"
                            placeholder="Search by Order Number or PO Number" value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search"></i> Search
                        </button>
                    </div>
                </form>
            </div>
        </div>

        @if ($orders->isEmpty())
            <div class="text-center py-5">
                <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
                <h4>No Active Orders</h4>
                <p class="text-muted">You don't have any active orders at the moment</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary mt-3">
                    <i class="fas fa-shopping-cart"></i> Start Shopping
                </a>
            </div>
        @else
            <div class="row">
                @foreach ($orders as $order)
                    <div class="col-12 mb-3">
                        <div class="card shadow-sm">
                            <div class="card-header d-flex justify-content-between align-items-center bg-light">
                                <div>
                                    <strong><i class="fas fa-receipt"></i> Order #{{ $order->order_number }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        <i class="far fa-calendar"></i> {{ $order->created_at->format('d M Y, h:i A') }}
                                    </small>
                                </div>
                                <div>
                                    @if ($order->order_status == 'pending')
                                        <span class="badge bg-warning text-dark"><i class="fas fa-hourglass-half"></i>
                                            Pending</span>
                                    @elseif($order->order_status == 'confirmed')
                                        <span class="badge bg-info"><i class="fas fa-check"></i> Confirmed</span>
                                    @elseif($order->order_status == 'processing')
                                        <span class="badge bg-primary"><i class="fas fa-cog fa-spin"></i> Processing</span>
                                    @elseif($order->order_status == 'shipped')
                                        <span class="badge bg-success"><i class="fas fa-shipping-fast"></i> Shipped</span>
                                    @endif

                                    @if ($order->payment_status == 'paid')
                                        <span class="badge bg-success ms-2"><i class="fas fa-check-circle"></i> Paid</span>
                                    @else
                                        <span class="badge bg-warning text-dark ms-2"><i
                                                class="fas fa-exclamation-circle"></i> Payment Pending</span>
                                    @endif
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-8">
                                        <h6 class="mb-3"><i class="fas fa-box"></i> Order Items
                                            ({{ $order->items->count() }})</h6>
                                        @foreach ($order->items->take(3) as $item)
                                            <div class="d-flex mb-3 align-items-center">
                                                <img src="{{ $item->product->image_primary ?? asset('images/no-image.png') }}"
                                                    class="img-thumbnail me-3"
                                                    style="width: 60px; height: 60px; object-fit: cover;"
                                                    alt="{{ $item->product->product_name }}">
                                                <div class="flex-grow-1">
                                                    <strong>{{ $item->product->product_name }}</strong>
                                                    <br>
                                                    <small class="text-muted">
                                                        Qty: {{ $item->quantity }} {{ $item->unit ?? 'Units' }}
                                                        × ₹{{ number_format($item->unit_price, 2) }}
                                                        = <strong>₹{{ number_format($item->total_price, 2) }}</strong>
                                                    </small>
                                                    <br>
                                                    @if ($item->fulfillment_status)
                                                        <small>
                                                            Status:
                                                            @if ($item->fulfillment_status == 'pending')
                                                                <span
                                                                    class="badge badge-sm bg-warning text-dark">Pending</span>
                                                            @elseif($item->fulfillment_status == 'confirmed')
                                                                <span class="badge badge-sm bg-info">Confirmed</span>
                                                            @elseif($item->fulfillment_status == 'shipped')
                                                                <span class="badge badge-sm bg-success">Shipped</span>
                                                            @elseif($item->fulfillment_status == 'delivered')
                                                                <span class="badge badge-sm bg-success">Delivered</span>
                                                            @endif
                                                        </small>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                        @if ($order->items->count() > 3)
                                            <small class="text-muted">
                                                <i class="fas fa-plus-circle"></i> + {{ $order->items->count() - 3 }} more
                                                items
                                            </small>
                                        @endif

                                        @if ($order->traderOrders->count() > 0)
                                            <div class="mt-3">
                                                <small class="text-muted">
                                                    <i class="fas fa-store"></i> <strong>Sellers:</strong>
                                                    @foreach ($order->traderOrders as $to)
                                                        Verified Seller@if (!$loop->last)
                                                            ,
                                                        @endif
                                                    @endforeach
                                                </small>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card bg-light">
                                            <div class="card-body">
                                                <h6 class="text-muted mb-2">Order Summary</h6>
                                                <div class="d-flex justify-content-between mb-1">
                                                    <small>Subtotal:</small>
                                                    <small>₹{{ number_format($order->subtotal, 2) }}</small>
                                                </div>
                                                @if ($order->tax_amount > 0)
                                                    <div class="d-flex justify-content-between mb-1">
                                                        <small>Tax/GST:</small>
                                                        <small>₹{{ number_format($order->tax_amount, 2) }}</small>
                                                    </div>
                                                @endif
                                                @if ($order->shipping_charges > 0)
                                                    <div class="d-flex justify-content-between mb-1">
                                                        <small>Shipping:</small>
                                                        <small>₹{{ number_format($order->shipping_charges, 2) }}</small>
                                                    </div>
                                                @endif
                                                <hr class="my-2">
                                                <div class="d-flex justify-content-between">
                                                    <strong>Total:</strong>
                                                    <h5 class="mb-0 text-primary">
                                                        ₹{{ number_format($order->total_amount, 2) }}</h5>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-white">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <a href="{{ route('checkout.provisional-po', $order->provisional_po_id) }}"
                                            class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i> View Details
                                        </a>

                                        @if ($order->order_status == 'shipped')
                                            <a href="{{ route('buyer.shipping.tracking', $order->id) }}"
                                                class="btn btn-sm btn-info">
                                                <i class="fas fa-map-marker-alt"></i> Track Shipment
                                            </a>
                                        @endif
                                    </div>

                                    <div>
                                        @if (in_array($order->order_status, ['pending', 'confirmed']) && $order->payment_status != 'paid' && !$order->provisional_po_id)
                                            <button class="btn btn-sm btn-danger"
                                                onclick="confirmCancelOrder({{ $order->id }})">
                                                <i class="fas fa-times-circle"></i> Cancel Order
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
            <div class="d-flex justify-content-center mt-4">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

    <!-- Cancel Order Modal -->
    <div class="modal fade" id="cancelOrderModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="cancelOrderForm" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Cancel Order</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to cancel this order?</p>
                        <div class="mb-3">
                            <label class="form-label">Cancellation Reason</label>
                            <textarea name="cancellation_reason" class="form-control" rows="3" required></textarea>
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
