@extends('admin.layouts.app')

@section('title', 'Shipping Management')

@section('content')
    <div class="page-header">
        <h1 class="mb-0">
            <i class="fas fa-shipping-fast me-2"></i>Shipping Management
        </h1>
        <p class="mb-0 opacity-75">Monitor and manage all shipments across the platform</p>
    </div>

    <div class="main-content p-4">
        <!-- Quick Stats -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card border-primary">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="text-muted mb-1">Total Active</h6>
                                <h3 class="mb-0">{{ $shipments->total() }}</h3>
                            </div>
                            <div class="bg-primary text-white p-3 rounded">
                                <i class="fas fa-box fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-warning">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="text-muted mb-1">In Transit</h6>
                                <h3 class="mb-0">
                                    {{ \App\Models\TraderOrder::where('fulfillment_status', 'shipped')->where('goods_received_confirmed', false)->count() }}
                                </h3>
                            </div>
                            <div class="bg-warning text-white p-3 rounded">
                                <i class="fas fa-truck fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-danger">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="text-muted mb-1">Overdue</h6>
                                <h3 class="mb-0">
                                    {{ \App\Models\TraderOrder::where('fulfillment_status', 'shipped')->where('goods_received_confirmed', false)->where('shipped_at', '<', now()->subDays(7))->count() }}
                                </h3>
                            </div>
                            <div class="bg-danger text-white p-3 rounded">
                                <i class="fas fa-exclamation-triangle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-success">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="text-muted mb-1">Delivered (7d)</h6>
                                <h3 class="mb-0">
                                    {{ \App\Models\TraderOrder::where('fulfillment_status', 'delivered')->whereDate('delivered_at', '>=', now()->subDays(7))->count() }}
                                </h3>
                            </div>
                            <div class="bg-success text-white p-3 rounded">
                                <i class="fas fa-check-circle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="card mb-4">
            <div class="card-body">
                <form action="{{ route('admin.shipping.index') }}" method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control">
                            <option value="">All Status</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>Processing
                            </option>
                            <option value="dispatched" {{ request('status') === 'dispatched' ? 'selected' : '' }}>Dispatched
                            </option>
                            <option value="in_transit" {{ request('status') === 'in_transit' ? 'selected' : '' }}>In Transit
                            </option>
                            <option value="shipped" {{ request('status') === 'shipped' ? 'selected' : '' }}>Shipped</option>
                            <option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>Delivered
                            </option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Transport Mode</label>
                        <select name="transport_mode" class="form-control">
                            <option value="">All Modes</option>
                            <option value="road" {{ request('transport_mode') === 'road' ? 'selected' : '' }}>Road
                            </option>
                            <option value="rail" {{ request('transport_mode') === 'rail' ? 'selected' : '' }}>Rail
                            </option>
                            <option value="air" {{ request('transport_mode') === 'air' ? 'selected' : '' }}>Air</option>
                            <option value="sea" {{ request('transport_mode') === 'sea' ? 'selected' : '' }}>Sea</option>
                            <option value="courier" {{ request('transport_mode') === 'courier' ? 'selected' : '' }}>Courier
                            </option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Search</label>
                        <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                            placeholder="Order/Tracking number">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary flex-grow-1">
                                <i class="fas fa-search me-1"></i>Filter
                            </button>
                            <a href="{{ route('admin.shipping.index') }}" class="btn btn-secondary">
                                <i class="fas fa-redo"></i>
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Shipments Table -->
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0">Shipments</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Trader</th>
                                <th>Buyer</th>
                                <th>Transport</th>
                                <th>Status</th>
                                <th>Expected Delivery</th>
                                <th>Amount</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($shipments as $shipment)
                                <tr>
                                    <td>
                                        <strong>{{ $shipment->trader_order_number }}</strong>
                                        @if ($shipment->tracking_number)
                                            <br><small class="text-muted">{{ $shipment->tracking_number }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $shipment->trader->business_name ?? 'N/A' }}
                                        <br><small class="text-muted">{{ $shipment->trader->city ?? '' }}</small>
                                    </td>
                                    <td>
                                        {{ $shipment->order->buyer->name ?? 'N/A' }}
                                        <br><small
                                            class="text-muted">{{ $shipment->shipping_address['city'] ?? '' }}</small>
                                    </td>
                                    <td>
                                        @if ($shipment->transport_mode)
                                            <span class="badge bg-info">{{ ucfirst($shipment->transport_mode) }}</span>
                                            @if ($shipment->transport_company_name)
                                                <br><small class="text-muted">{{ $shipment->transport_company_name }}</small>
                                            @endif
                                            @if ($shipment->vehicle_number)
                                                <br><small class="fw-bold">{{ $shipment->vehicle_number }}</small>
                                            @elseif($shipment->tracking_number)
                                                <br><small class="fw-bold">{{ $shipment->tracking_number }}</small>
                                            @endif
                                        @elseif($shipment->courier_name)
                                            <span class="badge bg-info">Courier</span>
                                            <br><small class="text-muted">{{ $shipment->courier_name }}</small>
                                            @if ($shipment->tracking_number)
                                                <br><small class="fw-bold">{{ $shipment->tracking_number }}</small>
                                            @endif
                                        @else
                                            <span class="text-muted">Not Set</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span
                                            class="badge bg-{{ $shipment->fulfillment_status === 'delivered' ? 'success' : ($shipment->fulfillment_status === 'shipped' ? 'info' : 'warning') }}">
                                            {{ ucfirst($shipment->fulfillment_status) }}
                                        </span>
                                        @if ($shipment->needsFollowUp())
                                            <br><span class="badge bg-danger small">Overdue</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($shipment->fulfillment_status === 'delivered' && $shipment->delivered_at)
                                            {{ $shipment->delivered_at->format('d M Y') }}
                                            <br><small class="text-success">Delivered</small>
                                        @elseif($shipment->actual_delivery_date)
                                            {{ $shipment->actual_delivery_date->format('d M Y') }}
                                            <br><small class="text-success">Delivered</small>
                                        @elseif($shipment->tentative_delivery_date)
                                            {{ $shipment->tentative_delivery_date->format('d M Y') }}
                                            <br><small class="text-muted">{{ $shipment->tentative_delivery_date->diffForHumans() }}</small>
                                        @elseif($shipment->shipped_at)
                                            <span class="text-muted">Est. {{ $shipment->shipped_at->addDays(7)->format('d M Y') }}</span>
                                            <br><small class="text-muted">~7 days from ship</small>
                                        @else
                                            <span class="text-muted">Not set</span>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>₹{{ number_format($shipment->total_amount ?? 0, 2) }}</strong>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.shipping.show', $shipment->id) }}"
                                                class="btn btn-sm btn-primary" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if ($shipment->needsFollowUp())
                                                <button type="button" class="btn btn-sm btn-warning"
                                                    onclick="sendFollowUp({{ $shipment->id }})" title="Send Follow-up">
                                                    <i class="fas fa-bell"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                                        <p class="text-muted">No shipments found</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($shipments->hasPages())
                    <div class="mt-3">
                        {{ $shipments->links() }}
                    </div>
                @endif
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
