@extends('admin.layouts.app')

@section('title', 'Orders Management')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0 text-gray-800">Orders Management</h1>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Orders</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_orders'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pending Confirmation</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['pending_confirmation'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card border-left-info shadow h-100 py-2">
                    <div class="card-body">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Pending Payment</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['pending_payment'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Ready to Split</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['ready_to_split'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card border-left-secondary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">Split Orders</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['split_orders'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 mb-3">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Revenue</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">₹{{ number_format($stats['total_revenue'], 2) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Filter Orders</h6>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('admin.orders.index') }}">
                    <div class="row">
                        <div class="col-md-2">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="">All</option>
                                <optgroup label="Orders">
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending
                                    </option>
                                    <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>
                                        Confirmed</option>
                                    <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>
                                        Processing</option>
                                    <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Shipped
                                    </option>
                                    <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>
                                        Delivered</option>
                                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>
                                        Cancelled</option>
                                </optgroup>
                                <optgroup label="Provisional POs">
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending
                                        Approval</option>
                                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>
                                        Approved
                                    </option>
                                    <option value="payment_submitted"
                                        {{ request('status') == 'payment_submitted' ? 'selected' : '' }}>Payment Submitted
                                    </option>
                                    <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>
                                        Payment Verified</option>
                                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>
                                        Rejected
                                    </option>
                                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>
                                        Cancelled</option>
                                </optgroup>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>Payment Status</label>
                            <select name="payment_status" class="form-control">
                                <option value="">All</option>
                                <option value="pending" {{ request('payment_status') == 'pending' ? 'selected' : '' }}>
                                    Pending
                                </option>
                                <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Paid
                                </option>
                                <option value="failed" {{ request('payment_status') == 'failed' ? 'selected' : '' }}>Failed
                                </option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>Admin Confirmed</label>
                            <select name="admin_confirmed" class="form-control">
                                <option value="">All</option>
                                <option value="yes" {{ request('admin_confirmed') == 'yes' ? 'selected' : '' }}>Yes
                                </option>
                                <option value="no" {{ request('admin_confirmed') == 'no' ? 'selected' : '' }}>No
                                </option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>Split Status</label>
                            <select name="split_to_traders" class="form-control">
                                <option value="">All</option>
                                <option value="yes" {{ request('split_to_traders') == 'yes' ? 'selected' : '' }}>Split
                                </option>
                                <option value="no" {{ request('split_to_traders') == 'no' ? 'selected' : '' }}>Not
                                    Split
                                </option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label>Search</label>
                            <input type="text" name="search" class="form-control"
                                placeholder="Order number or buyer name" value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-3">
                            <label>From Date</label>
                            <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                        </div>
                        <div class="col-md-3">
                            <label>To Date</label>
                            <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary mr-2">Apply Filters</button>
                            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Clear</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Orders & Provisional POs</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Order/PO #</th>
                                <th>Buyer</th>
                                <th>Date</th>
                                <th>Total Amount</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th>Admin Confirmed</th>
                                <th>Split</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($paginatedItems as $item)
                                <tr>
                                    <td>
                                        @if ($item['type'] === 'order')
                                            <span class="badge bg-success">Order</span>
                                        @else
                                            <span class="badge bg-info">Provisional PO</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ $item['type'] === 'order' ? route('admin.orders.show', $item['id']) : route('admin.provisional-pos.show', $item['id']) }}"
                                            class="font-weight-bold">
                                            {{ $item['number'] }}
                                        </a>
                                    </td>
                                    <td>{{ $item['buyer']->name ?? 'N/A' }}</td>
                                    <td>{{ $item['date'] ? $item['date']->format('d M Y') : 'N/A' }}</td>
                                    <td>₹{{ number_format($item['total_amount'], 2) }}</td>
                                    <td>
                                        @if ($item['type'] === 'order')
                                            <span
                                                class="badge bg-{{ $item['status'] == 'delivered' ? 'success' : ($item['status'] == 'cancelled' ? 'danger' : 'warning') }}">
                                                {{ ucfirst($item['status']) }}
                                            </span>
                                        @else
                                            <span class="badge bg-{{ $item['model']->status_badge }}">
                                                {{ $item['status'] }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item['type'] === 'order')
                                            <span
                                                class="badge bg-{{ $item['payment_status'] == 'paid' ? 'success' : 'warning' }}">
                                                {{ ucfirst($item['payment_status']) }}
                                            </span>
                                        @else
                                            <span
                                                class="badge bg-{{ $item['payment_status'] == 'paid' ? 'success' : ($item['payment_status'] == 'submitted' ? 'primary' : 'warning') }}">
                                                {{ ucfirst($item['payment_status']) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item['admin_confirmed'] === true || $item['admin_confirmed'] == 1)
                                            <span class="badge bg-success"><i class="fas fa-check"></i> Yes</span>
                                        @else
                                            <span class="badge bg-warning"><i class="fas fa-clock"></i> No</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item['split_to_traders'] === true || $item['split_to_traders'] == 1)
                                            <span class="badge bg-info"><i class="fas fa-check"></i> Split</span>
                                        @else
                                            <span class="badge bg-secondary">Not Split</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item['type'] === 'order')
                                            <a href="{{ route('admin.orders.show', $item['id']) }}"
                                                class="btn btn-sm btn-primary" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if (!$item['admin_confirmed'])
                                                <form method="POST"
                                                    action="{{ route('admin.orders.confirm', $item['id']) }}"
                                                    style="display: inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success ml-1"
                                                        title="Confirm Order">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        @else
                                            <a href="{{ route('admin.provisional-pos.show', $item['id']) }}"
                                                class="btn btn-sm btn-primary" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if ($item['model']->isPendingApproval())
                                                <form method="POST"
                                                    action="{{ route('admin.provisional-pos.approve', $item['id']) }}"
                                                    style="display: inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success ml-1"
                                                        title="Approve PO">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                                <button type="button" class="btn btn-sm btn-danger ml-1"
                                                    title="Reject PO"
                                                    onclick="rejectPO({{ $item['id'] }}, '{{ $item['number'] }}')">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            @elseif($item['model']->isPaymentSubmitted())
                                                <a href="{{ route('admin.payments.receipts.show', $item['model']->buyerPaymentReceipt->id ?? 0) }}"
                                                    class="btn btn-sm btn-warning ml-1" title="Review Payment">
                                                    <i class="fas fa-credit-card"></i>
                                                </a>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center">No orders or provisional POs found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-3">
                    {{ $paginatedItems->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function rejectPO(poId, poNumber) {
                Swal.fire({
                    title: 'Reject Provisional PO?',
                    text: `Are you sure you want to reject PO ${poNumber}?`,
                    icon: 'warning',
                    input: 'textarea',
                    inputLabel: 'Rejection Reason',
                    inputPlaceholder: 'Please provide a reason for rejection...',
                    inputAttributes: {
                        'aria-label': 'Rejection reason'
                    },
                    inputValidator: (value) => {
                        if (!value) {
                            return 'Rejection reason is required!';
                        }
                    },
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Reject PO',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Create a form to submit rejection
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = `/admin/provisional-pos/${poId}/reject`;

                        // Add CSRF token
                        const csrfToken = document.createElement('input');
                        csrfToken.type = 'hidden';
                        csrfToken.name = '_token';
                        csrfToken.value = '{{ csrf_token() }}';
                        form.appendChild(csrfToken);

                        // Add rejection reason
                        const reasonInput = document.createElement('input');
                        reasonInput.type = 'hidden';
                        reasonInput.name = 'rejection_reason';
                        reasonInput.value = result.value;
                        form.appendChild(reasonInput);

                        document.body.appendChild(form);
                        form.submit();
                    }
                });
            }
        </script>
    @endpush
@endsection
