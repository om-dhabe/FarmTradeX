@extends('layouts.app')

@section('title', 'Order Confirmed - FarmTradeX')

@section('content')
<div class="container my-5">
    <!-- Success Icon & Message -->
    <div class="row justify-content-center mb-5">
        <div class="col-lg-8 text-center">
            <div class="success-icon mb-4">
                <i class="bi bi-check-circle-fill text-success"></i>
            </div>
            <h1 class="display-4 fw-bold text-success mb-3">Order Confirmed!</h1>
            <p class="lead text-muted mb-4">
                Thank you for your order. Your order has been placed successfully and is being processed.
            </p>
            <div class="alert alert-success d-inline-block">
                <strong>Order Number:</strong> {{ $order->order_number }}
            </div>
        </div>
    </div>

    <!-- Checkout Steps - All Completed -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="checkout-steps">
                <div class="step completed">
                    <div class="step-number"><i class="bi bi-check"></i></div>
                    <div class="step-label">Address</div>
                </div>
                <div class="step-line completed"></div>
                <div class="step completed">
                    <div class="step-number"><i class="bi bi-check"></i></div>
                    <div class="step-label">Review</div>
                </div>
                <div class="step-line completed"></div>
                <div class="step completed">
                    <div class="step-number"><i class="bi bi-check"></i></div>
                    <div class="step-label">Provisional PO</div>
                </div>
                <div class="step-line completed"></div>
                <div class="step completed">
                    <div class="step-number"><i class="bi bi-check"></i></div>
                    <div class="step-label">Confirmation</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Order Details Column -->
        <div class="col-lg-8">
            <!-- Order Information Card -->
            <div class="card hover-shadow transition-all border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 text-primary-custom">
                        <i class="bi bi-receipt me-2"></i> Order Details
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <p class="text-muted mb-1">Order Number</p>
                            <p class="fw-bold mb-0">{{ $order->order_number }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <p class="text-muted mb-1">Order Date</p>
                            <p class="fw-bold mb-0">{{ $order->order_date->format('d M, Y h:i A') }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <p class="text-muted mb-1">Order Status</p>
                            <span class="badge bg-info">{{ $order->status_label }}</span>
                        </div>
                        <div class="col-md-6 mb-3">
                            <p class="text-muted mb-1">Payment Status</p>
                            <span class="badge bg-{{ $order->is_paid ? 'success' : 'warning' }}">
                                {{ $order->is_paid ? 'Paid' : 'Pending Payment' }}
                            </span>
                        </div>
                        @if($order->provisional_po_id)
                        <div class="col-md-6 mb-3">
                            <p class="text-muted mb-1">Provisional PO Number</p>
                            <p class="fw-bold mb-0">{{ $order->provisionalPo->po_number }}</p>
                        </div>
                        @endif
                        <div class="col-md-6 mb-3">
                            <p class="text-muted mb-1">Payment Method</p>
                            <p class="fw-bold mb-0 text-capitalize">{{ str_replace('_', ' ', $order->payment_method) }}
                            </p>
                        </div>
                        @if($order->transaction_id)
                        <div class="col-12 mb-3">
                            <p class="text-muted mb-1">Transaction ID</p>
                            <p class="fw-bold mb-0">{{ $order->transaction_id }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Shipping Address -->
            <div class="card hover-shadow transition-all border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 text-primary-custom">
                        <i class="bi bi-geo-alt me-2"></i> Shipping Address
                    </h5>
                </div>
                <div class="card-body">
                    @php
                    $shippingAddress = is_string($order->shipping_address)
                    ? json_decode($order->shipping_address, true)
                    : $order->shipping_address;
                    @endphp
                    <address class="mb-0">
                        <strong>{{ $shippingAddress['building'] ?? '' }}</strong><br>
                        {{ $shippingAddress['street'] ?? '' }}<br>
                        @if(!empty($shippingAddress['address_line1']))
                        {{ $shippingAddress['address_line1'] }}<br>
                        @endif
                        @if(!empty($shippingAddress['address_line2']))
                        {{ $shippingAddress['address_line2'] }}<br>
                        @endif
                        @if(!empty($shippingAddress['landmark']))
                        <em>Landmark: {{ $shippingAddress['landmark'] }}</em><br>
                        @endif
                        {{ $shippingAddress['city'] ?? '' }}, {{ $shippingAddress['state'] ?? '' }} {{
                        $shippingAddress['zip_code'] ?? '' }}<br>
                        {{ $shippingAddress['country'] ?? '' }}
                    </address>
                </div>
            </div>

            <!-- Order Items by Trader -->
            @foreach($itemsByTrader as $traderId => $traderData)
            <div class="card hover-shadow transition-all border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 text-primary-custom">
                        <i class="bi bi-shop me-2"></i> Supplier: Verified Seller
                    </h5>
                    <small class="text-muted">{{ $traderData['items']->count() }} item(s)</small>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Product</th>
                                    <th>Inventory</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Unit Price</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($traderData['items'] as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($item->product_image)
                                            <img src="{{ asset('storage/' . $item->product_image) }}"
                                                alt="{{ $item->product_name }}" class="rounded me-3"
                                                style="width: 50px; height: 50px; object-fit: cover;">
                                            @endif
                                            <div>
                                                <strong>{{ $item->product_name }}</strong><br>
                                                <small class="text-muted">{{ $item->product_code }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $item->inventory_display_name }}</span>
                                    </td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-end">₹{{ number_format($item->unit_price, 2) }}</td>
                                    <td class="text-end"><strong>₹{{ number_format($item->total, 2) }}</strong></td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="4" class="text-end"><strong>Subtotal:</strong></td>
                                    <td class="text-end"><strong>₹{{ number_format($traderData['subtotal'], 2)
                                            }}</strong></td>
                                </tr>
                                <tr>
                                    <td colspan="4" class="text-end"><strong>Tax:</strong></td>
                                    <td class="text-end"><strong>₹{{ number_format($traderData['tax'], 2) }}</strong>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="4" class="text-end"><strong>Total:</strong></td>
                                    <td class="text-end"><strong class="text-primary-custom">₹{{
                                            number_format($traderData['total'], 2) }}</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Order Summary & Next Steps -->
        <div class="col-lg-4">
            <!-- Order Summary Card -->
            <div class="card hover-shadow transition-all border-0 shadow-sm mb-4 sticky-top" style="top: 20px;">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 text-primary-custom">
                        <i class="bi bi-calculator me-2"></i> Order Summary
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <strong>₹{{ number_format($order->subtotal, 2) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tax:</span>
                        <strong>₹{{ number_format($order->tax_amount, 2) }}</strong>
                    </div>
                    @if($order->discount_amount > 0)
                    <div class="d-flex justify-content-between mb-2 text-success">
                        <span>Discount:</span>
                        <strong>-₹{{ number_format($order->discount_amount, 2) }}</strong>
                    </div>
                    @endif
                    @if($order->shipping_amount > 0)
                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping:</span>
                        <strong>₹{{ number_format($order->shipping_amount, 2) }}</strong>
                    </div>
                    @endif
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Total Amount:</h5>
                        <h4 class="mb-0 text-primary-custom fw-bold">₹{{ number_format($order->total_amount, 2) }}</h4>
                    </div>

                    @if(!$order->is_paid)
                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted">Amount Paid:</span>
                        <strong class="text-success">₹{{ number_format($order->total_paid, 2) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Remaining:</span>
                        <strong class="text-danger">₹{{ number_format($order->remaining_amount, 2) }}</strong>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Next Steps Card -->
            <div class="card border-0 bg-light mb-4">
                <div class="card-body">
                    <h6 class="mb-3"><i class="bi bi-list-check text-primary-custom me-2"></i> What's Next?</h6>
                    <ul class="list-unstyled small mb-0">
                        <li class="mb-3">
                            <i class="bi bi-1-circle-fill text-primary-custom me-2"></i>
                            <strong>Order Confirmation</strong><br>
                            <span class="text-muted ms-4">You'll receive an email confirmation shortly.</span>
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-2-circle-fill text-primary-custom me-2"></i>
                            <strong>Processing</strong><br>
                            <span class="text-muted ms-4">Our suppliers will prepare your items.</span>
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-3-circle-fill text-primary-custom me-2"></i>
                            <strong>Shipping</strong><br>
                            <span class="text-muted ms-4">You'll be notified when items are dispatched.</span>
                        </li>
                        <li class="mb-0">
                            <i class="bi bi-4-circle-fill text-primary-custom me-2"></i>
                            <strong>Delivery</strong><br>
                            <span class="text-muted ms-4">Track your order in real-time.</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="d-grid gap-2">
                <a href="{{ route('trader.orders.show', $order->id) }}" class="btn btn-primary-custom btn-lg">
                    <i class="bi bi-eye me-2"></i> View Order Details
                </a>
                <a href="{{ route('home') }}" class="btn btn-outline-primary-custom">
                    <i class="bi bi-house-door me-2"></i> Continue Shopping
                </a>
            </div>

            <!-- Support Card -->
            <div class="card border-0 bg-light mt-4">
                <div class="card-body">
                    <h6 class="mb-3"><i class="bi bi-headset text-primary-custom me-2"></i> Need Help?</h6>
                    <p class="small text-muted mb-2">
                        If you have any questions about your order, please contact our support team.
                    </p>
                    <a href="#" class="btn btn-sm btn-outline-primary-custom">
                        <i class="bi bi-chat-dots me-2"></i> Contact Support
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Print Order Button (Mobile Fixed) -->
    <div class="d-md-none text-center mt-4">
        <button class="btn btn-outline-primary-custom" onclick="window.print()">
            <i class="bi bi-printer me-2"></i> Print Order
        </button>
    </div>
</div>

@push('styles')
<style>
    .success-icon {
        font-size: 120px;
        animation: scaleIn 0.5s ease-out;
    }

    @keyframes scaleIn {
        from {
            transform: scale(0);
            opacity: 0;
        }

        to {
            transform: scale(1);
            opacity: 1;
        }
    }

    .checkout-steps {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px 0;
    }

    .step {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
    }

    .step-number {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background-color: #e9ecef;
        color: #6c757d;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 1.1rem;
        margin-bottom: 8px;
        transition: all 0.3s ease;
    }

    .step.completed .step-number {
        background-color: var(--primary-color, #28a745);
        color: white;
        animation: checkPulse 0.6s ease-out;
    }

    @keyframes checkPulse {
        0% {
            transform: scale(0.8);
        }

        50% {
            transform: scale(1.1);
        }

        100% {
            transform: scale(1);
        }
    }

    .step-label {
        font-size: 0.85rem;
        color: #6c757d;
        font-weight: 500;
    }

    .step.completed .step-label {
        color: var(--primary-color, #28a745);
        font-weight: 600;
    }

    .step-line {
        width: 80px;
        height: 2px;
        background-color: #e9ecef;
        margin: 0 10px;
        align-self: flex-start;
        margin-top: 22px;
        transition: all 0.3s ease;
    }

    .step-line.completed {
        background-color: var(--primary-color, #28a745);
    }

    @media (max-width: 768px) {
        .success-icon {
            font-size: 80px;
        }

        .checkout-steps {
            overflow-x: auto;
            justify-content: flex-start;
        }

        .step-line {
            width: 40px;
        }

        .step-number {
            width: 35px;
            height: 35px;
            font-size: 0.9rem;
        }

        .step-label {
            font-size: 0.75rem;
        }
    }

    @media print {

        .btn,
        .card-header,
        .sticky-top {
            display: none !important;
        }

        .card {
            border: 1px solid #ddd !important;
            box-shadow: none !important;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // Auto-scroll to top on page load
    window.scrollTo(0, 0);

    // Confetti effect (optional - requires canvas-confetti library)
    // If you have canvas-confetti included, uncomment below:
    /*
    if (typeof confetti !== 'undefined') {
        confetti({
            particleCount: 100,
            spread: 70,
            origin: { y: 0.6 }
        });
    }
    */
</script>
@endpush
@endsection