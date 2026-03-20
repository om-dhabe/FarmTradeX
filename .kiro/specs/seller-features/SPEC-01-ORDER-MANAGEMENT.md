# TASK 52-54: Seller Order Management Features
## Detailed Implementation Specification

**Module**: Seller Order Management  
**Tasks**: 52, 53, 54  
**Priority**: 🔴 CRITICAL  
**Estimated Effort**: 13-15 hours  
**Dependencies**: None (All backend complete)

---

## Overview

This specification covers the seller's order management interface, including sales orders listing, proforma invoice management, and active vs closed orders segregation. These features allow sellers to efficiently track and manage all orders for products they've sold.

---

## TASK 52: Sales Orders List View

### Feature Description
Display a comprehensive list of all orders containing the seller's products with filtering, sorting, and quick action capabilities.

### User Story
```
As a Seller,
I want to view all orders for my products,
So that I can track sales and fulfill orders efficiently.
```

### Current Implementation Status
✅ **Backend Complete**
- Controller: `TraderOrderController@index()`
- Route: `trader.seller-orders.index`
- Model: `TraderOrder`
- View: `trader/seller-orders/index.blade.php` (EXISTS)

### Technical Specifications

#### Controller Method (Already Exists)
**File**: `app/Http/Controllers/Trader/TraderOrderController.php`
**Method**: `index()`

```php
public function index(Request $request)
{
    $trader = auth('trader')->user();
    
    $query = TraderOrder::where('trader_id', $trader->id)
        ->with(['parentOrder', 'orderItems.product']);
    
    // Apply filters
    if ($request->has('status')) {
        $query->where('status', $request->status);
    }
    
    if ($request->has('date_from')) {
        $query->whereDate('created_at', '>=', $request->date_from);
    }
    
    if ($request->has('date_to')) {
        $query->whereDate('created_at', '<=', $request->date_to);
    }
    
    if ($request->has('search')) {
        $query->where(function($q) use ($request) {
            $q->where('trader_order_number', 'like', '%'.$request->search.'%')
              ->orWhere('supplier_po_number', 'like', '%'.$request->search.'%');
        });
    }
    
    $orders = $query->latest()->paginate(20);
    
    return view('trader.seller-orders.index', compact('orders'));
}
```

#### View Enhancement Required
**File**: `resources/views/trader/seller-orders/index.blade.php`

**Current State**: Basic listing exists
**Enhancement Needed**: Improve UI/UX

**New Layout Structure**:
```blade
@extends('trader.layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-shopping-cart"></i> Sales Orders</h2>
        <div>
            <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#filterModal">
                <i class="fas fa-filter"></i> Filters
            </button>
            <button class="btn btn-success" onclick="exportOrders()">
                <i class="fas fa-download"></i> Export
            </button>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h6>Pending Orders</h6>
                    <h3>{{ $stats['pending'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6>Processing</h6>
                    <h3>{{ $stats['processing'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h6>Shipped</h6>
                    <h3>{{ $stats['shipped'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6>Completed</h6>
                    <h3>{{ $stats['completed'] }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Filters -->
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('trader.seller-orders.index') }}" class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Search by Order #" value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Pending</option>
                        <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Confirmed</option>
                        <option value="2" {{ request('status') == '2' ? 'selected' : '' }}>Shipped</option>
                        <option value="3" {{ request('status') == '3' ? 'selected' : '' }}>Completed</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="date" name="date_from" class="form-control" 
                           placeholder="From Date" value="{{ request('date_from') }}">
                </div>
                <div class="col-md-2">
                    <input type="date" name="date_to" class="form-control" 
                           placeholder="To Date" value="{{ request('date_to') }}">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Search
                    </button>
                    <a href="{{ route('trader.seller-orders.index') }}" class="btn btn-secondary">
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
                            <th>PO Number</th>
                            <th>Date</th>
                            <th>Buyer</th>
                            <th>Items</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr>
                            <td>
                                <strong>{{ $order->trader_order_number }}</strong>
                            </td>
                            <td>{{ $order->supplier_po_number }}</td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                            <td>
                                {{ $order->buyer_details['name'] ?? 'N/A' }}<br>
                                <small class="text-muted">
                                    {{ $order->buyer_details['phone'] ?? '' }}
                                </small>
                            </td>
                            <td>{{ $order->orderItems->count() }} items</td>
                            <td>
                                <strong>₹{{ number_format($order->total_amount, 2) }}</strong>
                            </td>
                            <td>
                                @if($order->status == 0)
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($order->status == 1)
                                    <span class="badge bg-info">Confirmed</span>
                                @elseif($order->status == 2)
                                    <span class="badge bg-primary">Shipped</span>
                                @else
                                    <span class="badge bg-success">Completed</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('trader.seller-orders.show', $order->id) }}" 
                                   class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if($order->status < 2)
                                <button class="btn btn-sm btn-success" 
                                        onclick="updateStatus({{ $order->id }}, {{ $order->status + 1 }})">
                                    <i class="fas fa-check"></i>
                                </button>
                                @endif
                                <a href="{{ route('trader.seller-orders.download-pdf', $order->id) }}" 
                                   class="btn btn-sm btn-secondary">
                                    <i class="fas fa-download"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No orders found</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-3">
                {{ $orders->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Filter Modal -->
<div class="modal fade" id="filterModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Advanced Filters</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="GET" action="{{ route('trader.seller-orders.index') }}">
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Order Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="0">Pending</option>
                            <option value="1">Confirmed</option>
                            <option value="2">Shipped</option>
                            <option value="3">Completed</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Date Range</label>
                        <input type="date" name="date_from" class="form-control mb-2">
                        <input type="date" name="date_to" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Amount Range</label>
                        <input type="number" name="amount_min" class="form-control mb-2" 
                               placeholder="Min Amount">
                        <input type="number" name="amount_max" class="form-control" 
                               placeholder="Max Amount">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Apply Filters</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function updateStatus(orderId, newStatus) {
    if(confirm('Update order status?')) {
        axios.post(`/trader/seller-orders/${orderId}/update-status`, {
            status: newStatus
        }).then(response => {
            location.reload();
        }).catch(error => {
            alert('Error updating status');
        });
    }
}

function exportOrders() {
    window.location.href = '{{ route("trader.seller-orders.index") }}?export=csv';
}
</script>
@endpush
@endsection
```

#### Additional Controller Methods Needed

**Export Functionality**:
```php
public function exportOrders(Request $request)
{
    $trader = auth('trader')->user();
    
    $orders = TraderOrder::where('trader_id', $trader->id)
        ->with(['parentOrder', 'orderItems'])
        ->get();
    
    $csv = "Order Number,PO Number,Date,Buyer,Items,Amount,Status\n";
    
    foreach($orders as $order) {
        $csv .= implode(',', [
            $order->trader_order_number,
            $order->supplier_po_number,
            $order->created_at->format('Y-m-d'),
            $order->buyer_details['name'] ?? 'N/A',
            $order->orderItems->count(),
            $order->total_amount,
            $order->getStatusLabel()
        ]) . "\n";
    }
    
    return response($csv)
        ->header('Content-Type', 'text/csv')
        ->header('Content-Disposition', 'attachment; filename="orders-'.date('Y-m-d').'.csv"');
}
```

### Acceptance Criteria
- [ ] Seller can view all their orders in a paginated list
- [ ] Orders show correct status badges
- [ ] Quick filters work (search, status, date)
- [ ] Advanced filters modal works
- [ ] Statistics cards show accurate counts
- [ ] Export to CSV functionality works
- [ ] Quick action buttons (view, update status, download) work
- [ ] Responsive design works on mobile
- [ ] Loading states shown during API calls

### Testing Checklist
- [ ] Test with 0 orders (empty state)
- [ ] Test with 100+ orders (pagination)
- [ ] Test all status filters
- [ ] Test date range filters
- [ ] Test search functionality
- [ ] Test export feature
- [ ] Test status update
- [ ] Test on mobile devices

---

## TASK 53: Proforma Invoices Management

### Feature Description
Allow sellers to view proforma invoices (provisional POs) created by buyers that include their products.

### User Story
```
As a Seller,
I want to view proforma invoices for my products,
So that I can prepare inventory before order confirmation.
```

### Current Implementation Status
⚠️ **Partial Backend**
- Controller: `ProvisionalPOController` exists but buyer-focused
- Route: `trader.provisional-pos.index` exists
- Model: `ProvisionalPO`
- View: `trader/provisional-pos/index.blade.php` needs enhancement

### Technical Specifications

#### New Controller Method Needed
**File**: `app/Http/Controllers/Trader/ProvisionalPOController.php`

```php
public function sellerProformaList(Request $request)
{
    $trader = auth('trader')->user();
    
    // Get POs that contain trader's products
    $query = ProvisionalPO::whereHas('items', function($q) use ($trader) {
        $q->whereHas('product', function($q2) use ($trader) {
            $q2->where('trader_id', $trader->id);
        });
    })->with(['buyer', 'items.product']);
    
    // Filters
    if ($request->has('status')) {
        $query->where('status', $request->status);
    }
    
    $proformas = $query->latest()->paginate(20);
    
    // Calculate seller's portion of each PO
    foreach($proformas as $po) {
        $po->seller_items = $po->items->filter(function($item) use ($trader) {
            return $item->product->trader_id == $trader->id;
        });
        $po->seller_total = $po->seller_items->sum('total_price');
    }
    
    return view('trader.proforma-invoices.index', compact('proformas'));
}
```

#### View Implementation
**File**: `resources/views/trader/proforma-invoices/index.blade.php` (NEW)

```blade
@extends('trader.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-file-invoice"></i> Proforma Invoices</h2>
    </div>

    <!-- Status Tabs -->
    <ul class="nav nav-tabs mb-3">
        <li class="nav-item">
            <a class="nav-link {{ !request('status') ? 'active' : '' }}" 
               href="{{ route('trader.proforma-invoices.index') }}">
                All
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request('status') == 'pending' ? 'active' : '' }}" 
               href="?status=pending">
                Pending Approval
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request('status') == 'approved' ? 'active' : '' }}" 
               href="?status=approved">
                Approved - Awaiting Payment
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request('status') == 'payment_submitted' ? 'active' : '' }}" 
               href="?status=payment_submitted">
                Payment Submitted
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request('status') == 'converted' ? 'active' : '' }}" 
               href="?status=converted">
                Converted to Orders
            </a>
        </li>
    </ul>

    <!-- Proforma List -->
    <div class="row">
        @forelse($proformas as $po)
        <div class="col-md-6 mb-3">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <strong>{{ $po->po_number }}</strong>
                    <span class="badge bg-{{ $po->getStatusColor() }}">
                        {{ $po->getStatusLabel() }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-6">
                            <small class="text-muted">Buyer:</small><br>
                            <strong>{{ $po->buyer->business_name }}</strong>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Date:</small><br>
                            {{ $po->created_at->format('d M Y') }}
                        </div>
                    </div>
                    
                    <div class="row mb-2">
                        <div class="col-6">
                            <small class="text-muted">Your Items:</small><br>
                            <strong>{{ $po->seller_items->count() }} products</strong>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Your Amount:</small><br>
                            <strong>₹{{ number_format($po->seller_total, 2) }}</strong>
                        </div>
                    </div>

                    @if($po->expires_at)
                    <div class="alert alert-warning mb-2">
                        <small>
                            <i class="fas fa-clock"></i> 
                            Expires: {{ $po->expires_at->format('d M Y') }}
                            ({{ $po->expires_at->diffForHumans() }})
                        </small>
                    </div>
                    @endif
                </div>
                <div class="card-footer">
                    <a href="{{ route('trader.proforma-invoices.show', $po->id) }}" 
                       class="btn btn-sm btn-primary">
                        <i class="fas fa-eye"></i> View Details
                    </a>
                    <a href="{{ route('trader.proforma-invoices.download', $po->id) }}" 
                       class="btn btn-sm btn-secondary">
                        <i class="fas fa-download"></i> Download PDF
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <i class="fas fa-file-invoice fa-4x text-muted mb-3"></i>
            <p class="text-muted">No proforma invoices found</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-3">
        {{ $proformas->links() }}
    </div>
</div>
@endsection
```

#### Detail View
**File**: `resources/views/trader/proforma-invoices/show.blade.php` (NEW)

```blade
@extends('trader.layouts.app')

@section('content')
<div class="container">
    <div class="mb-4">
        <a href="{{ route('trader.proforma-invoices.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <h4>Proforma Invoice: {{ $proforma->po_number }}</h4>
        </div>
        <div class="card-body">
            <!-- Buyer Details -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <h6>Buyer Information</h6>
                    <p>
                        <strong>{{ $proforma->buyer->business_name }}</strong><br>
                        {{ $proforma->buyer->email }}<br>
                        {{ $proforma->buyer->mobile }}
                    </p>
                </div>
                <div class="col-md-6 text-end">
                    <h6>Invoice Details</h6>
                    <p>
                        <strong>PO #:</strong> {{ $proforma->po_number }}<br>
                        <strong>Date:</strong> {{ $proforma->created_at->format('d M Y') }}<br>
                        <strong>Status:</strong> 
                        <span class="badge bg-{{ $proforma->getStatusColor() }}">
                            {{ $proforma->getStatusLabel() }}
                        </span>
                    </p>
                </div>
            </div>

            <!-- Items Table (Seller's Items Only) -->
            <h6>Your Items</h6>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($proforma->seller_items as $item)
                    <tr>
                        <td>{{ $item->product->product_name }}</td>
                        <td>{{ $item->quantity }} {{ $item->unit }}</td>
                        <td>₹{{ number_format($item->unit_price, 2) }}</td>
                        <td>₹{{ number_format($item->total_price, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">Your Total:</th>
                        <th>₹{{ number_format($proforma->seller_total, 2) }}</th>
                    </tr>
                </tfoot>
            </table>

            <!-- Actions -->
            <div class="text-end mt-3">
                <a href="{{ route('trader.proforma-invoices.download', $proforma->id) }}" 
                   class="btn btn-primary">
                    <i class="fas fa-download"></i> Download PDF
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
```

#### Route Additions Needed
**File**: `routes/web.php`

```php
// Add to trader group
Route::prefix('proforma-invoices')->name('proforma-invoices.')->group(function () {
    Route::get('/', [ProvisionalPOController::class, 'sellerProformaList'])->name('index');
    Route::get('/{id}', [ProvisionalPOController::class, 'showSellerProforma'])->name('show');
    Route::get('/{id}/download', [ProvisionalPOController::class, 'downloadSellerPDF'])->name('download');
});
```

### Acceptance Criteria
- [ ] Seller can view all POs containing their products
- [ ] POs filtered to show only seller's items
- [ ] Correct seller subtotal calculated
- [ ] Status tabs work correctly
- [ ] Detail view shows seller's items only
- [ ] PDF download works
- [ ] Expiry dates displayed correctly

---

## TASK 54: Active vs Closed Orders

### Feature Description
Segregate orders into "Active" (pending/processing/shipped) and "Closed" (delivered/completed/cancelled) tabs for better organization.

### User Story
```
As a Seller,
I want to see active and closed orders separately,
So that I can focus on orders requiring action.
```

### Technical Specifications

#### Enhancement to Existing View
**File**: `resources/views/trader/seller-orders/index.blade.php`

**Add Tab Navigation**:
```blade
<!-- Add after page header, before statistics cards -->
<ul class="nav nav-tabs mb-3">
    <li class="nav-item">
        <a class="nav-link {{ !request('filter') || request('filter') == 'active' ? 'active' : '' }}" 
           href="{{ route('trader.seller-orders.index', ['filter' => 'active']) }}">
            <i class="fas fa-tasks"></i> Active Orders
            <span class="badge bg-primary ms-2">{{ $activeCount }}</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request('filter') == 'closed' ? 'active' : '' }}" 
           href="{{ route('trader.seller-orders.index', ['filter' => 'closed']) }}">
            <i class="fas fa-check-circle"></i> Closed Orders
            <span class="badge bg-secondary ms-2">{{ $closedCount }}</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request('filter') == 'all' ? 'active' : '' }}" 
           href="{{ route('trader.seller-orders.index', ['filter' => 'all']) }}">
            <i class="fas fa-list"></i> All Orders
        </a>
    </li>
</ul>
```

#### Controller Enhancement
**File**: `app/Http/Controllers/Trader/TraderOrderController.php`

**Update index() method**:
```php
public function index(Request $request)
{
    $trader = auth('trader')->user();
    
    $query = TraderOrder::where('trader_id', $trader->id)
        ->with(['parentOrder', 'orderItems.product']);
    
    // Apply active/closed filter
    $filter = $request->get('filter', 'active');
    
    if ($filter == 'active') {
        // Status: 0=Pending, 1=Confirmed, 2=Shipped
        $query->whereIn('status', [0, 1, 2]);
    } elseif ($filter == 'closed') {
        // Status: 3=Completed, also include cancelled
        $query->where(function($q) {
            $q->where('status', 3)
              ->orWhereNotNull('cancelled_at');
        });
    }
    // 'all' filter applies no status restriction
    
    // Apply other filters
    if ($request->has('status')) {
        $query->where('status', $request->status);
    }
    
    if ($request->has('date_from')) {
        $query->whereDate('created_at', '>=', $request->date_from);
    }
    
    if ($request->has('date_to')) {
        $query->whereDate('created_at', '<=', $request->date_to);
    }
    
    if ($request->has('search')) {
        $query->where(function($q) use ($request) {
            $q->where('trader_order_number', 'like', '%'.$request->search.'%')
              ->orWhere('supplier_po_number', 'like', '%'.$request->search.'%');
        });
    }
    
    $orders = $query->latest()->paginate(20);
    
    // Get counts for badges
    $activeCount = TraderOrder::where('trader_id', $trader->id)
        ->whereIn('status', [0, 1, 2])
        ->count();
    
    $closedCount = TraderOrder::where('trader_id', $trader->id)
        ->where(function($q) {
            $q->where('status', 3)->orWhereNotNull('cancelled_at');
        })
        ->count();
    
    // Statistics
    $stats = [
        'pending' => TraderOrder::where('trader_id', $trader->id)->where('status', 0)->count(),
        'processing' => TraderOrder::where('trader_id', $trader->id)->where('status', 1)->count(),
        'shipped' => TraderOrder::where('trader_id', $trader->id)->where('status', 2)->count(),
        'completed' => TraderOrder::where('trader_id', $trader->id)->where('status', 3)->count(),
    ];
    
    return view('trader.seller-orders.index', compact('orders', 'activeCount', 'closedCount', 'stats', 'filter'));
}
```

### Acceptance Criteria
- [ ] Active tab shows only pending/confirmed/shipped orders
- [ ] Closed tab shows only completed/cancelled orders
- [ ] Badge counts are accurate
- [ ] Tab selection persists with filters
- [ ] Statistics cards update based on tab
- [ ] URL includes filter parameter
- [ ] Default shows active orders

---

## Implementation Checklist

### Task 52: Sales Orders List
- [ ] Enhance view with statistics cards
- [ ] Add quick filters form
- [ ] Add advanced filters modal
- [ ] Implement export functionality
- [ ] Add update status button
- [ ] Add download PDF button
- [ ] Test pagination
- [ ] Test all filters
- [ ] Mobile responsive check

### Task 53: Proforma Invoices
- [ ] Create `ProvisionalPOController::sellerProformaList()`
- [ ] Create `ProvisionalPOController::showSellerProforma()`
- [ ] Create `ProvisionalPOController::downloadSellerPDF()`
- [ ] Create `proforma-invoices/index.blade.php`
- [ ] Create `proforma-invoices/show.blade.php`
- [ ] Add routes
- [ ] Test seller-specific filtering
- [ ] Test PDF download
- [ ] Test status tabs

### Task 54: Active vs Closed
- [ ] Add tab navigation to view
- [ ] Update controller index method
- [ ] Add badge counts query
- [ ] Test active filter
- [ ] Test closed filter
- [ ] Test all filter
- [ ] Test count badges
- [ ] Test filter persistence

---

## Testing Scenarios

### Scenario 1: Empty State
- New seller with 0 orders
- Verify empty state message shows
- Verify statistics show 0

### Scenario 2: Full Workflow
1. Create test orders for seller
2. Verify orders appear in list
3. Test each status filter
4. Test date range filter
5. Test search functionality
6. Update order status
7. Verify status change reflected
8. Test export
9. Test PDF download

### Scenario 3: Proforma Invoices
1. Create PO with seller's products
2. Verify PO appears in seller's list
3. Check only seller's items shown
4. Verify seller total calculated correctly
5. Test status filters
6. Test detail view
7. Test PDF download

### Scenario 4: Active/Closed Segregation
1. Create orders in various statuses
2. Verify active tab shows correct orders
3. Verify closed tab shows correct orders
4. Verify badge counts match
5. Complete an active order
6. Verify it moves to closed tab

---

## UI/UX Considerations

### Color Coding
- Pending: Yellow/Warning
- Confirmed: Blue/Info
- Shipped: Purple/Primary
- Completed: Green/Success
- Cancelled: Red/Danger

### Icons
- Orders: `fa-shopping-cart`
- View: `fa-eye`
- Download: `fa-download`
- Update: `fa-check`
- Export: `fa-file-export`
- Filter: `fa-filter`
- Search: `fa-search`

### Responsive Design
- Mobile: Stack cards vertically
- Tablet: 2 columns
- Desktop: Full table view
- Hide less important columns on mobile

---

## Performance Optimization

### Database Queries
- Use eager loading for relationships
- Add indexes on frequently filtered columns
- Cache statistics queries (5 minutes)

### Pagination
- 20 items per page default
- Allow customization (20, 50, 100)

### Export
- Queue for large exports (>1000 records)
- Generate CSV for exports <1000 records
- Email download link for queued exports

---

## Documentation Requirements

- [ ] Add feature documentation to user guide
- [ ] Create video tutorial for sellers
- [ ] Update API documentation
- [ ] Add inline help tooltips

---

**Document Version**: 1.0  
**Last Updated**: October 31, 2025  
**Next Review**: After Implementation
