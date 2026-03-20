@extends('trader.layouts.app')

@section('title', 'Seller Order Details - ' . $traderOrder->trader_order_number)

@section('content')
    <div class="container-fluid">
        <!-- Back Button & Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="{{ route('trader.seller-orders.index') }}" class="btn btn-sm btn-secondary mb-2">
                    <i class="fas fa-arrow-left"></i> Back to Orders
                </a>
                <h1 class="h3 mb-0 text-gray-800">Order {{ $traderOrder->trader_order_number }}</h1>
            </div>
            <div>
                <a href="{{ route('trader.seller-orders.packing-slip', $traderOrder->id) }}" class="btn btn-secondary"
                    target="_blank">
                    <i class="fas fa-print"></i> Print Packing Slip
                </a>
                <a href="{{ route('trader.seller-orders.download-pdf', $traderOrder->id) }}" class="btn btn-primary">
                    <i class="fas fa-file-pdf"></i> Download PDF
                </a>
                @php
                    $hasProformaInvoice = \App\Models\ProformaInvoice::where(
                        'trader_order_id',
                        $traderOrder->id,
                    )->exists();
                @endphp
                @if (!$hasProformaInvoice)
                    <a href="{{ route('trader.proforma-invoices.create', ['order_id' => $traderOrder->id]) }}"
                        class="btn btn-primary">
                        <i class="bi bi-file-earmark-text"></i> Generate Transport Challan
                    </a>
                @else
                    @php
                        $proformaInvoice = \App\Models\ProformaInvoice::where('trader_order_id', $traderOrder->id)->first();
                    @endphp

                    @if ($proformaInvoice)
                    <a href="{{ route('trader.proforma-invoices.show', $proformaInvoice->id) }}" class="btn btn-info">
                        <i class="bi bi-file-earmark-check"></i> View Transport Challan
                    </a>
                    @endif
                @endif
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        @endif

        <div class="row">
            <!-- Left Column: Order Details -->
            <div class="col-lg-8">
                <!-- Order Info -->
                <div class="card shadow-sm mb-2">
                    <div class="card-header py-2 bg-primary text-white">
                        <h6 class="m-0 font-weight-bold">Order Information</h6>
                    </div>
                    <div class="card-body p-2">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="row">
                                    <div class="col-6 mb-1">
                                        <small class="text-muted d-block">Order Number</small>
                                        <strong class="text-dark">{{ $traderOrder->trader_order_number }}</strong>
                                    </div>
                                    <div class="col-6 mb-3">
                                        <small class="text-muted d-block text-uppercase font-weight-bold">Supplier PO Number</small>
                                        @if ($traderOrder->supplier_po_number)
                                            <div class="h5 font-weight-bold text-primary mt-1">
                                                {{ $traderOrder->supplier_po_number }}
                                            </div>
                                        @else
                                            <span class="text-muted font-italic">Not assigned</span>
                                        @endif
                                    </div>
                                    <div class="col-6 mb-1">
                                        <small class="text-muted d-block">Order Date</small>
                                        <strong class="text-dark">{{ $traderOrder->created_at->format('d M Y, h:i A') }}</strong>
                                    </div>
                                    <div class="col-6 mb-3">
                                        <small class="text-muted d-block text-uppercase font-weight-bold">Order Status</small>
                                        @php
                                            $statusColors = [
                                                'pending' => 'warning',
                                                'confirmed' => 'info',
                                                'processing' => 'primary',
                                                'shipped' => 'secondary',
                                                'delivered' => 'success',
                                                'cancelled' => 'danger'
                                            ];
                                            $statusColor = $statusColors[$traderOrder->fulfillment_status] ?? 'secondary';
                                        @endphp
                                        <div class="h5 font-weight-bold text-{{ $statusColor }} mt-1">
                                            {{ strtoupper($traderOrder->fulfillment_status) }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 text-center border-left d-flex align-items-center justify-content-center">
                                <div>
                                    <small class="text-muted d-block">Total Amount</small>
                                    <h4 class="mb-0 text-success font-weight-bold">
                                        ₹{{ number_format((float) $traderOrder->total_amount, 2) }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Buyer & Shipping Info -->
                <div class="card shadow-sm mb-2">
                    <div class="card-header py-2 bg-primary text-white">
                        <h6 class="m-0 font-weight-bold">Buyer & Shipping Details</h6>
                    </div>
                    <div class="card-body p-2">
                        <div class="row">
                            <div class="col-md-6 mb-2 mb-md-0">
                                <h6 class="font-weight-bold text-dark mb-1">Buyer Information</h6>
                                <div class="mb-1">
                                    <small class="text-muted d-block">Business Name</small>
                                    <strong
                                        class="text-dark">{{ $traderOrder->buyer_details['business_name'] ?? ($traderOrder->parentOrder->buyer->business_name ?? 'N/A') }}</strong>
                                </div>
                                <div class="mb-1">
                                    <small class="text-muted d-block">Contact Number</small>
                                    <strong
                                        class="text-dark">{{ $traderOrder->buyer_details['phone'] ?? ($traderOrder->parentOrder->buyer->phone ?? 'Not Available') }}</strong>
                                </div>
                                <small class="text-muted">
                                    <i class="fas fa-info-circle"></i> For queries, contact FarmTradeX support
                                </small>
                            </div>
                            <div class="col-md-6">
                                <h6 class="font-weight-bold text-dark mb-1">Shipping Address</h6>
                                <address class="mb-0 text-dark" style="font-size: 0.9rem;">
                                    <strong>{{ $traderOrder->shipping_address['address_line_1'] ?? 'N/A' }}</strong><br>
                                    @if (isset($traderOrder->shipping_address['address_line_2']) && $traderOrder->shipping_address['address_line_2'])
                                        {{ $traderOrder->shipping_address['address_line_2'] }}<br>
                                    @endif
                                    {{ $traderOrder->shipping_address['city'] ?? '' }}@if (isset($traderOrder->shipping_address['city']) && $traderOrder->shipping_address['city'])
                                        ,
                                    @endif
                                    {{ $traderOrder->shipping_address['state'] ?? '' }}<br>
                                    {{ $traderOrder->shipping_address['zip_code'] ?? '' }}@if (isset($traderOrder->shipping_address['zip_code']) && $traderOrder->shipping_address['zip_code'])
                                        ,
                                    @endif
                                    {{ $traderOrder->shipping_address['country'] ?? 'India' }}
                                </address>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="card shadow-sm mb-2">
                    <div class="card-header py-2 bg-primary text-white">
                        <h6 class="m-0 font-weight-bold">Items to Fulfill</h6>
                    </div>
                    <div class="card-body p-2">
                        @if ($traderOrder->items->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered mb-2">
                                    <thead class="bg-primary text-white">
                                        <tr>
                                            <th>Product</th>
                                            <th>Inventory</th>
                                            <th class="text-center">Qty</th>
                                            <th class="text-right">Unit Price</th>
                                            <th class="text-right">Subtotal</th>
                                            <th class="text-right">Tax</th>
                                            <th class="text-right">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($traderOrder->items as $item)
                                            <tr>
                                                <td>
                                                    <strong class="text-dark">{{ $item->product_name }}</strong>
                                                    @if ($item->product)
                                                        <br><small class="text-muted">SKU:
                                                            {{ $item->product->sku ?? 'N/A' }}</small>
                                                    @endif
                                                </td>
                                                <td class="text-dark">{{ $item->inventory_display_name }}</td>
                                                <td class="text-center">
                                                    <span class="font-weight-bold text-dark" style="font-size: 1rem;">
                                                        {{ $item->quantity }} {{ $item->unit ?? '' }}
                                                    </span>
                                                </td>
                                                <td class="text-right text-dark">
                                                    ₹{{ number_format((float) $item->unit_price, 2) }}</td>
                                                <td class="text-right text-dark">
                                                    ₹{{ number_format((float) $item->subtotal, 2) }}</td>
                                                <td class="text-right">
                                                    <span
                                                        class="text-dark">₹{{ number_format((float) $item->tax_amount, 2) }}</span>
                                                    @if ($item->tax_amount == 0)
                                                        <br><small class="text-muted">(No tax)</small>
                                                    @endif
                                                </td>
                                                <td class="text-right">
                                                    <strong
                                                        class="text-success">₹{{ number_format((float) $item->total, 2) }}</strong>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Order Totals -->
                            <div class="row">
                                <div class="col-md-5 ml-auto">
                                    <table class="table table-sm table-borderless mb-0">
                                        <tr>
                                            <td class="text-right"><strong class="text-dark">Subtotal:</strong></td>
                                            <td class="text-right"><strong
                                                    class="text-dark">₹{{ number_format((float) $traderOrder->subtotal, 2) }}</strong>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-right">
                                                <strong class="text-dark">Tax Amount:</strong>
                                                @if ($traderOrder->tax_amount == 0)
                                                    <br><small class="text-muted">(No tax)</small>
                                                @endif
                                            </td>
                                            <td class="text-right"><strong
                                                    class="text-dark">₹{{ number_format((float) $traderOrder->tax_amount, 2) }}</strong>
                                            </td>
                                        </tr>
                                        <!-- Task 30: Show Commission for Seller -->
                                        @if($traderOrder->commission_l1 > 0 || $traderOrder->commission_l2 > 0)
                                        <tr>
                                            <td class="text-right text-danger">
                                                <small>Platform Commission:</small>
                                            </td>
                                            <td class="text-right text-danger">
                                                <small>-₹{{ number_format((float) ($traderOrder->commission_l1 + $traderOrder->commission_l2), 2) }}</small>
                                            </td>
                                        </tr>
                                        @endif
                                        <tr class="border-top">
                                            <td class="text-right pt-2">
                                                <h6 class="mb-0 text-primary">Grand Total:</h6>
                                            </td>
                                            <td class="text-right pt-2">
                                                <h6 class="mb-0 text-success">
                                                    ₹{{ number_format((float) $traderOrder->total_amount, 2) }}</h6>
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

                <!-- Shipping & Logistics Management -->
                @include('trader.seller-orders._shipping_tab', ['traderOrder' => $traderOrder])
            </div>

            <!-- Right Column: Update Status -->
            <div class="col-lg-4">
                <!-- Quick Actions -->
                <div class="card shadow-sm mb-2">
                    <div class="card-header py-1 bg-primary text-white">
                        <h6 class="m-0 font-weight-bold" style="font-size: 0.9rem;">Quick Actions</h6>
                    </div>
                    <div class="card-body p-2">
                        @if ($traderOrder->fulfillment_status == 'confirmed')
                            <form action="{{ route('trader.seller-orders.update-status', $traderOrder->id) }}"
                                method="POST">
                                @csrf
                                <input type="hidden" name="fulfillment_status" value="processing">
                                <button type="submit" class="btn btn-sm btn-primary btn-block mb-1">
                                    <i class="fas fa-cog"></i> Start Processing
                                </button>
                            </form>
                        @endif

                        @if (in_array($traderOrder->fulfillment_status, ['confirmed', 'processing']))
                            <button type="button" class="btn btn-sm btn-info btn-block mb-1" data-toggle="modal"
                                data-target="#shipModal">
                                <i class="fas fa-truck"></i> Mark as Shipped
                            </button>
                        @endif

                        @if ($traderOrder->fulfillment_status == 'shipped')
                            <form action="{{ route('trader.seller-orders.update-status', $traderOrder->id) }}"
                                method="POST">
                                @csrf
                                <input type="hidden" name="fulfillment_status" value="delivered">
                                <button type="submit" class="btn btn-sm btn-success btn-block mb-1">
                                    <i class="fas fa-check-circle"></i> Mark as Delivered
                                </button>
                            </form>
                        @endif

                        @if (in_array($traderOrder->fulfillment_status, ['pending', 'confirmed']))
                            <button type="button" class="btn btn-sm btn-danger btn-block" data-toggle="modal"
                                data-target="#cancelModal">
                                <i class="fas fa-times"></i> Cancel Order
                            </button>
                        @endif
                    </div>
                </div>

                <!-- Update Fulfillment Status -->
                <div class="card shadow-sm mb-2">
                    <div class="card-header py-1 bg-success text-white">
                        <h6 class="m-0 font-weight-bold" style="font-size: 0.9rem;">Update Order Status</h6>
                    </div>
                    <div class="card-body p-2">
                        <form action="{{ route('trader.seller-orders.update-status', $traderOrder->id) }}"
                            method="POST">
                            @csrf
                            <div class="form-group mb-2">
                                <label class="mb-1" style="font-size: 0.85rem;">Fulfillment Status <span
                                        class="text-danger">*</span></label>
                                <select name="fulfillment_status" class="form-control form-control-sm" required>
                                    <option value="">Select Status</option>
                                    <option value="confirmed"
                                        {{ $traderOrder->fulfillment_status == 'confirmed' ? 'selected' : '' }}>
                                        Confirmed</option>
                                    <option value="processing"
                                        {{ $traderOrder->fulfillment_status == 'processing' ? 'selected' : '' }}>
                                        Processing</option>
                                    <option value="shipped"
                                        {{ $traderOrder->fulfillment_status == 'shipped' ? 'selected' : '' }}>
                                        Shipped</option>
                                    <option value="delivered"
                                        {{ $traderOrder->fulfillment_status == 'delivered' ? 'selected' : '' }}>
                                        Delivered</option>
                                </select>
                                <small class="form-text text-muted">Current:
                                    {{ ucfirst($traderOrder->fulfillment_status) }}</small>
                            </div>

                            <div class="form-group mb-2">
                                <label class="mb-1" style="font-size: 0.85rem;">Tracking Number</label>
                                <input type="text" name="tracking_number" class="form-control form-control-sm"
                                    value="{{ $traderOrder->tracking_number }}" placeholder="Enter tracking number">
                            </div>

                            <div class="form-group mb-2">
                                <label class="mb-1" style="font-size: 0.85rem;">Courier Name</label>
                                <input type="text" name="courier_name" class="form-control form-control-sm"
                                    value="{{ $traderOrder->courier_name }}" placeholder="e.g., BlueDart, DTDC">
                            </div>

                            <div class="form-group mb-2">
                                <label class="mb-1" style="font-size: 0.85rem;">Fulfillment Notes</label>
                                <textarea name="fulfillment_notes" class="form-control form-control-sm" rows="2" placeholder="Add notes">{{ $traderOrder->fulfillment_notes }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-sm btn-success btn-block">
                                <i class="fas fa-check"></i> Update Status
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Order Timeline -->
                <div class="card shadow-sm mb-2">
                    <div class="card-header py-1 bg-primary text-white">
                        <h6 class="m-0 font-weight-bold" style="font-size: 0.9rem;">Order Timeline</h6>
                    </div>
                    <div class="card-body p-2">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-1" style="font-size: 0.9rem;">
                                <i class="fas fa-check-circle text-success"></i>
                                <strong class="text-dark">Order Created</strong><br>
                                <small class="text-muted">{{ $traderOrder->created_at->format('d M Y, h:i A') }}</small>
                            </li>
                            @if ($traderOrder->fulfillment_status != 'pending')
                                <li class="mb-1" style="font-size: 0.9rem;">
                                    <i class="fas fa-check-circle text-success"></i>
                                    <strong class="text-dark">{{ ucfirst($traderOrder->fulfillment_status) }}</strong><br>
                                    <small
                                        class="text-muted">{{ $traderOrder->updated_at->format('d M Y, h:i A') }}</small>
                                </li>
                            @endif
                            @if ($traderOrder->shipped_at)
                                <li class="mb-1" style="font-size: 0.9rem;">
                                    <i class="fas fa-truck text-info"></i>
                                    <strong class="text-dark">Shipped</strong><br>
                                    <small
                                        class="text-muted">{{ $traderOrder->shipped_at->format('d M Y, h:i A') }}</small>
                                </li>
                            @endif
                            @if ($traderOrder->delivered_at)
                                <li class="mb-1" style="font-size: 0.9rem;">
                                    <i class="fas fa-check-circle text-success"></i>
                                    <strong class="text-dark">Delivered</strong><br>
                                    <small
                                        class="text-muted">{{ $traderOrder->delivered_at->format('d M Y, h:i A') }}</small>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Ship Order Modal -->
    <div class="modal fade" id="shipModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('trader.seller-orders.update-status', $traderOrder->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="fulfillment_status" value="shipped">
                    <div class="modal-header">
                        <h5 class="modal-title">Ship Order</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Tracking Number <span class="text-danger">*</span></label>
                            <input type="text" name="tracking_number" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Courier Name <span class="text-danger">*</span></label>
                            <input type="text" name="courier_name" class="form-control"
                                placeholder="e.g., BlueDart, DTDC, Delhivery" required>
                        </div>
                        <div class="form-group">
                            <label>Notes</label>
                            <textarea name="fulfillment_notes" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-info">Mark as Shipped</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Cancel Order Modal -->
    <div class="modal fade" id="cancelModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('trader.seller-orders.cancel', $traderOrder->id) }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Cancel Order</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-warning">
                            <strong>Warning:</strong> Cancelling this order will affect the buyer's order.
                            Please provide a valid reason for cancellation.
                        </div>

                        <div class="form-group">
                            <label>Cancellation Type <span class="text-danger">*</span></label>
                            <select name="cancellation_type" class="form-control" required>
                                <option value="">Select Reason</option>
                                <option value="out_of_stock">Out of Stock</option>
                                <option value="force_majeure">Force Majeure (Natural disaster, etc.)</option>
                                <option value="quality_issue">Quality Issue</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Detailed Reason <span class="text-danger">*</span></label>
                            <textarea name="reason" class="form-control" rows="3" required
                                placeholder="Please provide detailed explanation for the cancellation..."></textarea>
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
