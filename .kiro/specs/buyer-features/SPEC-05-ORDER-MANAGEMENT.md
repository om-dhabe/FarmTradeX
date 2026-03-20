# TASK 67-72: Buyer Order Management Features
## Detailed Implementation Specification

**Module**: Buyer Order Management  
**Tasks**: 67, 68, 69, 70, 71, 72  
**Priority**: 🔴 CRITICAL  
**Estimated Effort**: 18-22 hours  
**Dependencies**: Backend controllers complete, only views needed

---

## Overview

Complete buyer-facing order management interface including active orders, history, tentative orders, payment receipts, purchase orders, and goods tracking. All backend controllers exist and are functional - only frontend views need to be created.

---

## TASK 67: Active Orders View

### Current Status
✅ **Backend Complete**: `BuyerDashboardController@activeOrders()`  
✅ **Route Exists**: `buyer.orders.active`  
❌ **View Needed**: `buyer/orders/active.blade.php`

### Implementation

**Create View**: `resources/views/buyer/orders/active.blade.php`

```blade
@extends('buyer.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-clock"></i> Active Orders</h2>
        <a href="{{ route('buyer.orders.history') }}" class="btn btn-outline-primary">
            <i class="fas fa-history"></i> View History
        </a>
    </div>

    @if($orders->isEmpty())
        <div class="text-center py-5">
            <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
            <h4>No Active Orders</h4>
            <p class="text-muted">You don't have any active orders at the moment</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary mt-3">
                <i class="fas fa-shopping-cart"></i> Start Shopping
            </a>
        </div>
    @else
        <div class="row">
            @foreach($orders as $order)
            <div class="col-12 mb-3">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <strong>Order #{{ $order->order_number }}</strong>
                            <br>
                            <small class="text-muted">
                                Placed on {{ $order->created_at->format('d M Y, h:i A') }}
                            </small>
                        </div>
                        <div>
                            @if($order->order_status == 'pending')
                                <span class="badge bg-warning">Pending</span>
                            @elseif($order->order_status == 'confirmed')
                                <span class="badge bg-info">Confirmed</span>
                            @elseif($order->order_status == 'processing')
                                <span class="badge bg-primary">Processing</span>
                            @elseif($order->order_status == 'shipped')
                                <span class="badge bg-success">Shipped</span>
                            @endif
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <h6>Order Items ({{ $order->items->count() }})</h6>
                                @foreach($order->items->take(3) as $item)
                                <div class="d-flex mb-2">
                                    <img src="{{ $item->product->image_primary ?? '/images/no-image.png' }}" 
                                         class="img-thumbnail me-3" style="width: 60px; height: 60px;">
                                    <div>
                                        <strong>{{ $item->product->product_name }}</strong><br>
                                        <small class="text-muted">
                                            Qty: {{ $item->quantity }} {{ $item->unit }} 
                                            × ₹{{ number_format($item->unit_price, 2) }}
                                        </small>
                                    </div>
                                </div>
                                @endforeach
                                @if($order->items->count() > 3)
                                <small class="text-muted">
                                    + {{ $order->items->count() - 3 }} more items
                                </small>
                                @endif
                            </div>
                            <div class="col-md-4">
                                <div class="mb-2">
                                    <small class="text-muted">Total Amount:</small><br>
                                    <h4>₹{{ number_format($order->total_amount, 2) }}</h4>
                                </div>
                                <div class="mb-2">
                                    <small class="text-muted">Payment Status:</small><br>
                                    @if($order->payment_status == 'paid')
                                        <span class="badge bg-success">Paid</span>
                                    @else
                                        <span class="badge bg-warning">Pending</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('buyer.orders.show', $order->id) }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-eye"></i> View Details
                        </a>
                        @if($order->order_status == 'shipped')
                        <a href="{{ route('buyer.shipping.tracking', $order->id) }}" class="btn btn-sm btn-info">
                            <i class="fas fa-map-marker-alt"></i> Track Shipment
                        </a>
                        @endif
                        @if(in_array($order->order_status, ['pending', 'confirmed']) && $order->payment_status != 'paid')
                        <button class="btn btn-sm btn-danger" onclick="cancelOrder({{ $order->id }})">
                            <i class="fas fa-times"></i> Cancel Order
                        </button>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-3">
            {{ $orders->links() }}
        </div>
    @endif
</div>

@push('scripts')
<script>
function cancelOrder(orderId) {
    if(confirm('Are you sure you want to cancel this order?')) {
        axios.post(`/buyer/orders/${orderId}/cancel`)
            .then(response => {
                alert('Order cancelled successfully');
                location.reload();
            })
            .catch(error => {
                alert('Error cancelling order');
            });
    }
}
</script>
@endpush
@endsection
```

**Acceptance Criteria**:
- [x] Shows all orders with status: pending, confirmed, processing, shipped
- [x] Empty state with call-to-action
- [x] Order cards with key information
- [x] Quick action buttons
- [x] Track shipment button for shipped orders
- [x] Cancel button for eligible orders
- [x] Pagination working
- [x] Mobile responsive

---

## TASK 68: Orders History View

### Current Status
✅ **Backend Complete**: `BuyerDashboardController@ordersHistory()`  
✅ **Route Exists**: `buyer.orders.history`  
❌ **View Needed**: `buyer/orders/history.blade.php`

### Implementation

**Create View**: `resources/views/buyer/orders/history.blade.php`

```blade
@extends('buyer.layouts.app')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4"><i class="fas fa-history"></i> Order History</h2>

    <!-- Filters -->
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Search by Order #" value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Shipped</option>
                        <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="date" name="from_date" class="form-control" 
                           value="{{ request('from_date') }}" placeholder="From Date">
                </div>
                <div class="col-md-2">
                    <input type="date" name="to_date" class="form-control" 
                           value="{{ request('to_date') }}" placeholder="To Date">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Search
                    </button>
                    <a href="{{ route('buyer.orders.history') }}" class="btn btn-secondary">
                        <i class="fas fa-redo"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Date</th>
                            <th>Items</th>
                            <th>Amount</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr>
                            <td><strong>{{ $order->order_number }}</strong></td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                            <td>{{ $order->items->count() }} items</td>
                            <td>₹{{ number_format($order->total_amount, 2) }}</td>
                            <td>
                                <span class="badge bg-{{ $order->payment_status == 'paid' ? 'success' : 'warning' }}">
                                    {{ ucfirst($order->payment_status) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $order->getStatusColor() }}">
                                    {{ ucfirst($order->order_status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('buyer.orders.show', $order->id) }}" 
                                   class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <button class="btn btn-sm btn-secondary" 
                                        onclick="downloadInvoice({{ $order->id }})">
                                    <i class="fas fa-download"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No orders found</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-3">
                {{ $orders->links() }}
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function downloadInvoice(orderId) {
    window.location.href = `/buyer/orders/${orderId}/invoice/download`;
}
</script>
@endpush
@endsection
```

---

## TASK 69: Tentative Orders View

### Current Status
✅ **Backend Complete**: `BuyerDashboardController@tentativeOrders()`  
✅ **Route Exists**: `buyer.orders.tentative`  
❌ **View Needed**: `buyer/orders/tentative.blade.php`

### Implementation

**Create View**: `resources/views/buyer/orders/tentative.blade.php`

```blade
@extends('buyer.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h2><i class="fas fa-hourglass-half"></i> Tentative Orders</h2>
        <p class="text-muted">Purchase orders pending payment submission</p>
    </div>

    @if($provisionalPOs->isEmpty())
        <div class="text-center py-5">
            <i class="fas fa-clipboard-list fa-4x text-muted mb-3"></i>
            <h4>No Tentative Orders</h4>
            <p class="text-muted">All your purchase orders have been processed</p>
        </div>
    @else
        <div class="row">
            @foreach($provisionalPOs as $po)
            <div class="col-md-6 mb-3">
                <div class="card {{ $po->isExpired() ? 'border-danger' : '' }}">
                    <div class="card-header d-flex justify-content-between">
                        <strong>PO #{{ $po->po_number }}</strong>
                        <span class="badge bg-{{ $po->getStatusColor() }}">
                            {{ $po->getStatusLabel() }}
                        </span>
                    </div>
                    <div class="card-body">
                        <div class="row mb-2">
                            <div class="col-6">
                                <small class="text-muted">Created:</small><br>
                                {{ $po->created_at->format('d M Y') }}
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Amount:</small><br>
                                <strong>₹{{ number_format($po->total_amount, 2) }}</strong>
                            </div>
                        </div>

                        @if($po->expires_at && !$po->isExpired())
                        <div class="alert alert-warning mb-2">
                            <i class="fas fa-clock"></i> 
                            <strong>Expires in:</strong> {{ $po->expires_at->diffForHumans() }}
                            <br>
                            <small>{{ $po->expires_at->format('d M Y, h:i A') }}</small>
                        </div>
                        @elseif($po->isExpired())
                        <div class="alert alert-danger mb-2">
                            <i class="fas fa-exclamation-triangle"></i> 
                            <strong>Expired</strong>
                        </div>
                        @endif

                        <div class="mb-2">
                            <small class="text-muted">Items:</small><br>
                            {{ $po->items->count() }} products
                        </div>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('checkout.provisional-po', $po->id) }}" 
                           class="btn btn-sm btn-primary">
                            <i class="fas fa-eye"></i> View Details
                        </a>
                        @if($po->status == 'approved_awaiting_payment' && !$po->isExpired())
                        <a href="{{ route('checkout.provisional-po.payment-request', $po->id) }}" 
                           class="btn btn-sm btn-success">
                            <i class="fas fa-credit-card"></i> Submit Payment
                        </a>
                        @endif
                        <a href="{{ route('checkout.provisional-po.download', $po->id) }}" 
                           class="btn btn-sm btn-secondary">
                            <i class="fas fa-download"></i> Download
                        </a>
                        @if(!$po->isConverted() && !$po->isExpired())
                        <button class="btn btn-sm btn-danger" onclick="cancelPO({{ $po->id }})">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-3">
            {{ $provisionalPOs->links() }}
        </div>
    @endif
</div>

@push('scripts')
<script>
function cancelPO(poId) {
    if(confirm('Are you sure you want to cancel this PO?')) {
        axios.post(`/checkout/provisional-po/${poId}/cancel`)
            .then(response => {
                alert('PO cancelled successfully');
                location.reload();
            })
            .catch(error => {
                alert('Error cancelling PO');
            });
    }
}
</script>
@endpush
@endsection
```

---

## TASK 70-72: Additional Views (Quick Specs)

### TASK 70: Payment Receipts View
**File**: `buyer/payments/receipts.blade.php`
- List all payment receipts
- Show payment status (pending, verified, rejected)
- Download proof of payment
- View associated order

### TASK 71: Purchase Orders List
**File**: `buyer/orders/purchase-orders.blade.php`
- Similar to tentative orders but for converted POs
- Show all confirmed purchase orders
- Download PO PDFs
- Link to associated orders

### TASK 72: Goods Tracking Interface
**File**: `buyer/shipping/tracking.blade.php` (enhance existing)
- Timeline view of shipment status
- Tracking number and courier details
- Estimated delivery date
- Confirm goods received button
- Upload delivery photos

---

## Implementation Checklist

### Task 67: Active Orders
- [ ] Create `buyer/orders/active.blade.php`
- [ ] Add order cards layout
- [ ] Add quick action buttons
- [ ] Add cancel order functionality
- [ ] Test with various order statuses
- [ ] Mobile responsive check

### Task 68: Orders History
- [ ] Create `buyer/orders/history.blade.php`
- [ ] Add filters (status, date, search)
- [ ] Add orders table
- [ ] Add download invoice function
- [ ] Test pagination
- [ ] Test all filters

### Task 69: Tentative Orders
- [ ] Create `buyer/orders/tentative.blade.php`
- [ ] Add PO cards with expiry countdown
- [ ] Add payment submission button
- [ ] Add cancel PO function
- [ ] Test expired PO display
- [ ] Test payment flow

### Task 70-72: Remaining Views
- [ ] Create payment receipts view
- [ ] Create purchase orders view
- [ ] Enhance tracking interface
- [ ] Add all necessary actions
- [ ] Complete testing

---

**Estimated Total**: 18-22 hours for all buyer order management features

