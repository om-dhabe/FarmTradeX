@extends('buyer.layouts.app')

@section('title', 'Shipment Tracking - Order #' . $order->trader_order_number)

@section('content')
    <div class="container-fluid">
        <!-- Back Button & Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="{{ route('buyer.shipping.pending-receipts') }}" class="btn btn-sm btn-secondary mb-2">
                    <i class="fas fa-arrow-left"></i> Back to Pending Receipts
                </a>
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-map-marked-alt text-info"></i> Shipment Tracking
                </h1>
            </div>
        </div>

        <div class="row">
            <!-- Left Column: Tracking Timeline -->
            <div class="col-lg-8">
                <!-- Order Status Card -->
                <div class="card shadow mb-4">
                    <div class="card-header bg-primary text-white py-3">
                        <h6 class="mb-0">
                            <i class="fas fa-box me-2"></i>Order #{{ $order->trader_order_number }}
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-2">
                                    <strong>Status:</strong>
                                    <span
                                        class="badge bg-{{ $order->fulfillment_status === 'delivered' ? 'success' : 'warning' }} fs-6">
                                        {{ ucfirst($order->fulfillment_status) }}
                                    </span>
                                </p>
                                @if ($order->tracking_number)
                                    <p class="mb-2">
                                        <strong>Tracking Number:</strong>
                                        <span class="badge bg-info">{{ $order->tracking_number }}</span>
                                    </p>
                                @endif
                                @if ($order->transport_mode)
                                    <p class="mb-2">
                                        <strong>Transport Mode:</strong> {{ ucfirst($order->transport_mode) }}
                                    </p>
                                @endif
                            </div>
                            <div class="col-md-6">
                                @if ($order->shipped_at)
                                    <p class="mb-2">
                                        <strong>Shipped:</strong> {{ $order->shipped_at->format('d M Y, h:i A') }}
                                    </p>
                                @endif
                                @if ($order->expected_delivery_date)
                                    <p class="mb-2">
                                        <strong>Expected Delivery:</strong>
                                        {{ \Carbon\Carbon::parse($order->expected_delivery_date)->format('d M Y') }}
                                    </p>
                                @endif
                                @if ($order->current_location)
                                    <p class="mb-2">
                                        <strong>Current Location:</strong>
                                        <i class="fas fa-map-marker-alt text-danger"></i>
                                        {{ $order->current_location }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tracking Timeline -->
                <div class="card shadow mb-4">
                    <div class="card-header bg-light py-3">
                        <h6 class="mb-0">
                            <i class="fas fa-route me-2"></i>Tracking History
                        </h6>
                    </div>
                    <div class="card-body">
                        @if ($order->tracking_updates)
                            @php
                                $updates = json_decode($order->tracking_updates, true) ?? [];
                                $updates = array_reverse($updates); // Show latest first
                            @endphp

                            @if (count($updates) > 0)
                                <div class="timeline">
                                    @foreach ($updates as $index => $update)
                                        <div class="timeline-item mb-4">
                                            <div class="row">
                                                <div class="col-auto">
                                                    <div class="timeline-marker bg-{{ $update['status'] === 'delivered' ? 'success' : ($update['status'] === 'dispatched' ? 'primary' : 'info') }} text-white rounded-circle d-flex align-items-center justify-content-center"
                                                        style="width: 50px; height: 50px;">
                                                        <i
                                                            class="fas fa-{{ $update['status'] === 'delivered' ? 'check' : ($update['status'] === 'dispatched' ? 'truck' : 'map-marker-alt') }} fa-lg"></i>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div
                                                        class="card border-start border-3 border-{{ $update['status'] === 'delivered' ? 'success' : ($update['status'] === 'dispatched' ? 'primary' : 'info') }}">
                                                        <div class="card-body">
                                                            <div
                                                                class="d-flex justify-content-between align-items-start mb-2">
                                                                <h6 class="mb-0">
                                                                    <span
                                                                        class="badge bg-{{ $update['status'] === 'delivered' ? 'success' : ($update['status'] === 'dispatched' ? 'primary' : 'info') }}">
                                                                        {{ ucfirst($update['status'] ?? 'Update') }}
                                                                    </span>
                                                                </h6>
                                                                <small class="text-muted">
                                                                    <i class="far fa-clock me-1"></i>
                                                                    {{ \Carbon\Carbon::parse($update['timestamp'])->format('d M Y, h:i A') }}
                                                                </small>
                                                            </div>
                                                            <p class="mb-1">
                                                                {{ $update['notes'] ?? 'No additional notes' }}
                                                            </p>
                                                            @if (isset($update['location']) && $update['location'])
                                                                <p class="mb-0 text-muted small">
                                                                    <i class="fas fa-map-marker-alt text-danger me-1"></i>
                                                                    {{ $update['location'] }}
                                                                </p>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @if ($index < count($updates) - 1)
                                                <div class="row">
                                                    <div class="col-auto">
                                                        <div style="width: 50px; text-align: center;">
                                                            <div
                                                                style="width: 2px; height: 30px; background-color: #dee2e6; margin: 0 auto;">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col"></div>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-info-circle text-muted" style="font-size: 3rem;"></i>
                                    <p class="text-muted mt-3">No tracking updates available yet.</p>
                                </div>
                            @endif
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-info-circle text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-3">No tracking updates available yet.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Column: Order Details -->
            <div class="col-lg-4">
                <!-- Supplier Info -->
                <div class="card shadow mb-4">
                    <div class="card-header bg-light py-3">
                        <h6 class="mb-0">
                            <i class="fas fa-store me-2"></i>Supplier Details
                        </h6>
                    </div>
                    <div class="card-body">
                        <p class="mb-2">
                            <strong>Verified Seller</strong>
                        </p>
                        @if ($order->trader)
                            <p class="mb-1 small text-muted">
                                <i class="fas fa-map-marker-alt me-1"></i>
                                {{ $order->trader->city ?? '' }}, {{ $order->trader->state ?? '' }}
                            </p>
                            @if ($order->trader->phone)
                                <p class="mb-0 small text-muted">
                                    <i class="fas fa-phone me-1"></i>
                                    {{ $order->trader->phone }}
                                </p>
                            @endif
                        @endif
                    </div>
                </div>

                <!-- Transport Details -->
                @if ($order->vehicle_number || $order->driver_name)
                    <div class="card shadow mb-4">
                        <div class="card-header bg-light py-3">
                            <h6 class="mb-0">
                                <i class="fas fa-truck me-2"></i>Transport Details
                            </h6>
                        </div>
                        <div class="card-body">
                            @if ($order->vehicle_number)
                                <p class="mb-2">
                                    <strong>Vehicle:</strong> {{ $order->vehicle_number }}
                                </p>
                            @endif
                            @if ($order->driver_name)
                                <p class="mb-2">
                                    <strong>Driver:</strong> {{ $order->driver_name }}
                                </p>
                            @endif
                            @if ($order->driver_phone)
                                <p class="mb-0">
                                    <strong>Contact:</strong> {{ $order->driver_phone }}
                                </p>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Document Info -->
                @if ($order->transport_document_number)
                    <div class="card shadow mb-4">
                        <div class="card-header bg-light py-3">
                            <h6 class="mb-0">
                                <i class="fas fa-file-alt me-2"></i>Transport Document
                            </h6>
                        </div>
                        <div class="card-body">
                            <p class="mb-2">
                                <strong>Type:</strong> {{ strtoupper($order->transport_document_type ?? 'N/A') }}
                            </p>
                            <p class="mb-2">
                                <strong>Number:</strong>
                                <span class="badge bg-info">{{ $order->transport_document_number }}</span>
                            </p>
                            @if ($order->transport_document_date)
                                <p class="mb-0">
                                    <strong>Date:</strong>
                                    {{ \Carbon\Carbon::parse($order->transport_document_date)->format('d M Y') }}
                                </p>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Order Items -->
                <div class="card shadow mb-4">
                    <div class="card-header bg-light py-3">
                        <h6 class="mb-0">
                            <i class="fas fa-boxes me-2"></i>Order Items
                        </h6>
                    </div>
                    <div class="card-body">
                        @foreach ($order->items as $item)
                            <div class="mb-2 pb-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                                <p class="mb-1">
                                    <strong>{{ $item->product_name }}</strong>
                                </p>
                                <small class="text-muted">
                                    {{ $item->quantity }} {{ $item->unit }} ×
                                    ₹{{ number_format($item->unit_price, 2) }}
                                    = <strong>₹{{ number_format($item->total, 2) }}</strong>
                                </small>
                            </div>
                        @endforeach
                        <hr>
                        <div class="d-flex justify-content-between align-items-center">
                            <strong>Total Amount:</strong>
                            <h5 class="text-success mb-0">₹{{ number_format($order->total_amount, 2) }}</h5>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                @if (!$order->goods_received_confirmed && $order->fulfillment_status === 'shipped')
                    <div class="card shadow mb-4 border-success">
                        <div class="card-body text-center">
                            <i class="fas fa-check-circle text-success" style="font-size: 2rem;"></i>
                            <h6 class="mt-2">Ready to Confirm?</h6>
                            <p class="text-muted small">If you've received all items in good condition, please confirm
                                receipt.</p>
                            <a href="{{ route('buyer.shipping.pending-receipts') }}" class="btn btn-success">
                                <i class="fas fa-check-circle me-2"></i>Confirm Receipt
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .timeline {
            position: relative;
        }

        .timeline-item {
            position: relative;
        }

        .timeline-marker {
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
    </style>
@endpush
