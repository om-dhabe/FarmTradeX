@extends('admin.layouts.app')

@section('title', 'Shipment Details - ' . $order->trader_order_number)

@section('content')
    <div class="page-header mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <a href="{{ route('admin.shipping.index') }}" class="btn btn-sm btn-secondary mb-2">
                    <i class="fas fa-arrow-left"></i> Back to Shipments
                </a>
                <h1 class="mb-0">
                    <i class="fas fa-shipping-fast me-2"></i>Shipment Details
                </h1>
                <p class="mb-0 opacity-75">Order #{{ $order->trader_order_number }}</p>
            </div>
            <div>
                <span class="badge bg-{{ $order->fulfillment_status === 'delivered' ? 'success' : ($order->fulfillment_status === 'shipped' ? 'info' : 'warning') }} fs-5">
                    {{ ucfirst($order->fulfillment_status) }}
                </span>
            </div>
        </div>
    </div>

    <div class="main-content p-4">
        <div class="row">
            <!-- Left Column -->
            <div class="col-lg-8">
                <!-- Order Information -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Order Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <strong>Order Number:</strong><br>
                                {{ $order->trader_order_number }}
                            </div>
                            <div class="col-md-6 mb-3">
                                <strong>Supplier PO:</strong><br>
                                {{ $order->supplier_po_number ?? 'N/A' }}
                            </div>
                            <div class="col-md-6 mb-3">
                                <strong>Order Date:</strong><br>
                                {{ $order->created_at->format('d M Y, h:i A') }}
                            </div>
                            <div class="col-md-6 mb-3">
                                <strong>Total Amount:</strong><br>
                                <span class="text-success fs-5">₹{{ number_format($order->total_amount, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Trader & Buyer Information -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-users me-2"></i>Trader & Buyer Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-primary">Trader (Seller)</h6>
                                <strong>{{ $order->trader->business_name ?? 'N/A' }}</strong><br>
                                <small class="text-muted">{{ $order->trader->email ?? 'N/A' }}</small><br>
                                <small class="text-muted">{{ $order->trader->phone ?? 'N/A' }}</small>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-primary">Buyer</h6>
                                @if($order->order && $order->order->buyer)
                                    <strong>{{ $order->order->buyer->business_name ?? $order->order->buyer->name ?? 'N/A' }}</strong><br>
                                    <small class="text-muted">{{ $order->order->buyer->email ?? 'N/A' }}</small><br>
                                    <small class="text-muted">{{ $order->order->buyer->phone ?? 'N/A' }}</small>
                                @else
                                    <span class="text-muted">Buyer information not available</span>
                                @endif
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-12">
                                <h6 class="text-primary">Shipping Address</h6>
                                <address class="mb-0">
                                    {{ $order->shipping_address['address_line_1'] ?? 'N/A' }}<br>
                                    @if(isset($order->shipping_address['address_line_2']) && $order->shipping_address['address_line_2'])
                                        {{ $order->shipping_address['address_line_2'] }}<br>
                                    @endif
                                    {{ $order->shipping_address['city'] ?? '' }}, {{ $order->shipping_address['state'] ?? '' }}<br>
                                    {{ $order->shipping_address['zip_code'] ?? '' }}, {{ $order->shipping_address['country'] ?? 'India' }}
                                </address>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dispatch Details -->
                @if($order->transport_mode || $order->vehicle_number)
                    <div class="card mb-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0"><i class="fas fa-truck me-2"></i>Dispatch Details</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @if($order->transport_mode)
                                    <div class="col-md-4 mb-3">
                                        <strong>Transport Mode:</strong><br>
                                        <span class="badge bg-info">{{ ucfirst($order->transport_mode) }}</span>
                                    </div>
                                @endif
                                @if($order->transport_company_name)
                                    <div class="col-md-4 mb-3">
                                        <strong>Company:</strong><br>
                                        {{ $order->transport_company_name }}
                                    </div>
                                @endif
                                @if($order->vehicle_number)
                                    <div class="col-md-4 mb-3">
                                        <strong>Vehicle Number:</strong><br>
                                        <span class="badge bg-dark">{{ $order->vehicle_number }}</span>
                                    </div>
                                @endif
                                @if($order->driver_name)
                                    <div class="col-md-4 mb-3">
                                        <strong>Driver:</strong><br>
                                        {{ $order->driver_name }}
                                        @if($order->driver_mobile)
                                            <br><small class="text-muted">{{ $order->driver_mobile }}</small>
                                        @endif
                                    </div>
                                @endif
                                @if($order->tentative_delivery_date)
                                    <div class="col-md-4 mb-3">
                                        <strong>Expected Delivery:</strong><br>
                                        {{ $order->tentative_delivery_date->format('d M Y') }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Tracking Updates -->
                @if($order->tracking_updates)
                    @php
                        $trackingUpdates = is_array($order->tracking_updates) ? $order->tracking_updates : json_decode($order->tracking_updates, true) ?? [];
                    @endphp
                    @if(count($trackingUpdates) > 0)
                        <div class="card mb-4">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0"><i class="fas fa-route me-2"></i>Tracking History</h5>
                            </div>
                            <div class="card-body">
                                @foreach(array_reverse($trackingUpdates) as $update)
                                    <div class="d-flex mb-3">
                                        <div class="me-3">
                                            <div class="bg-{{ $update['status'] === 'delivered' ? 'success' : 'info' }} text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <i class="fas fa-{{ $update['status'] === 'delivered' ? 'check' : 'truck' }}"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="d-flex justify-content-between">
                                                <span class="badge bg-{{ $update['status'] === 'delivered' ? 'success' : 'info' }}">
                                                    {{ ucfirst($update['status'] ?? 'update') }}
                                                </span>
                                                <small class="text-muted">
                                                    {{ \Carbon\Carbon::parse($update['timestamp'])->format('d M Y, h:i A') }}
                                                </small>
                                            </div>
                                            <p class="mb-1 mt-2">{{ $update['notes'] ?? $update['message'] ?? 'No notes' }}</p>
                                            @if(isset($update['location']))
                                                <small class="text-muted">
                                                    <i class="fas fa-map-marker-alt me-1"></i>{{ $update['location'] }}
                                                </small>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endif

                <!-- Order Items -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-box me-2"></i>Order Items</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Product</th>
                                        <th>Inventory</th>
                                        <th class="text-center">Quantity</th>
                                        <th class="text-end">Unit Price</th>
                                        <th class="text-end">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                        <tr>
                                            <td>
                                                <strong>{{ $item->product_name }}</strong>
                                                @if($item->product)
                                                    <br><small class="text-muted">SKU: {{ $item->product->sku ?? 'N/A' }}</small>
                                                @endif
                                            </td>
                                            <td>{{ $item->inventory_display_name }}</td>
                                            <td class="text-center">
                                                <span class="badge bg-primary">{{ $item->quantity }}</span>
                                            </td>
                                            <td class="text-end">₹{{ number_format($item->unit_price, 2) }}</td>
                                            <td class="text-end"><strong>₹{{ number_format($item->total, 2) }}</strong></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <td colspan="4" class="text-end"><strong>Subtotal:</strong></td>
                                        <td class="text-end"><strong>₹{{ number_format($order->subtotal, 2) }}</strong></td>
                                    </tr>
                                    <tr>
                                        <td colspan="4" class="text-end"><strong>Tax:</strong></td>
                                        <td class="text-end"><strong>₹{{ number_format($order->tax_amount, 2) }}</strong></td>
                                    </tr>
                                    <tr class="table-success">
                                        <td colspan="4" class="text-end"><strong>Total:</strong></td>
                                        <td class="text-end"><strong>₹{{ number_format($order->total_amount, 2) }}</strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-lg-4">
                <!-- Timeline -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-clock me-2"></i>Timeline</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled">
                            <li class="mb-3">
                                <i class="fas fa-check-circle text-success"></i>
                                <strong>Order Created</strong><br>
                                <small class="text-muted">{{ $order->created_at->format('d M Y, h:i A') }}</small>
                            </li>
                            @if($order->shipped_at)
                                <li class="mb-3">
                                    <i class="fas fa-truck text-info"></i>
                                    <strong>Shipped</strong><br>
                                    <small class="text-muted">{{ $order->shipped_at->format('d M Y, h:i A') }}</small>
                                </li>
                            @endif
                            @if($order->delivered_at)
                                <li class="mb-3">
                                    <i class="fas fa-check-circle text-success"></i>
                                    <strong>Delivered</strong><br>
                                    <small class="text-muted">{{ $order->delivered_at->format('d M Y, h:i A') }}</small>
                                </li>
                            @endif
                            @if($order->goods_received_confirmed)
                                <li class="mb-3">
                                    <i class="fas fa-clipboard-check text-success"></i>
                                    <strong>Goods Received</strong><br>
                                    <small class="text-muted">{{ $order->goods_received_at ? $order->goods_received_at->format('d M Y, h:i A') : 'Confirmed' }}</small>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>

                <!-- Admin Actions -->
                @if($order->fulfillment_status === 'shipped' && !$order->goods_received_confirmed)
                    <div class="card mb-4">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0"><i class="fas fa-tools me-2"></i>Admin Actions</h5>
                        </div>
                        <div class="card-body">
                            @if($order->needsFollowUp())
                                <button type="button" class="btn btn-warning btn-block mb-2" onclick="sendFollowUp({{ $order->id }})">
                                    <i class="fas fa-bell me-2"></i>Send Follow-up
                                </button>
                            @endif
                            <button type="button" class="btn btn-danger btn-block" data-bs-toggle="modal" data-bs-target="#forceCloseModal">
                                <i class="fas fa-times-circle me-2"></i>Force Close Shipment
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Force Close Modal -->
    <div class="modal fade" id="forceCloseModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('admin.shipping.force-close', $order->id) }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Force Close Shipment</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-warning">
                            <strong>Warning:</strong> This will mark the shipment as delivered and trigger payment release to the supplier.
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Reason <span class="text-danger">*</span></label>
                            <textarea name="reason" class="form-control" rows="3" required placeholder="Provide reason for force closing..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Force Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function sendFollowUp(orderId) {
    if (confirm('Send follow-up reminder for this shipment?')) {
        fetch(`/admin/shipping/${orderId}/follow-up`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                message: 'Requesting update on delivery status'
            })
        })
        .then(response => response.json())
        .then(data => {
            alert(data.message || 'Follow-up sent successfully');
            location.reload();
        })
        .catch(error => {
            alert('Error sending follow-up');
            console.error(error);
        });
    }
}
</script>
@endpush
