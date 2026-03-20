@extends('admin.layouts.app')

@section('title', 'Trader Order Details - ' . $traderOrder->trader_order_number)

@section('content')
    <div class="container-fluid">
        <!-- Back Button & Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="{{ route('admin.orders.trader-orders.index') }}" class="btn btn-sm btn-secondary mb-2">
                    <i class="fas fa-arrow-left"></i> Back to Trader Orders
                </a>
                <h1 class="h3 mb-0 text-gray-800">Trader Order Details - {{ $traderOrder->trader_order_number }}</h1>
            </div>
            <div>
                @php
                    $headerStatusColors = [
                        'pending' => 'secondary',
                        'confirmed' => 'info',
                        'processing' => 'primary',
                        'shipped' => 'warning',
                        'delivered' => 'success',
                        'cancelled' => 'danger'
                    ];
                    $headerStatusColor = $headerStatusColors[$traderOrder->fulfillment_status] ?? 'secondary';
                @endphp
                <span class="badge rounded-pill bg-{{ $headerStatusColor }} text-white px-4 py-2" style="font-size: 1rem;">
                    <i class="fas fa-circle"></i> {{ ucfirst($traderOrder->fulfillment_status) }}
                </span>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row">
            <!-- Left Column: Order Info -->
            <div class="col-lg-8">
                <!-- Trader Order Summary -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-info text-white">
                        <h6 class="m-0 font-weight-bold">Trader Order Summary</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Trader Order #:</strong> {{ $traderOrder->trader_order_number }}</p>
                                <p><strong>Parent Order #:</strong>
                                    <a href="{{ route('admin.orders.show', $traderOrder->parent_order_id) }}"
                                        class="text-primary">
                                        {{ $traderOrder->parentOrder->order_number }}
                                    </a>
                                </p>
                                <p><strong>Order Date:</strong> {{ $traderOrder->created_at->format('d M Y, h:i A') }}</p>
                                <p><strong>Fulfillment Status:</strong>
                                    @php
                                        $statusColors = [
                                            'pending' => 'secondary',
                                            'confirmed' => 'info',
                                            'processing' => 'primary',
                                            'shipped' => 'warning',
                                            'delivered' => 'success',
                                            'cancelled' => 'danger'
                                        ];
                                        $statusColor = $statusColors[$traderOrder->fulfillment_status] ?? 'secondary';
                                    @endphp
                                    <span class="badge rounded-pill bg-{{ $statusColor }} text-white px-3 py-2" style="font-size: 0.9rem;">
                                        {{ ucfirst($traderOrder->fulfillment_status) }}
                                    </span>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Trader:</strong> {{ $traderOrder->trader->business_name }}</p>
                                <p><strong>Trader Email:</strong> {{ $traderOrder->trader->email }}</p>
                                <p><strong>Trader Phone:</strong>
                                    {{ $traderOrder->trader->mobile_no ?? ($traderOrder->trader->whatsapp_no ?? 'N/A') }}
                                </p>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="font-weight-bold">Buyer Details</h6>
                                <p class="mb-0">
                                    <strong>Name:</strong>
                                    {{ $traderOrder->buyer_details['name'] ?? ($traderOrder->buyer_details['firm_name'] ?? 'N/A') }}<br>
                                    <strong>Email:</strong> {{ $traderOrder->buyer_details['email'] ?? 'N/A' }}<br>
                                    <strong>Phone:</strong> {{ $traderOrder->buyer_details['contact'] ?? 'N/A' }}
                                </p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="font-weight-bold">Shipping Address</h6>
                                <p class="mb-0">
                                    {{ $traderOrder->shipping_address['address_line_1'] ?? 'N/A' }}<br>
                                    {{ $traderOrder->shipping_address['city'] ?? '' }},
                                    {{ $traderOrder->shipping_address['state'] ?? '' }}<br>
                                    {{ $traderOrder->shipping_address['zip_code'] ?? '' }},
                                    {{ $traderOrder->shipping_address['country'] ?? '' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Shipping/Tracking Info -->
                @if ($traderOrder->tracking_number || $traderOrder->shipped_at || $traderOrder->delivered_at)
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Shipping & Tracking Information</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    @if ($traderOrder->tracking_number)
                                        <p><strong>Tracking Number:</strong> {{ $traderOrder->tracking_number }}</p>
                                    @endif
                                    @if ($traderOrder->courier_name)
                                        <p><strong>Courier:</strong> {{ $traderOrder->courier_name }}</p>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    @if ($traderOrder->shipped_at)
                                        <p><strong>Shipped At:</strong>
                                            {{ $traderOrder->shipped_at->format('d M Y, h:i A') }}</p>
                                    @endif
                                    @if ($traderOrder->delivered_at)
                                        <p><strong>Delivered At:</strong>
                                            {{ $traderOrder->delivered_at->format('d M Y, h:i A') }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                            @if ($traderOrder->fulfillment_notes)
                                <hr>
                                <p class="mb-0"><strong>Fulfillment
                                        Notes:</strong><br>{{ $traderOrder->fulfillment_notes }}</p>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Order Items -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Order Items</h6>
                    </div>
                    <div class="card-body">
                        @if ($traderOrder->items->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Product</th>
                                            <th>Inventory</th>
                                            <th>Quantity</th>
                                            <th>Unit Price</th>
                                            <th>Subtotal</th>
                                            <th>Tax</th>
                                            <th>Total</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($traderOrder->items as $item)
                                            <tr>
                                                <td>{{ $item->product_name }}</td>
                                                <td>{{ $item->inventory_display_name }}</td>
                                                <td>{{ $item->quantity }}</td>
                                                <td>₹{{ number_format($item->unit_price, 2) }}</td>
                                                <td>₹{{ number_format($item->subtotal, 2) }}</td>
                                                <td>₹{{ number_format($item->tax_amount, 2) }}</td>
                                                <td>₹{{ number_format($item->total, 2) }}</td>
                                                <td>
                                                    @php
                                                        $itemStatusColors = [
                                                            'pending' => 'secondary',
                                                            'confirmed' => 'info',
                                                            'processing' => 'primary',
                                                            'shipped' => 'warning',
                                                            'delivered' => 'success',
                                                            'cancelled' => 'danger'
                                                        ];
                                                        $itemStatusColor = $itemStatusColors[$item->fulfillment_status] ?? 'secondary';
                                                    @endphp
                                                    <span class="badge rounded-pill bg-{{ $itemStatusColor }} text-white px-3 py-1" style="font-size: 0.85rem;">
                                                        {{ ucfirst($item->fulfillment_status) }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Order Totals -->
                            <div class="row mt-3">
                                <div class="col-md-6 ml-auto">
                                    <table class="table table-sm">
                                        <tr>
                                            <td class="text-right"><strong>Subtotal:</strong></td>
                                            <td class="text-right">₹{{ number_format($traderOrder->subtotal, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td class="text-right"><strong>Tax Amount:</strong></td>
                                            <td class="text-right">₹{{ number_format($traderOrder->tax_amount, 2) }}</td>
                                        </tr>
                                        <tr class="border-top">
                                            <td class="text-right">
                                                <h5><strong>Total Amount:</strong></h5>
                                            </td>
                                            <td class="text-right">
                                                <h5><strong>₹{{ number_format($traderOrder->total_amount, 2) }}</strong>
                                                </h5>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        @else
                            <p class="text-muted">No items found.</p>
                        @endif
                    </div>
                </div>

                <!-- Admin Notes -->
                @if ($traderOrder->admin_notes)
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 bg-warning text-white">
                            <h6 class="m-0 font-weight-bold">Admin Notes (Internal)</h6>
                        </div>
                        <div class="card-body">
                            <p class="mb-0">{{ $traderOrder->admin_notes }}</p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Right Column: Quick Info & Actions -->
            <div class="col-lg-4">
                <!-- Quick Info -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-primary text-white">
                        <h6 class="m-0 font-weight-bold">Quick Information</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <h6 class="font-weight-bold text-info">Order Amount</h6>
                            <h3 class="mb-0">₹{{ number_format($traderOrder->total_amount, 2) }}</h3>
                        </div>
                        <hr>
                        <div class="mb-3">
                            <h6 class="font-weight-bold text-info">Total Items</h6>
                            <h3 class="mb-0">{{ $traderOrder->items->sum('quantity') }}</h3>
                        </div>
                        <hr>
                        <div class="mb-3">
                            <h6 class="font-weight-bold text-info">Fulfillment Progress</h6>
                            @php
                                $progress = match ($traderOrder->fulfillment_status) {
                                    'pending' => 10,
                                    'confirmed' => 30,
                                    'processing' => 50,
                                    'shipped' => 75,
                                    'delivered' => 100,
                                    default => 0,
                                };
                            @endphp
                            <div class="progress">
                                <div class="progress-bar bg-{{ $progress == 100 ? 'success' : 'info' }}" role="progressbar"
                                    style="width: {{ $progress }}%">
                                    {{ $progress }}%
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Timeline -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Timeline</h6>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="fas fa-check-circle text-success"></i>
                                <strong>Created:</strong> {{ $traderOrder->created_at->format('d M Y, h:i A') }}
                            </li>
                            @if ($traderOrder->fulfillment_status != 'pending')
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success"></i>
                                    <strong>Confirmed:</strong> {{ $traderOrder->updated_at->format('d M Y, h:i A') }}
                                </li>
                            @endif
                            @if ($traderOrder->shipped_at)
                                <li class="mb-2">
                                    <i class="fas fa-truck text-info"></i>
                                    <strong>Shipped:</strong> {{ $traderOrder->shipped_at->format('d M Y, h:i A') }}
                                </li>
                            @endif
                            @if ($traderOrder->delivered_at)
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success"></i>
                                    <strong>Delivered:</strong> {{ $traderOrder->delivered_at->format('d M Y, h:i A') }}
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>

                <!-- Related Links -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Related Links</h6>
                    </div>
                    <div class="card-body">
                        <a href="{{ route('admin.orders.show', $traderOrder->parent_order_id) }}"
                            class="btn btn-info btn-block mb-2">
                            <i class="fas fa-shopping-cart"></i> View Parent Order
                        </a>
                        <a href="{{ route('admin.orders.trader-orders.index') }}?trader_id={{ $traderOrder->trader_id }}"
                            class="btn btn-secondary btn-block">
                            <i class="fas fa-store"></i> View All Trader's Orders
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
