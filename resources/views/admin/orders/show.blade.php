@extends('admin.layouts.app')

@section('title', 'Order Details - ' . $order->order_number)

@section('content')
    <div class="container-fluid">
        <!-- Back Button & Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-secondary mb-2">
                    <i class="fas fa-arrow-left"></i> Back to Orders
                </a>
                <h1 class="h3 mb-0 text-gray-800">Order Details - {{ $order->order_number }}</h1>
            </div>
            <div>
                @if ($order->split_to_traders)
                    <span class="badge bg-success text-white" style="font-size: 1rem; padding: 0.5rem 1rem;"><i class="fas fa-check-circle"></i> Order Split to
                        Traders</span>
                @elseif($order->admin_confirmed && $order->payment_status == 'paid')
                    <span class="badge bg-warning text-dark" style="font-size: 1rem; padding: 0.5rem 1rem;"><i class="fas fa-exclamation-circle"></i> Ready to Split</span>
                @endif
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="row">
            <!-- Left Column: Order Info & Items -->
            <div class="col-lg-8">
                <!-- Order Summary -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Order Summary</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Order Number:</strong> {{ $order->order_number }}</p>
                                <p><strong>Order Date:</strong>
                                    {{ $order->created_at ? $order->created_at->format('d M Y, h:i A') : 'N/A' }}</p>
                                <p><strong>Order Status:</strong>
                                    <span
                                        class="badge bg-{{ $order->order_status == 'delivered' ? 'success' : ($order->order_status == 'cancelled' ? 'danger' : 'warning') }}">
                                        {{ $order->status_label }}
                                    </span>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Buyer:</strong> {{ $order->buyer->business_name ?? 'N/A' }}</p>
                                <p><strong>Buyer Email:</strong> {{ $order->buyer->email ?? 'N/A' }}</p>
                                <p><strong>Buyer Phone:</strong> {{ $order->buyer->phone ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="font-weight-bold">Shipping Address</h6>
                                <p class="mb-0">
                                    {{ $order->shipping_address['address_line_1'] ?? 'N/A' }}<br>
                                    {{ $order->shipping_address['city'] ?? '' }},
                                    {{ $order->shipping_address['state'] ?? '' }}<br>
                                    {{ $order->shipping_address['zip_code'] ?? '' }},
                                    {{ $order->shipping_address['country'] ?? '' }}
                                </p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="font-weight-bold">Billing Address</h6>
                                <p class="mb-0">
                                    {{ $order->billing_address['address_line_1'] ?? 'N/A' }}<br>
                                    {{ $order->billing_address['city'] ?? '' }},
                                    {{ $order->billing_address['state'] ?? '' }}<br>
                                    {{ $order->billing_address['zip_code'] ?? '' }},
                                    {{ $order->billing_address['country'] ?? '' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Items by Trader -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Order Items (Grouped by Trader)</h6>
                    </div>
                    <div class="card-body">
                        @foreach ($itemsByTrader as $traderId => $items)
                            <div class="mb-4 p-3 border rounded">
                                <h6 class="font-weight-bold text-info">
                                    <i class="fas fa-store"></i> Trader:
                                    {{ $items->first()->trader->business_name ?? 'Unknown' }}
                                </h6>
                                <p class="text-sm text-muted mb-2">
                                    Trader ID: {{ $traderId }} |
                                    Items: {{ $traderTotals[$traderId]['items_count'] }} |
                                    Subtotal: ₹{{ number_format($traderTotals[$traderId]['subtotal'], 2) }} |
                                    Tax: ₹{{ number_format($traderTotals[$traderId]['tax_amount'], 2) }} |
                                    <span class="text-danger">Commission: -₹{{ number_format($traderTotals[$traderId]['commission_amount'], 2) }}</span> |
                                    <strong>Total: ₹{{ number_format($traderTotals[$traderId]['total'], 2) }}</strong>
                                </p>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Product</th>
                                                <th>Inventory</th>
                                                <th>Qty</th>
                                                <th>Unit Price</th>
                                                <th>Subtotal</th>
                                                <th>Tax</th>
                                                <th>Total</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($items as $item)
                                                <tr>
                                                    <td>{{ $item->product_name }}</td>
                                                    <td>{{ $item->inventory_display_name }}</td>
                                                    <td>{{ $item->quantity }}</td>
                                                    <td>₹{{ number_format($item->unit_price, 2) }}</td>
                                                    <td>₹{{ number_format($item->subtotal, 2) }}</td>
                                                    <td>₹{{ number_format($item->tax_amount, 2) }}</td>
                                                    <td>₹{{ number_format($item->total, 2) }}</td>
                                                    <td>
                                                        <span
                                                            class="badge bg-{{ $item->fulfillment_status == 'delivered' ? 'success' : 'warning' }}">
                                                            {{ ucfirst($item->fulfillment_status) }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endforeach

                        <!-- Order Totals -->
                        <div class="row mt-3">
                            <div class="col-md-6 ml-auto">
                                <table class="table table-sm">
                                    <tr>
                                        <td class="text-right"><strong>Subtotal:</strong></td>
                                        <td class="text-right">₹{{ number_format($order->subtotal, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-right"><strong>Tax Amount:</strong></td>
                                        <td class="text-right">₹{{ number_format($order->tax_amount, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-right"><strong>Shipping Charges:</strong></td>
                                        <td class="text-right">₹{{ number_format($order->shipping_charges, 2) }}</td>
                                    </tr>
                                    <tr class="border-top">
                                        <td class="text-right">
                                            <h5><strong>Total Amount:</strong></h5>
                                        </td>
                                        <td class="text-right">
                                            <h5><strong>₹{{ number_format($order->total_amount, 2) }}</strong></h5>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Trader Orders (if split) -->
                @if ($order->split_to_traders && $order->traderOrders->count() > 0)
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 bg-info text-white">
                            <h6 class="m-0 font-weight-bold">Split Trader Orders</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Trader Order #</th>
                                            <th>Trader</th>
                                            <th>Subtotal</th>
                                            <th>Tax</th>
                                            <th>Total Amount</th>
                                            <th>Fulfillment Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($order->traderOrders as $traderOrder)
                                            <tr>
                                                <td>{{ $traderOrder->trader_order_number }}</td>
                                                <td>{{ $traderOrder->trader->business_name }}</td>
                                                <td>₹{{ number_format($traderOrder->subtotal, 2) }}</td>
                                                <td>₹{{ number_format($traderOrder->tax_amount, 2) }}</td>
                                                <td><strong>₹{{ number_format($traderOrder->total_amount, 2) }}</strong>
                                                </td>
                                                <td>
                                                    <span
                                                        class="badge bg-{{ $traderOrder->fulfillment_status == 'delivered' ? 'success' : 'warning' }}">
                                                        {{ ucfirst($traderOrder->fulfillment_status) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="{{ route('admin.orders.trader-orders.show', $traderOrder->id) }}"
                                                        class="btn btn-sm btn-info">
                                                        <i class="fas fa-eye"></i> View
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Right Column: Actions -->
            <div class="col-lg-4">
                <!-- Admin Actions -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-primary text-white">
                        <h6 class="m-0 font-weight-bold">Admin Actions</h6>
                    </div>
                    <div class="card-body">
                        <!-- Confirm Order -->
                        @if (!$order->admin_confirmed)
                            <form action="{{ route('admin.orders.confirm', $order->id) }}" method="POST" class="mb-3">
                                @csrf
                                <div class="form-group">
                                    <label>Confirmation Notes</label>
                                    <textarea name="notes" class="form-control" rows="2" placeholder="Optional notes"></textarea>
                                </div>
                                <button type="submit" class="btn btn-success btn-block">
                                    <i class="fas fa-check"></i> Confirm Order
                                </button>
                            </form>
                        @else
                            <div class="alert alert-success mb-3">
                                <i class="fas fa-check-circle"></i> Order confirmed by
                                {{ $order->adminConfirmer->name ?? 'Admin' }}
                                on {{ $order->admin_confirmed_at ? $order->admin_confirmed_at->format('d M Y') : 'N/A' }}
                            </div>
                        @endif

                        <!-- Payment Details -->
                        <div class="card border-info mb-3">
                            <div class="card-header bg-info text-white py-2">
                                <strong>Payment Details</strong>
                            </div>
                            <div class="card-body p-2">
                                <p class="mb-1"><strong>Status:</strong>
                                    <span
                                        class="badge bg-{{ $order->payment_status == 'paid' ? 'success' : 'warning' }}">
                                        {{ ucfirst($order->payment_status) }}
                                    </span>
                                </p>
                                @if ($order->payment_method)
                                    <p class="mb-1"><strong>Method:</strong> {{ strtoupper($order->payment_method) }}</p>
                                @endif
                                @if ($order->transaction_id)
                                    <p class="mb-1"><strong>Transaction ID:</strong> {{ $order->transaction_id }}</p>
                                @endif
                                @if ($order->paid_amount > 0)
                                    <p class="mb-1"><strong>Paid Amount:</strong>
                                        ₹{{ number_format($order->paid_amount, 2) }}
                                    </p>
                                @endif
                                @if ($order->paid_at)
                                    <p class="mb-0"><strong>Paid Date:</strong> {{ $order->paid_at->format('d M Y') }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        <!-- Update Payment Form -->
                        <form action="{{ route('admin.orders.update-payment', $order->id) }}" method="POST"
                            class="mb-3">
                            @csrf
                            <div class="form-group">
                                <label>Payment Method <span class="text-danger">*</span></label>
                                <select name="payment_method" class="form-control" required>
                                    <option value="">Select Method</option>
                                    <option value="cod" {{ $order->payment_method == 'cod' ? 'selected' : '' }}>Cash on
                                        Delivery</option>
                                    <option value="online" {{ $order->payment_method == 'online' ? 'selected' : '' }}>
                                        Online
                                        Payment</option>
                                    <option value="bank_transfer"
                                        {{ $order->payment_method == 'bank_transfer' ? 'selected' : '' }}>
                                        Bank Transfer</option>
                                    <option value="cheque" {{ $order->payment_method == 'cheque' ? 'selected' : '' }}>
                                        Cheque
                                    </option>
                                    <option value="upi" {{ $order->payment_method == 'upi' ? 'selected' : '' }}>UPI
                                    </option>
                                    <option value="neft" {{ $order->payment_method == 'neft' ? 'selected' : '' }}>NEFT
                                    </option>
                                    <option value="rtgs" {{ $order->payment_method == 'rtgs' ? 'selected' : '' }}>RTGS
                                    </option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Transaction ID</label>
                                <input type="text" name="transaction_id" class="form-control"
                                    value="{{ $order->transaction_id }}" placeholder="Transaction/Reference ID">
                            </div>
                            <div class="form-group">
                                <label>Paid Amount <span class="text-danger">*</span></label>
                                <input type="number" name="paid_amount" class="form-control" step="0.01"
                                    value="{{ $order->paid_amount }}" max="{{ $order->total_amount }}" required>
                            </div>
                            <div class="form-group">
                                <label>Payment Date <span class="text-danger">*</span></label>
                                <input type="date" name="payment_date" class="form-control"
                                    value="{{ $order->paid_at ? $order->paid_at->format('Y-m-d') : date('Y-m-d') }}"
                                    required>
                            </div>
                            <div class="form-group">
                                <label>Payment Notes</label>
                                <textarea name="payment_notes" class="form-control" rows="2" placeholder="Optional notes"></textarea>
                            </div>
                            <button type="submit" class="btn btn-info btn-block">
                                <i class="fas fa-money-bill"></i> Update Payment
                            </button>
                        </form>

                        <!-- Split to Traders -->
                        @if ($order->admin_confirmed && $order->payment_status == 'paid' && !$order->split_to_traders)
                            <form action="{{ route('admin.orders.split', $order->id) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to split this order to traders? This action cannot be undone.');">
                                @csrf
                                <button type="submit" class="btn btn-warning btn-block">
                                    <i class="fas fa-cut"></i> Split Order to Traders
                                </button>
                            </form>
                        @endif

                        <!-- Cancel Order -->
                        @if (!$order->split_to_traders && $order->order_status != 'cancelled')
                            <hr>
                            <button type="button" class="btn btn-danger btn-block" data-toggle="modal"
                                data-target="#cancelModal">
                                <i class="fas fa-times"></i> Cancel Order
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Cancel Order Modal -->
    <div class="modal fade" id="cancelModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('admin.orders.cancel', $order->id) }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Cancel Order</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Cancellation Reason <span class="text-danger">*</span></label>
                            <textarea name="cancellation_reason" class="form-control" rows="3" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-danger">Cancel Order</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
