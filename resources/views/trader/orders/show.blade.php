@extends('layouts.app')

@section('title', 'Order Details - ' . $order->order_number . ' - FarmTradeX')

@section('content')
    <div class="container my-5">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-primary-custom"><i
                            class="bi bi-house-door me-1"></i>Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('trader.orders.index') }}" class="text-primary-custom">My
                        Orders</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $order->order_number }}</li>
            </ol>
        </nav>

        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-start flex-wrap">
                    <div>
                        <h1 class="display-6 fw-bold text-primary-custom mb-2">
                            Order #{{ $order->order_number }}
                        </h1>
                        <p class="text-muted mb-0">
                            Placed on {{ $order->order_date->format('d M, Y h:i A') }}
                        </p>
                    </div>
                    <div class="mt-3 mt-md-0">
                        <a href="{{ route('trader.orders.index') }}" class="btn btn-outline-primary-custom">
                            <i class="bi bi-arrow-left me-2"></i> Back to Orders
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Status Banner -->
        <div class="row mb-4">
            <div class="col-12">
                @if ($order->order_status === 'cancelled')
                    <div class="alert alert-danger d-flex align-items-center" role="alert">
                        <i class="bi bi-x-circle-fill me-3 fs-4"></i>
                        <div>
                            <strong>Order Cancelled</strong>
                            <p class="mb-0 small">This order was cancelled on
                                {{ $order->updated_at->format('d M, Y h:i A') }}
                            </p>
                        </div>
                    </div>
                @elseif($order->order_status === 'delivered')
                    <div class="alert alert-success d-flex align-items-center" role="alert">
                        <i class="bi bi-check-circle-fill me-3 fs-4"></i>
                        <div>
                            <strong>Order Delivered</strong>
                            <p class="mb-0 small">This order was successfully delivered</p>
                        </div>
                    </div>
                @elseif($order->order_status === 'shipped')
                    <div class="alert alert-info d-flex align-items-center" role="alert">
                        <i class="bi bi-truck me-3 fs-4"></i>
                        <div>
                            <strong>Order Shipped</strong>
                            <p class="mb-0 small">Your order is on the way</p>
                        </div>
                    </div>
                @elseif($order->order_status === 'confirmed')
                    <div class="alert alert-info d-flex align-items-center" role="alert">
                        <i class="bi bi-check-circle me-3 fs-4"></i>
                        <div>
                            <strong>Order Confirmed</strong>
                            <p class="mb-0 small">Your order has been confirmed and is being processed</p>
                        </div>
                    </div>
                @else
                    <div class="alert alert-warning d-flex align-items-center" role="alert">
                        <i class="bi bi-clock-history me-3 fs-4"></i>
                        <div>
                            <strong>Order Pending</strong>
                            <p class="mb-0 small">Your order is awaiting confirmation</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Order Items -->
                <div class="card hover-shadow transition-all border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="mb-0 text-primary-custom">
                            <i class="bi bi-box-seam me-2"></i> Order Items
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 60px;"></th>
                                        <th>Product</th>
                                        <th>Inventory</th>
                                        <th class="text-center">Quantity</th>
                                        <th class="text-center">Shipment Status</th>
                                        <th class="text-end">Unit Price</th>
                                        <th class="text-end">Tax</th>
                                        <th class="text-end">Total</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order->items as $item)
                                        <tr>
                                            <td>
                                                @if ($item->product && $item->product->image_primary)
                                                    <img src="{{ asset('storage/' . $item->product->image_primary) }}"
                                                        alt="{{ $item->product_name }}" class="rounded"
                                                        style="width: 50px; height: 50px; object-fit: cover;">
                                                @else
                                                    <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                                        style="width: 50px; height: 50px;">
                                                        <i class="bi bi-box text-muted"></i>
                                                    </div>
                                                @endif
                                            </td>
                                            <td>
                                                <div>
                                                    <strong>{{ $item->product->product_name ?? $item->product_name }}</strong><br>
                                                    <small class="text-muted">Code: {{ $item->product->product_code ?? $item->product_code }}</small>
                                                    @if ($item->inventory && $item->inventory->packageType)
                                                        <br><small class="text-muted">
                                                            <i class="bi bi-box-seam me-1"></i>{{ $item->inventory->packageType->package_type_name }}
                                                        </small>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-info">{{ $item->inventory_display_name }}</span>
                                                @if ($item->fulfillment_status)
                                                    <br><span
                                                        class="badge bg-{{ $item->fulfillment_status === 'confirmed' ? 'success' : ($item->fulfillment_status === 'shipped' ? 'primary' : ($item->fulfillment_status === 'delivered' ? 'success' : 'secondary')) }} mt-1">
                                                        {{ ucfirst($item->fulfillment_status) }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <strong>{{ $item->quantity }}</strong>
                                                @if ($item->shipped_quantity > 0)
                                                    <br><small class="text-muted">Shipped:
                                                        {{ $item->shipped_quantity }}</small>
                                                @endif
                                                @if ($item->delivered_quantity > 0)
                                                    <br><small class="text-success">Delivered:
                                                        {{ $item->delivered_quantity }}</small>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @php
                                                    // Find trader orders for this item that belong to the current buyer
                                                    $currentTraderOrders = $order->traderOrders->filter(function($to) use ($item) {
                                                        return $to->items->contains('product_id', $item->product_id);
                                                    });
                                                    
                                                    // Determine shipment status based on trader orders
                                                    $shippedCount = $currentTraderOrders->where('fulfillment_status', 'shipped')->count();
                                                    $deliveredCount = $currentTraderOrders->where('fulfillment_status', 'delivered')->count();
                                                    $totalCount = $currentTraderOrders->count();
                                                    
                                                    if ($deliveredCount > 0) {
                                                        $shipmentStatus = 'Delivered';
                                                        $statusClass = 'success';
                                                    } elseif ($shippedCount > 0) {
                                                        $shipmentStatus = 'Shipped';
                                                        $statusClass = 'primary';
                                                    } else {
                                                        $shipmentStatus = 'Not Shipped';
                                                        $statusClass = 'secondary';
                                                    }
                                                    
                                                    $traderOrderForItem = $currentTraderOrders->first();
                                                @endphp
                                                <span class="badge bg-{{ $statusClass }}">
                                                    {{ $shipmentStatus }}
                                                </span>
                                                @if ($traderOrderForItem && $traderOrderForItem->goods_received_confirmed)
                                                    <br><small class="text-success mt-1">
                                                        Received: {{ $traderOrderForItem->goods_received_at?->format('d M, Y') ?? 'Confirmed' }}
                                                    </small>
                                                @endif
                                            </td>
                                            <td class="text-end">₹{{ number_format($item->unit_price, 2) }}</td>
                                            <td class="text-end">₹{{ number_format($item->tax_amount, 2) }}</td>
                                            <td class="text-end"><strong>₹{{ number_format($item->total, 2) }}</strong>
                                            </td>
                                            <td class="text-center">
                                                @php
                                                    // Check if current buyer has received this item from any trader
                                                    $isShipped = $traderOrderForItem && in_array($traderOrderForItem->fulfillment_status, ['shipped', 'delivered']);
                                                    $isDelivered = $traderOrderForItem && $traderOrderForItem->fulfillment_status === 'delivered';
                                                    $isReceived = $traderOrderForItem && $traderOrderForItem->goods_received_confirmed;
                                                @endphp
                                                @if ($isReceived)
                                                    <span class="badge bg-success">
                                                        <i class="bi bi-check-circle me-1"></i>Done
                                                    </span>
                                                @elseif ($isShipped)
                                                    <button type="button"
                                                        class="btn btn-success btn-sm acknowledge-btn"
                                                        data-item-id="{{ $item->id }}" data-action="acknowledge"
                                                        data-product-name="{{ $item->product_name }}">
                                                        <i class="bi bi-check-circle me-1"></i>Acknowledge
                                                    </button>
                                                @else
                                                    <span class="text-muted small">-</span>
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
                            <strong class="d-block mb-2">{{ $shippingAddress['building'] ?? '' }}</strong>
                            {{ $shippingAddress['street'] ?? '' }}<br>
                            @if (!empty($shippingAddress['address_line1']))
                                {{ $shippingAddress['address_line1'] }}<br>
                            @endif
                            @if (!empty($shippingAddress['address_line2']))
                                {{ $shippingAddress['address_line2'] }}<br>
                            @endif
                            @if (!empty($shippingAddress['landmark']))
                                <em class="text-muted">Landmark: {{ $shippingAddress['landmark'] }}</em><br>
                            @endif
                            {{ $shippingAddress['city'] ?? '' }}, {{ $shippingAddress['state'] ?? '' }}
                            {{ $shippingAddress['zip_code'] ?? '' }}<br>
                            <strong>{{ $shippingAddress['country'] ?? '' }}</strong>
                        </address>
                    </div>
                </div>

                <!-- Billing Address -->
                <div class="card hover-shadow transition-all border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="mb-0 text-primary-custom">
                            <i class="bi bi-receipt me-2"></i> Billing Address
                        </h5>
                    </div>
                    <div class="card-body">
                        @php
                            $billingAddress = is_string($order->billing_address)
                                ? json_decode($order->billing_address, true)
                                : $order->billing_address;
                        @endphp
                        <address class="mb-0">
                            <strong class="d-block mb-2">{{ $billingAddress['building'] ?? '' }}</strong>
                            {{ $billingAddress['street'] ?? '' }}<br>
                            @if (!empty($billingAddress['address_line1']))
                                {{ $billingAddress['address_line1'] }}<br>
                            @endif
                            @if (!empty($billingAddress['address_line2']))
                                {{ $billingAddress['address_line2'] }}<br>
                            @endif
                            @if (!empty($billingAddress['landmark']))
                                <em class="text-muted">Landmark: {{ $billingAddress['landmark'] }}</em><br>
                            @endif
                            {{ $billingAddress['city'] ?? '' }}, {{ $billingAddress['state'] ?? '' }}
                            {{ $billingAddress['zip_code'] ?? '' }}<br>
                            <strong>{{ $billingAddress['country'] ?? '' }}</strong>
                        </address>
                    </div>
                </div>

                <!-- Order & Logistics Timeline -->
                @php
                    // Combine order status history and trader order logistics events
                    $timelineEvents = collect();
                    
                    // Add order status history
                    foreach ($order->statusHistory as $history) {
                        $timelineEvents->push([
                            'type' => 'order_status',
                            'timestamp' => $history->created_at,
                            'data' => $history
                        ]);
                    }
                    
                    // Add trader order logistics events
                    foreach ($order->traderOrders as $traderOrder) {
                        // Confirmed event
                        if ($traderOrder->created_at) {
                            $timelineEvents->push([
                                'type' => 'trader_order_created',
                                'timestamp' => $traderOrder->created_at,
                                'data' => $traderOrder
                            ]);
                        }
                        
                        // Pickup scheduled
                        if ($traderOrder->pickup_scheduled_at) {
                            $timelineEvents->push([
                                'type' => 'pickup_scheduled',
                                'timestamp' => \Carbon\Carbon::parse($traderOrder->pickup_scheduled_at),
                                'data' => $traderOrder
                            ]);
                        }
                        
                        // Pickup confirmed
                        if ($traderOrder->actual_pickup_at) {
                            $timelineEvents->push([
                                'type' => 'pickup_confirmed',
                                'timestamp' => $traderOrder->actual_pickup_at,
                                'data' => $traderOrder
                            ]);
                        }
                        
                        // Shipped event
                        if ($traderOrder->shipped_at) {
                            $timelineEvents->push([
                                'type' => 'shipment',
                                'timestamp' => $traderOrder->shipped_at,
                                'data' => $traderOrder
                            ]);
                        }
                        
                        // Tracking updates from seller
                        if (!empty($traderOrder->tracking_updates) && is_array($traderOrder->tracking_updates)) {
                            foreach ($traderOrder->tracking_updates as $tracking) {
                                $timelineEvents->push([
                                    'type' => 'tracking_update',
                                    'timestamp' => \Carbon\Carbon::parse($tracking['timestamp'] ?? now()),
                                    'data' => [
                                        'traderOrder' => $traderOrder,
                                        'tracking' => $tracking
                                    ]
                                ]);
                            }
                        }
                        
                        // Delivered event
                        if ($traderOrder->delivered_at) {
                            $timelineEvents->push([
                                'type' => 'delivery',
                                'timestamp' => $traderOrder->delivered_at,
                                'data' => $traderOrder
                            ]);
                        }
                        
                        // Goods received confirmation
                        if ($traderOrder->goods_received_at) {
                            $timelineEvents->push([
                                'type' => 'goods_received',
                                'timestamp' => $traderOrder->goods_received_at,
                                'data' => $traderOrder
                            ]);
                        }
                    }
                    
                    // Sort by timestamp descending
                    $timelineEvents = $timelineEvents->sortByDesc('timestamp');
                @endphp

                @if ($timelineEvents->count() > 0)
                    <div class="card hover-shadow transition-all border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-0 py-3">
                            <h5 class="mb-0 text-primary-custom">
                                <i class="bi bi-clock-history me-2"></i> Order & Logistics Timeline
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="timeline">
                                @foreach ($timelineEvents as $event)
                                    @if ($event['type'] === 'order_status')
                                        @php
                                            $history = $event['data'];
                                            $markerColor = match($history->new_status) {
                                                'cancelled' => 'danger',
                                                'delivered' => 'success',
                                                'shipped' => 'info',
                                                'confirmed' => 'primary',
                                                'pending' => 'warning',
                                                default => 'secondary'
                                            };
                                            $oldStatusLabel = ucfirst($history->old_status ?? 'None');
                                            $newStatusLabel = ucfirst($history->new_status);
                                        @endphp
                                        <div class="timeline-item">
                                            <div class="timeline-marker bg-{{ $markerColor }}"></div>
                                            <div class="timeline-content">
                                                <div class="flex-grow-1">
                                                    <strong class="d-block mb-1">
                                                        <i class="bi bi-box-seam me-1"></i>
                                                        Order Status Changed
                                                    </strong>
                                                    <div class="mb-2">
                                                        <span class="badge bg-light text-dark">{{ $oldStatusLabel }}</span>
                                                        <i class="bi bi-arrow-right mx-2"></i>
                                                        <span class="badge bg-{{ $markerColor }}">{{ $newStatusLabel }}</span>
                                                    </div>
                                                    <p class="text-muted small mb-0">
                                                        <i class="bi bi-clock me-1"></i>
                                                        {{ $history->created_at->format('d M, Y h:i A') }}
                                                        @if ($history->changed_by)
                                                            <span class="text-muted">• by {{ $history->actor_label }}</span>
                                                        @endif
                                                    </p>
                                                    @if ($history->notes)
                                                        <p class="mb-0 mt-2 small text-muted">
                                                            <i class="bi bi-chat-left-text me-1"></i>
                                                            <em>{{ $history->notes }}</em>
                                                        </p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    
                                    @elseif ($event['type'] === 'trader_order_created')
                                        @php
                                            $traderOrder = $event['data'];
                                        @endphp
                                        <div class="timeline-item">
                                            <div class="timeline-marker bg-primary"></div>
                                            <div class="timeline-content">
                                                <div class="flex-grow-1">
                                                    <strong class="d-block mb-1">
                                                        <i class="bi bi-file-earmark-check me-1"></i>
                                                        Supplier Order Created
                                                    </strong>
                                                    <p class="mb-1 small">
                                                        <span class="badge bg-info">{{ $traderOrder->trader_order_number }}</span>
                                                    </p>
                                                    <p class="text-muted small mb-0">
                                                        <i class="bi bi-clock me-1"></i>
                                                        {{ $traderOrder->created_at->format('d M, Y h:i A') }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    
                                    @elseif ($event['type'] === 'shipment')
                                        @php
                                            $traderOrder = $event['data'];
                                        @endphp
                                        <div class="timeline-item">
                                            <div class="timeline-marker bg-info"></div>
                                            <div class="timeline-content">
                                                <div class="flex-grow-1">
                                                    <strong class="d-block mb-1">
                                                        <i class="bi bi-truck me-1"></i>
                                                        Shipment Dispatched
                                                    </strong>
                                                    <p class="mb-1 small">
                                                        <span class="badge bg-info">{{ $traderOrder->trader_order_number }}</span>
                                                        @if ($traderOrder->tracking_number)
                                                            <span class="badge bg-secondary">{{ $traderOrder->tracking_number }}</span>
                                                        @endif
                                                    </p>
                                                    @if ($traderOrder->courier_name)
                                                        <p class="mb-1 small text-muted">
                                                            <i class="bi bi-building me-1"></i>
                                                            Courier: {{ $traderOrder->courier_name }}
                                                        </p>
                                                    @endif
                                                    <p class="text-muted small mb-0">
                                                        <i class="bi bi-clock me-1"></i>
                                                        {{ $traderOrder->shipped_at->format('d M, Y h:i A') }}
                                                    </p>
                                                    @if ($traderOrder->fulfillment_notes)
                                                        <p class="mb-0 mt-2 small text-muted">
                                                            <i class="bi bi-chat-left-text me-1"></i>
                                                            <em>{{ $traderOrder->fulfillment_notes }}</em>
                                                        </p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    
                                    @elseif ($event['type'] === 'delivery')
                                        @php
                                            $traderOrder = $event['data'];
                                        @endphp
                                        <div class="timeline-item">
                                            <div class="timeline-marker bg-success"></div>
                                            <div class="timeline-content">
                                                <div class="flex-grow-1">
                                                    <strong class="d-block mb-1">
                                                        <i class="bi bi-check-circle me-1"></i>
                                                        Delivered
                                                    </strong>
                                                    <p class="mb-1 small">
                                                        <span class="badge bg-success">{{ $traderOrder->trader_order_number }}</span>
                                                    </p>
                                                    <p class="text-muted small mb-0">
                                                        <i class="bi bi-clock me-1"></i>
                                                        {{ $traderOrder->delivered_at->format('d M, Y h:i A') }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    
                                    @elseif ($event['type'] === 'pickup_scheduled')
                                        @php
                                            $traderOrder = $event['data'];
                                        @endphp
                                        <div class="timeline-item">
                                            <div class="timeline-marker bg-warning"></div>
                                            <div class="timeline-content">
                                                <div class="flex-grow-1">
                                                    <strong class="d-block mb-1">
                                                        <i class="bi bi-calendar-check me-1"></i>
                                                        Pickup Scheduled
                                                    </strong>
                                                    <p class="mb-1 small">
                                                        <span class="badge bg-warning">{{ $traderOrder->trader_order_number }}</span>
                                                    </p>
                                                    @if ($traderOrder->carrier_name)
                                                        <p class="mb-1 small text-muted">
                                                            <i class="bi bi-truck me-1"></i>
                                                            Carrier: {{ $traderOrder->carrier_name }}
                                                        </p>
                                                    @endif
                                                    <p class="text-muted small mb-0">
                                                        <i class="bi bi-clock me-1"></i>
                                                        Scheduled for: {{ \Carbon\Carbon::parse($traderOrder->pickup_scheduled_at)->format('d M, Y h:i A') }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    
                                    @elseif ($event['type'] === 'pickup_confirmed')
                                        @php
                                            $traderOrder = $event['data'];
                                        @endphp
                                        <div class="timeline-item">
                                            <div class="timeline-marker bg-primary"></div>
                                            <div class="timeline-content">
                                                <div class="flex-grow-1">
                                                    <strong class="d-block mb-1">
                                                        <i class="bi bi-box-arrow-up me-1"></i>
                                                        Pickup Confirmed
                                                    </strong>
                                                    <p class="mb-1 small">
                                                        <span class="badge bg-primary">{{ $traderOrder->trader_order_number }}</span>
                                                    </p>
                                                    <p class="text-muted small mb-0">
                                                        <i class="bi bi-clock me-1"></i>
                                                        {{ $traderOrder->actual_pickup_at->format('d M, Y h:i A') }}
                                                    </p>
                                                    <p class="mb-0 mt-1 small text-muted">
                                                        <i class="bi bi-info-circle me-1"></i>
                                                        Goods picked up by carrier
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    
                                    @elseif ($event['type'] === 'tracking_update')
                                        @php
                                            $traderOrder = $event['data']['traderOrder'];
                                            $tracking = $event['data']['tracking'];
                                        @endphp
                                        <div class="timeline-item">
                                            <div class="timeline-marker bg-secondary"></div>
                                            <div class="timeline-content">
                                                <div class="flex-grow-1">
                                                    <strong class="d-block mb-1">
                                                        <i class="bi bi-geo-alt me-1"></i>
                                                        Tracking Update
                                                    </strong>
                                                    <p class="mb-1 small">
                                                        <span class="badge bg-secondary">{{ $traderOrder->trader_order_number }}</span>
                                                        @if (!empty($tracking['status']))
                                                            <span class="badge bg-light text-dark">{{ ucfirst($tracking['status']) }}</span>
                                                        @endif
                                                    </p>
                                                    @if (!empty($tracking['message']))
                                                        <p class="mb-1 small">
                                                            <i class="bi bi-chat-dots me-1"></i>
                                                            {{ $tracking['message'] }}
                                                        </p>
                                                    @endif
                                                    @if (!empty($tracking['location']))
                                                        <p class="mb-1 small text-muted">
                                                            <i class="bi bi-pin-map me-1"></i>
                                                            Location: {{ $tracking['location'] }}
                                                        </p>
                                                    @endif
                                                    <p class="text-muted small mb-0">
                                                        <i class="bi bi-clock me-1"></i>
                                                        {{ \Carbon\Carbon::parse($tracking['timestamp'])->format('d M, Y h:i A') }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    
                                    @elseif ($event['type'] === 'goods_received')
                                        @php
                                            $traderOrder = $event['data'];
                                        @endphp
                                        <div class="timeline-item">
                                            <div class="timeline-marker bg-success"></div>
                                            <div class="timeline-content">
                                                <div class="flex-grow-1">
                                                    <strong class="d-block mb-1">
                                                        <i class="bi bi-check-circle-fill me-1"></i>
                                                        Goods Received & Confirmed
                                                    </strong>
                                                    <p class="mb-1 small">
                                                        <span class="badge bg-success">{{ $traderOrder->trader_order_number }}</span>
                                                    </p>
                                                    <p class="text-muted small mb-0">
                                                        <i class="bi bi-clock me-1"></i>
                                                        {{ $traderOrder->goods_received_at->format('d M, Y h:i A') }}
                                                    </p>
                                                    @if ($traderOrder->goods_received_notes)
                                                        <p class="mb-0 mt-2 small text-muted">
                                                            <i class="bi bi-chat-left-text me-1"></i>
                                                            <em>{{ $traderOrder->goods_received_notes }}</em>
                                                        </p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Order Summary -->
                <div class="card hover-shadow transition-all border-0 shadow-sm mb-4 sticky-top" style="top: 80px;">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="mb-0 text-primary-custom">
                            <i class="bi bi-calculator me-2"></i> Order Summary
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">Order Status</small>
                            <span
                                class="badge bg-{{ $order->order_status === 'pending' ? 'warning' : ($order->order_status === 'delivered' ? 'success' : ($order->order_status === 'cancelled' ? 'danger' : 'info')) }} fs-6">
                                {{ $order->status_label }}
                            </span>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">Payment Method</small>
                            <strong class="text-capitalize">{{ str_replace('_', ' ', $order->payment_method) }}</strong>
                        </div>

                        @if ($order->transaction_id)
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
                        @if ($order->discount_amount > 0)
                            <div class="d-flex justify-content-between mb-2 text-success">
                                <span>Discount:</span>
                                <strong>-₹{{ number_format($order->discount_amount, 2) }}</strong>
                            </div>
                        @endif
                        @if ($order->shipping_amount > 0)
                            <div class="d-flex justify-content-between mb-2">
                                <span>Shipping:</span>
                                <strong>₹{{ number_format($order->shipping_amount, 2) }}</strong>
                            </div>
                        @endif

                        <hr>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">Total Amount:</h5>
                            <h4 class="mb-0 text-primary-custom fw-bold">₹{{ number_format($order->total_amount, 2) }}
                            </h4>
                        </div>

                        @if (!$order->is_paid)
                            <div class="alert alert-warning small mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <span>Amount Paid:</span>
                                    <strong class="text-success">₹{{ number_format($order->total_paid, 2) }}</strong>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>Remaining:</span>
                                    <strong class="text-danger">₹{{ number_format($order->remaining_amount, 2) }}</strong>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-success small mb-3">
                                <i class="bi bi-check-circle me-1"></i> Payment Completed
                            </div>
                        @endif

                        <!-- Action Buttons -->
                        <div class="d-grid gap-2">
                            @if ($order->provisional_po_id)
                                <a href="{{ route('checkout.provisional-po.download', $order->provisional_po_id) }}"
                                    class="btn btn-primary-custom">
                                    <i class="bi bi-file-earmark-pdf me-2"></i> Download PO PDF
                                </a>
                            @endif

                            @if ($order->canBeCancelled() && !$order->provisional_po_id)
                                <button type="button" class="btn btn-outline-danger" id="cancelOrderBtn">
                                    <i class="bi bi-x-circle me-2"></i> Cancel Order
                                </button>
                            @endif

                            <button class="btn btn-outline-primary-custom" onclick="window.print()">
                                <i class="bi bi-printer me-2"></i> Print Order
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Support Card -->
                <div class="card border-0 bg-light">
                    <div class="card-body">
                        <h6 class="mb-3"><i class="bi bi-headset text-primary-custom me-2"></i> Need Help?</h6>
                        <p class="small text-muted mb-3">
                            Have questions about this order? Our support team is here to help.
                        </p>
                        <a href="#" class="btn btn-sm btn-outline-primary-custom w-100">
                            <i class="bi bi-chat-dots me-2"></i> Contact Support
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
        <style>
            .hover-shadow:hover {
                box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
            }

            .transition-all {
                transition: all 0.3s ease;
            }

            .timeline {
                position: relative;
                padding-left: 30px;
            }

            .timeline::before {
                content: '';
                position: absolute;
                left: 8px;
                top: 0;
                bottom: 0;
                width: 2px;
                background: #e9ecef;
            }

            .timeline-item {
                position: relative;
                padding-bottom: 20px;
            }

            .timeline-item:last-child {
                padding-bottom: 0;
            }

            .timeline-marker {
                position: absolute;
                left: -26px;
                top: 4px;
                width: 16px;
                height: 16px;
                border-radius: 50%;
                border: 2px solid white;
                box-shadow: 0 0 0 2px #e9ecef;
            }

            .timeline-content {
                background: #f8f9fa;
                padding: 12px;
                border-radius: 8px;
            }

            @media print {

                .btn,
                .sticky-top,
                nav,
                .alert {
                    display: none !important;
                }

                .card {
                    border: 1px solid #ddd !important;
                    box-shadow: none !important;
                    page-break-inside: avoid;
                }

                .col-lg-4 {
                    display: none;
                }

                .col-lg-8 {
                    width: 100%;
                }
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            // Handle order cancellation
            document.getElementById('cancelOrderBtn')?.addEventListener('click', function() {
                Swal.fire({
                    title: 'Cancel Order?',
                    html: `Are you sure you want to cancel order <strong>{{ $order->order_number }}</strong>?<br><br>This action cannot be undone.`,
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
                        fetch('{{ route('trader.orders.cancel', $order->id) }}', {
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

            // Handle delivery acknowledgement
            document.querySelectorAll('.acknowledge-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const itemId = this.getAttribute('data-item-id');
                    const action = this.getAttribute('data-action');
                    const productName = this.getAttribute('data-product-name');

                    Swal.fire({
                        title: 'Acknowledge Delivery',
                        html: `Are you sure you want to <strong>acknowledge</strong> delivery of <strong>${productName}</strong>?<br><br>This will confirm that you have received this item.`,
                        icon: 'success',
                        showCancelButton: true,
                        confirmButtonColor: '#28a745',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Yes, acknowledge',
                        cancelButtonText: 'Cancel',
                        input: 'textarea',
                        inputPlaceholder: 'Optional: Add any notes about the delivery',
                        inputAttributes: {
                            'aria-label': 'Acknowledgement notes'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Show loading
                            Swal.fire({
                                title: 'Acknowledging Delivery...',
                                text: 'Please wait',
                                allowOutsideClick: false,
                                allowEscapeKey: false,
                                showConfirmButton: false,
                                didOpen: () => {
                                    Swal.showLoading();
                                }
                            });

                            // Make AJAX request
                            fetch(`{{ route('trader.orders.acknowledge-delivery', [$order->id, ':item']) }}`
                                    .replace(':item', itemId), {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                            'Accept': 'application/json'
                                        },
                                        body: JSON.stringify({
                                            action: action,
                                            acknowledgement_notes: result.value || ''
                                        })
                                    })
                                .then(response => response.json())
                                .then(data => {
                                    if (data.success) {
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Delivery Acknowledged',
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
                                            text: data.message ||
                                                'Failed to process acknowledgement',
                                            confirmButtonColor: 'var(--primary-color, #28a745)'
                                        });
                                    }
                                })
                                .catch(error => {
                                    console.error('Error:', error);
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: 'An error occurred while processing your request. Please try again.',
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
