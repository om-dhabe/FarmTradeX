@extends('buyer.layouts.app')

@section('title', 'Pending Receipts - Buyer Panel')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1 text-gray-800">
                    <i class="fas fa-box text-warning"></i> Pending Receipts
                </h1>
                <p class="text-muted">Confirm receipt of delivered goods to release payment to suppliers</p>
            </div>
            <div>
                <span class="badge bg-warning text-dark fs-6">
                    {{ $pendingOrders->count() }} Pending
                </span>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($pendingOrders->isEmpty())
            <!-- Empty State -->
            <div class="card shadow">
                <div class="card-body text-center py-5">
                    <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                    <h4 class="mt-3">All Caught Up!</h4>
                    <p class="text-muted">You have no pending deliveries to confirm.</p>
                    <a href="{{ route('buyer.orders.index') }}" class="btn btn-primary mt-3">
                        <i class="fas fa-shopping-cart me-2"></i>View All Orders
                    </a>
                </div>
            </div>
        @else
            <!-- Pending Orders List -->
            @foreach ($pendingOrders as $order)
                <div class="card shadow mb-4">
                    <div class="card-header bg-light py-3">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h6 class="mb-0">
                                    <i class="fas fa-file-invoice text-primary me-2"></i>
                                    Order #{{ $order->trader_order_number }}
                                </h6>
                                <small class="text-muted">
                                    <i class="far fa-calendar me-1"></i>
                                    Shipped: {{ $order->shipped_at ? $order->shipped_at->format('d M Y, h:i A') : 'N/A' }}
                                </small>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <span
                                    class="badge bg-{{ $order->needsFollowUp() ? 'danger' : 'warning' }} fs-6">{{ ucfirst($order->fulfillment_status) }}</span>
                                @if ($order->needsFollowUp())
                                    <span class="badge bg-danger ms-2">
                                        <i class="fas fa-exclamation-triangle me-1"></i>Overdue
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <!-- Supplier Info -->
                            <div class="col-md-3">
                                <h6 class="text-primary mb-2">
                                    <i class="fas fa-store me-2"></i>Supplier
                                </h6>
                                <p class="mb-1">
                                    <strong>Verified Seller</strong>
                                </p>
                                <small class="text-muted">
                                    {{ $order->trader->city ?? '' }}, {{ $order->trader->state ?? '' }}
                                </small>
                            </div>

                            <!-- Shipping Info -->
                            <div class="col-md-4">
                                <h6 class="text-primary mb-2">
                                    <i class="fas fa-truck me-2"></i>Shipping Details
                                </h6>
                                @if ($order->tracking_number)
                                    <p class="mb-1">
                                        <strong>Tracking:</strong>
                                        <span class="badge bg-info">{{ $order->tracking_number }}</span>
                                    </p>
                                @endif
                                @if ($order->transport_mode)
                                    <p class="mb-1">
                                        <strong>Transport:</strong> {{ ucfirst($order->transport_mode) }}
                                    </p>
                                @endif
                                @if ($order->vehicle_number)
                                    <p class="mb-1">
                                        <strong>Vehicle:</strong> {{ $order->vehicle_number }}
                                    </p>
                                @endif
                                @if ($order->expected_delivery_date)
                                    <p class="mb-1">
                                        <strong>Expected:</strong>
                                        {{ \Carbon\Carbon::parse($order->expected_delivery_date)->format('d M Y') }}
                                    </p>
                                @endif
                            </div>

                            <!-- Items Summary -->
                            <div class="col-md-3">
                                <h6 class="text-primary mb-2">
                                    <i class="fas fa-boxes me-2"></i>Items
                                </h6>
                                @foreach ($order->items->take(2) as $item)
                                    <p class="mb-1 small">
                                        • {{ $item->product_name }} ({{ $item->quantity }} {{ $item->unit }})
                                    </p>
                                @endforeach
                                @if ($order->items->count() > 2)
                                    <p class="mb-0 small text-muted">
                                        + {{ $order->items->count() - 2 }} more item(s)
                                    </p>
                                @endif
                            </div>

                            <!-- Amount -->
                            <div class="col-md-2 text-md-end">
                                <h6 class="text-primary mb-2">Amount</h6>
                                <h5 class="text-success mb-0">₹{{ number_format($order->total_amount, 2) }}</h5>
                            </div>
                        </div>

                        <!-- Tracking Timeline (if exists) -->
                        @if ($order->tracking_updates)
                            <hr class="my-3">
                            <div class="tracking-timeline">
                                <h6 class="text-primary mb-3">
                                    <i class="fas fa-route me-2"></i>Tracking History
                                </h6>
                                <div class="timeline-items">
                                    @foreach (array_slice(json_decode($order->tracking_updates, true) ?? [], -3) as $update)
                                        <div class="timeline-item d-flex mb-2">
                                            <div class="timeline-marker me-3">
                                                <i
                                                    class="fas fa-circle text-{{ $update['status'] === 'delivered' ? 'success' : 'info' }} small"></i>
                                            </div>
                                            <div class="timeline-content flex-grow-1">
                                                <span
                                                    class="badge bg-{{ $update['status'] === 'delivered' ? 'success' : 'info' }} mb-1">
                                                    {{ ucfirst($update['status'] ?? 'update') }}
                                                </span>
                                                <p class="mb-0 small">{{ $update['notes'] ?? 'No notes' }}</p>
                                                <small class="text-muted">
                                                    {{ \Carbon\Carbon::parse($update['timestamp'])->diffForHumans() }}
                                                    @if (isset($update['location']))
                                                        • <i class="fas fa-map-marker-alt"></i>
                                                        {{ $update['location'] }}
                                                    @endif
                                                </small>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <a href="{{ route('buyer.shipping.tracking', $order->id) }}"
                                    class="btn btn-sm btn-outline-primary mt-2">
                                    <i class="fas fa-history me-1"></i>View Full Tracking History
                                </a>
                            </div>
                        @endif
                    </div>

                    <div class="card-footer bg-light">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <a href="{{ route('buyer.orders.show', $order->order_id) }}"
                                    class="btn btn-sm btn-outline-secondary">
                                    <i class="fas fa-eye me-1"></i>View Full Order
                                </a>
                                @if ($order->tracking_number)
                                    <a href="{{ route('buyer.shipping.tracking', $order->id) }}"
                                        class="btn btn-sm btn-outline-info ms-2">
                                        <i class="fas fa-map-marked-alt me-1"></i>Track Shipment
                                    </a>
                                @endif
                            </div>
                            <div>
                                <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                    data-bs-target="#confirmModal{{ $order->id }}">
                                    <i class="fas fa-check-circle me-2"></i>Confirm Goods Received
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Confirmation Modal -->
                <div class="modal fade" id="confirmModal{{ $order->id }}" tabindex="-1"
                    aria-labelledby="confirmModalLabel{{ $order->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <form method="POST" action="{{ route('buyer.shipping.confirm-receipt', $order->id) }}">
                                @csrf
                                <div class="modal-header bg-success text-white">
                                    <h5 class="modal-title" id="confirmModalLabel{{ $order->id }}">
                                        <i class="fas fa-check-circle me-2"></i>Confirm Goods Received
                                    </h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle me-2"></i>
                                        <strong>Important:</strong> By confirming receipt, you acknowledge that:
                                        <ul class="mb-0 mt-2">
                                            <li>All items have been delivered</li>
                                            <li>Goods are in acceptable condition</li>
                                            <li>Payment will be released to the supplier</li>
                                        </ul>
                                    </div>

                                    <div class="mb-3">
                                        <h6 class="mb-2">Order Summary</h6>
                                        <p class="mb-1"><strong>Order Number:</strong> {{ $order->trader_order_number }}
                                        </p>
                                        <p class="mb-1"><strong>Supplier:</strong>
                                            Verified Seller</p>
                                        <p class="mb-1"><strong>Amount:</strong> <span
                                                class="text-success fw-bold">₹{{ number_format($order->total_amount, 2) }}</span>
                                        </p>
                                        <p class="mb-1"><strong>Items:</strong> {{ $order->items->count() }} item(s)</p>
                                    </div>

                                    <div class="mb-3">
                                        <label for="notes{{ $order->id }}" class="form-label">
                                            <i class="fas fa-comment me-1"></i>Notes (Optional)
                                        </label>
                                        <textarea name="notes" id="notes{{ $order->id }}" class="form-control" rows="3"
                                            placeholder="Add any notes about the delivery or condition of goods..."></textarea>
                                        <small class="text-muted">These notes will be visible to admin and
                                            supplier.</small>
                                    </div>

                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" name="confirmation"
                                            value="1" id="confirmation{{ $order->id }}" required>
                                        <label class="form-check-label" for="confirmation{{ $order->id }}">
                                            I confirm that I have received all items in good condition and authorize
                                            payment release to the supplier.
                                        </label>
                                    </div>

                                    <div class="alert alert-warning mb-0">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        <strong>Note:</strong> This action cannot be undone. The supplier's payment will
                                        be approved automatically.
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-check me-2"></i>Confirm Receipt & Release Payment
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
@endsection

@push('styles')
    <style>
        .timeline-marker {
            width: 20px;
        }

        .card {
            border: none;
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-2px);
        }

        .badge-notify {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.7;
            }
        }
    </style>
@endpush
