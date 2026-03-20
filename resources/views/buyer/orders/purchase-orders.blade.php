@extends('buyer.layouts.app')

@section('title', 'Purchase Orders')

@section('content')
    <div class="container-fluid">
        <div class="mb-4">
            <h2><i class="fas fa-file-invoice"></i> Purchase Orders</h2>
            <p class="text-muted">View all your confirmed purchase orders</p>
        </div>

        <!-- Filter -->
        <div class="card mb-3">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed
                            </option>
                            <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing
                            </option>
                            <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Shipped</option>
                            <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered
                            </option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>

        @if ($orders->isEmpty())
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-file-invoice fa-4x text-muted mb-3"></i>
                    <h4>No Purchase Orders</h4>
                    <p class="text-muted">You haven't placed any orders yet</p>
                    <a href="{{ route('products.index') }}" class="btn btn-primary mt-3">
                        <i class="fas fa-shopping-cart"></i> Start Shopping
                    </a>
                </div>
            </div>
        @else
            <div class="row">
                @foreach ($orders as $order)
                    <div class="col-md-6 mb-3">
                        <div class="card shadow-sm">
                            <div class="card-header bg-light">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <strong>Order #{{ $order->order_number }}</strong>
                                        <br>
                                        <small class="text-muted">
                                            {{ $order->created_at->format('d M Y') }}
                                        </small>
                                    </div>
                                    <div>
                                        @php
                                            $statusColors = [
                                                'pending' => 'warning',
                                                'confirmed' => 'info',
                                                'processing' => 'primary',
                                                'shipped' => 'success',
                                                'delivered' => 'success',
                                                'completed' => 'success',
                                            ];
                                            $color = $statusColors[$order->order_status] ?? 'secondary';
                                        @endphp
                                        <span class="badge bg-{{ $color }}">
                                            {{ ucfirst($order->order_status) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <!-- PO Details -->
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <small class="text-muted">PO Number:</small>
                                        <br>
                                        <strong>
                                            @if ($order->provisional_po_id)
                                                PO-{{ str_pad($order->provisional_po_id, 6, '0', STR_PAD_LEFT) }}
                                            @else
                                                N/A
                                            @endif
                                        </strong>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted">Items:</small>
                                        <br>
                                        <strong>{{ $order->items->count() }} products</strong>
                                    </div>
                                </div>

                                <!-- Sellers -->
                                @if ($order->traderOrders->count() > 0)
                                    <div class="mb-3">
                                        <small class="text-muted"><i class="fas fa-store"></i> Sellers:</small>
                                        <div class="mt-1">
                                            @foreach ($order->traderOrders as $to)
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <span
                                                        class="small">Verified Seller</span>
                                                    <span class="badge badge-sm bg-{{ $to->getStatusColor() }}">
                                                        {{ ucfirst($to->fulfillment_status) }}
                                                    </span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                <!-- Amount -->
                                <div class="alert alert-light mb-0">
                                    <div class="d-flex justify-content-between">
                                        <strong>Total Amount:</strong>
                                        <h5 class="mb-0 text-primary">₹{{ number_format((float) $order->total_amount, 2) }}
                                        </h5>
                                    </div>
                                    <small class="text-muted">
                                        Payment:
                                        @if ($order->payment_status == 'paid')
                                            <span class="badge bg-success">Paid</span>
                                        @else
                                            <span
                                                class="badge bg-warning text-dark">{{ ucfirst($order->payment_status) }}</span>
                                        @endif
                                    </small>
                                </div>
                            </div>
                            <div class="card-footer bg-white">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('checkout.provisional-po', $order->provisional_po_id) }}"
                                        class="btn btn-sm btn-primary">
                                        <i class="fas fa-eye"></i> View PO
                                    </a>
                                    <div>
                                        @if ($order->provisional_po_id)
                                            <a href="{{ route('checkout.provisional-po.download', $order->provisional_po_id) }}"
                                                class="btn btn-sm btn-secondary">
                                                <i class="fas fa-download"></i> Download PDF
                                            </a>
                                        @endif
                                        @if (in_array($order->order_status, ['shipped', 'delivered']))
                                            <a href="{{ route('buyer.shipping.tracking', $order->id) }}"
                                                class="btn btn-sm btn-info">
                                                <i class="fas fa-map-marker-alt"></i> Track
                                            </a>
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

@endsection
