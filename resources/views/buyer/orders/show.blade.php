@extends('buyer.layouts.app')

@section('title', 'Order #' . $order->order_number)

@section('content')
    <div class="container-fluid">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house-door me-1"></i>Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('buyer.orders.active') }}">My Orders</a></li>
                <li class="breadcrumb-item active">{{ $order->order_number }}</li>
            </ol>
        </nav>

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Order #{{ $order->order_number }}</h2>
                <p class="text-muted mb-0">Placed on {{ $order->created_at->format('d M, Y h:i A') }}</p>
            </div>
            <a href="{{ route('buyer.orders.active') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i> Back to Orders
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Order Items -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="bi bi-box-seam me-2"></i> Order Items</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Product</th>
                                        <th>Inventory</th>
                                        <th class="text-center">Quantity</th>
                                        <th>Shipment Status</th>
                                        <th class="text-end">Unit Price</th>
                                        <th class="text-end">Tax</th>
                                        <th class="text-end">Total</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order->items as $item)
                                        @php
                                            // Get trader orders for this item
                                            $itemTraderOrders = $order->traderOrders->filter(function($to) use ($item) {
                                                return $to->items->contains('product_id', $item->product_id);
                                            });
                                            
                                            $shippedCount = $itemTraderOrders->where('fulfillment_status', 'shipped')->count();
                                            $deliveredCount = $itemTraderOrders->where('fulfillment_status', 'delivered')->count();
                                            $totalCount = $itemTraderOrders->count();
                                            $notShippedCount = $totalCount - $shippedCount - $deliveredCount;
                                            
                                            // Determine if we can show action button
                                            $hasShipped = $shippedCount > 0 || $deliveredCount > 0;
                                            $allDelivered = $deliveredCount === $totalCount;
                                        @endphp
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if ($item->product && $item->product->image_primary)
                                                        <img src="{{ asset('storage/' . $item->product->image_primary) }}"
                                                            alt="{{ $item->product_name }}" class="rounded me-2"
                                                            style="width: 50px; height: 50px; object-fit: cover;">
                                                    @else
                                                        <div class="bg-light rounded me-2 d-flex align-items-center justify-content-center"
                                                            style="width: 50px; height: 50px;">
                                                            <i class="bi bi-box text-muted"></i>
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <strong>{{ $item->product_name }}</strong><br>
                                                        <small class="text-muted">SKU: {{ $item->product_code }}</small>
                                                        @if ($item->inventory && $item->inventory->packageType)
                                                            <br><small class="text-muted">
                                                                <i class="bi bi-box-seam me-1"></i>{{ $item->inventory->packageType->package_type_name }}
                                                            </small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-info">{{ $item->inventory_display_name }}</span>
                                            </td>
                                            <td class="text-center">
                                                <strong>{{ $item->quantity }}</strong>
                                            </td>
                                            <td>
                                                @if ($allDelivered)
                                                    <span class="badge bg-success">
                                                        <i class="bi bi-check-circle me-1"></i>Shipped
                                                    </span><br>
                                                    <span class="badge bg-success mt-1">
                                                        Acknowledged: {{ $itemTraderOrders->first()->shipped_at ? $itemTraderOrders->first()->shipped_at->format('d M, Y') : 'N/A' }}
                                                    </span>
                                                @elseif ($hasShipped)
                                                    @if ($shippedCount > 0)
                                                        <span class="badge bg-primary">
                                                            <i class="bi bi-truck me-1"></i>{{ $shippedCount }} Shipped
                                                        </span>
                                                    @endif
                                                    @if ($deliveredCount > 0)
                                                        <br><span class="badge bg-success mt-1">
                                                            {{ $deliveredCount }} Delivered
                                                        </span>
                                                    @endif
                                                    @if ($notShippedCount > 0)
                                                        <br><span class="badge bg-secondary mt-1">
                                                            {{ $notShippedCount }} Not Shipped
                                                        </span>
                                                    @endif
                                                @else
                                                    <span class="badge bg-secondary">
                                                        <i class="bi bi-clock me-1"></i>Not Shipped
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="text-end">₹{{ number_format($item->unit_price, 2) }}</td>
                                            <td class="text-end">₹{{ number_format($item->tax_amount, 2) }}</td>
                                            <td class="text-end"><strong>₹{{ number_format($item->total_price, 2) }}</strong></td>
                                            <td class="text-center">
                                                @if ($allDelivered)
                                                    <span class="badge bg-success">
                                                        <i class="bi bi-check-circle me-1"></i>Done
                                                    </span>
                                                @elseif ($hasShipped)
                                                    <a href="{{ route('buyer.shipping.tracking', $order->id) }}" 
                                                       class="btn btn-sm btn-primary">
                                                        <i class="bi bi-geo-alt me-1"></i>Track
                                                    </a>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Shipping Address -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="bi bi-geo-alt me-2"></i> Shipping Address</h5>
                    </div>
                    <div class="card-body">
                        @php
                            $address = is_string($order->shipping_address) ? json_decode($order->shipping_address, true) : $order->shipping_address;
                        @endphp
                        <address class="mb-0">
                            {{ $address['address_line_1'] ?? '' }}<br>
                            @if(!empty($address['address_line_2']))
                                {{ $address['address_line_2'] }}<br>
                            @endif
                            {{ $address['city'] ?? '' }}, {{ $address['state'] ?? '' }} {{ $address['zip_code'] ?? '' }}<br>
                            {{ $address['country'] ?? 'India' }}
                        </address>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Order Summary -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="bi bi-receipt me-2"></i> Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">Order Status</small>
                            <span class="badge bg-{{ $order->order_status === 'pending' ? 'warning' : ($order->order_status === 'processing' ? 'info' : ($order->order_status === 'shipped' ? 'primary' : ($order->order_status === 'delivered' ? 'success' : 'secondary'))) }} fs-6">
                                {{ ucfirst($order->order_status) }}
                            </span>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">Payment Status</small>
                            <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : 'warning' }} fs-6">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">Payment Method</small>
                            <strong>{{ ucfirst(str_replace('_', ' ', $order->payment_method ?? 'N/A')) }}</strong>
                        </div>

                        @if($order->transaction_id)
                            <div class="mb-3">
                                <small class="text-muted d-block mb-1">Transaction ID</small>
                                <code class="small">{{ $order->transaction_id }}</code>
                            </div>
                        @endif

                        <hr>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <strong>₹{{ number_format($order->subtotal, 2) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Tax:</span>
                            <strong>₹{{ number_format($order->tax_amount, 2) }}</strong>
                        </div>
                        @if($order->shipping_charges > 0)
                            <div class="d-flex justify-content-between mb-2">
                                <span>Shipping:</span>
                                <strong>₹{{ number_format($order->shipping_charges, 2) }}</strong>
                            </div>
                        @endif

                        <hr>

                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Total Amount:</h5>
                            <h4 class="mb-0 text-primary fw-bold">₹{{ number_format($order->total_amount, 2) }}</h4>
                        </div>

                        <hr>

                        <!-- Action Buttons -->
                        <div class="d-grid gap-2">
                            @if($order->provisional_po_id)
                                <a href="{{ route('checkout.provisional-po', $order->provisional_po_id) }}" 
                                   class="btn btn-primary">
                                    <i class="bi bi-file-earmark-pdf me-2"></i> Download PO PDF
                                </a>
                            @endif

                            @if(in_array($order->order_status, ['pending', 'confirmed']) && $order->payment_status != 'paid' && !$order->provisional_po_id)
                                <button class="btn btn-danger" onclick="confirmCancelOrder({{ $order->id }})">
                                    <i class="bi bi-x-circle me-2"></i> Cancel Order
                                </button>
                            @endif

                            <button class="btn btn-outline-secondary" onclick="window.print()">
                                <i class="bi bi-printer me-2"></i> Print Order
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Support -->
                <div class="card border-0 bg-light">
                    <div class="card-body">
                        <h6 class="mb-3"><i class="bi bi-headset text-primary me-2"></i> Need Help?</h6>
                        <p class="small text-muted mb-3">
                            Have questions about this order? Contact our support team.
                        </p>
                        <a href="#" class="btn btn-sm btn-outline-primary w-100">
                            <i class="bi bi-chat-dots me-2"></i> Contact Support
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function confirmCancelOrder(orderId) {
    if (confirm('Are you sure you want to cancel this order?')) {
        // Implement cancel order logic
        window.location.href = `/buyer/orders/${orderId}/cancel`;
    }
}
</script>
@endpush
