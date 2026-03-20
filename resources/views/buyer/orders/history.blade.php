@extends('buyer.layouts.app')

@section('title', 'Order History')

@section('content')
    <div class="container-fluid">
        <h2 class="mb-4"><i class="fas fa-history"></i> Order History</h2>

        <!-- Filters Card -->
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="m-0"><i class="fas fa-filter"></i> Filters</h6>
                <div>
                    <a href="{{ route('buyer.orders.history.export-csv', request()->query()) }}"
                       class="btn btn-sm btn-success">
                        <i class="fas fa-file-csv"></i> Export CSV
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-3">
                        <input type="text" name="search" class="form-control" placeholder="Search by Order #"
                            value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed
                            </option>
                            <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing
                            </option>
                            <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Shipped</option>
                            <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered
                            </option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed
                            </option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled
                            </option>
                        </select>
                    </div>
                    @if (isset($sellers) && $sellers->count() > 0)
                        <div class="col-md-2">
                            <select name="seller" class="form-select">
                                <option value="">All Sellers</option>
                                @foreach ($sellers as $seller)
                                    <option value="{{ $seller->id }}"
                                        {{ request('seller') == $seller->id ? 'selected' : '' }}>
                                        Verified Seller #{{ $seller->id }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <div class="col-md-2">
                        <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}"
                            placeholder="From Date">
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}"
                            placeholder="To Date">
                    </div>
                    <div class="col-md-1">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
                @if (request()->hasAny(['search', 'status', 'seller', 'from_date', 'to_date']))
                    <div class="mt-2">
                        <a href="{{ route('buyer.orders.history') }}" class="btn btn-sm btn-secondary">
                            <i class="fas fa-redo"></i> Reset Filters
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Orders Table -->
        <div class="card shadow-sm">
            <div class="card-body">
                @if ($orders->isEmpty())
                    <div class="text-center py-5">
                        <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                        <p class="text-muted">No orders found matching your criteria</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Order #</th>
                                    <th>Date</th>
                                    <th>Items</th>
                                    <th>Sellers</th>
                                    <th>Amount</th>
                                    <th>Payment</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orders as $order)
                                    <tr>
                                        <td>
                                            <strong>{{ $order->order_number }}</strong>
                                        </td>
                                        <td>
                                            <small>{{ $order->created_at->format('d M Y') }}</small>
                                            <br>
                                            <small class="text-muted">{{ $order->created_at->format('h:i A') }}</small>
                                        </td>
                                        <td>
                                            {{ $order->items->count() }} items
                                        </td>
                                        <td>
                                            <small>
                                                @if ($order->traderOrders->count() > 0)
                                                    @foreach ($order->traderOrders->take(2) as $to)
                                                        Verified Seller<br>
                                                    @endforeach
                                                    @if ($order->traderOrders->count() > 2)
                                                        <span class="text-muted">+{{ $order->traderOrders->count() - 2 }}
                                                            more</span>
                                                    @endif
                                                @else
                                                    -
                                                @endif
                                            </small>
                                        </td>
                                        <td>
                                            <strong>₹{{ number_format((float) $order->total_amount, 2) }}</strong>
                                        </td>
                                        <td>
                                            @if ($order->payment_status == 'paid')
                                                <span class="badge bg-success">Paid</span>
                                            @elseif($order->payment_status == 'pending')
                                                <span class="badge bg-warning text-dark">Pending</span>
                                            @else
                                                <span
                                                    class="badge bg-secondary">{{ ucfirst($order->payment_status) }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $statusColors = [
                                                    'pending' => 'warning',
                                                    'confirmed' => 'info',
                                                    'processing' => 'primary',
                                                    'shipped' => 'success',
                                                    'delivered' => 'success',
                                                    'completed' => 'success',
                                                    'cancelled' => 'danger',
                                                ];
                                                $color = $statusColors[$order->order_status] ?? 'secondary';
                                            @endphp
                                            <span class="badge bg-{{ $color }}">
                                                {{ ucfirst($order->order_status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('checkout.provisional-po', $order->provisional_po_id) }}"
                                                    class="btn btn-primary" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                @if ($order->order_status == 'shipped' || $order->order_status == 'delivered')
                                                    <a href="{{ route('buyer.shipping.tracking', $order->id) }}"
                                                        class="btn btn-info" title="Track">
                                                        <i class="fas fa-map-marker-alt"></i>
                                                    </a>
                                                @endif
                                                <button class="btn btn-secondary"
                                                    onclick="downloadInvoice({{ $order->id }})"
                                                    title="Download Invoice">
                                                    <i class="fas fa-download"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Showing {{ $orders->firstItem() }} to {{ $orders->lastItem() }} of {{ $orders->total() }}
                            orders
                        </div>
                        <div>
                            {{ $orders->links() }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        function downloadInvoice(orderId) {
            // Implement invoice download
            window.location.href = `/buyer/orders/${orderId}/invoice/download`;
        }
    </script>
@endpush
