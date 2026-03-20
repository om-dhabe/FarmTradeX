@extends('buyer.layouts.app')

@section('title', 'Payment Receipts')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-receipt"></i> Payment Receipts</h2>
            <div>
                <span class="badge bg-success fs-6">
                    Total Paid: INR {{ number_format($totalPaid, 2) }}
                </span>
            </div>
        </div>

        <!-- Filters Card -->
        <div class="card mb-3">
            <div class="card-header">
                <h6 class="m-0"><i class="fas fa-filter"></i> Filters</h6>
            </div>
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-3">
                        <input type="text" name="search" class="form-control"
                            placeholder="Search by Receipt # or Reference #" value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <select name="payment_mode" class="form-select">
                            <option value="">All Payment Modes</option>
                            <option value="bank_transfer"
                                {{ request('payment_mode') == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                            <option value="neft" {{ request('payment_mode') == 'neft' ? 'selected' : '' }}>NEFT</option>
                            <option value="rtgs" {{ request('payment_mode') == 'rtgs' ? 'selected' : '' }}>RTGS</option>
                            <option value="imps" {{ request('payment_mode') == 'imps' ? 'selected' : '' }}>IMPS</option>
                            <option value="upi" {{ request('payment_mode') == 'upi' ? 'selected' : '' }}>UPI</option>
                            <option value="cheque" {{ request('payment_mode') == 'cheque' ? 'selected' : '' }}>Cheque
                            </option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}"
                            placeholder="From Date">
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}"
                            placeholder="To Date">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search"></i> Search
                        </button>
                    </div>
                    <div class="col-md-1">
                        @if (request()->hasAny(['search', 'payment_mode', 'from_date', 'to_date']))
                            <a href="{{ route('buyer.payments.receipts') }}" class="btn btn-secondary w-100">
                                <i class="fas fa-redo"></i>
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <!-- Receipts Table -->
        <div class="card shadow-sm">
            <div class="card-body">
                @if ($receipts->isEmpty())
                    <div class="text-center py-5">
                        <i class="fas fa-receipt fa-4x text-muted mb-3"></i>
                        <p class="text-muted">No payment receipts found</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Receipt #</th>
                                    <th>Date</th>
                                    <th>Order #</th>
                                    <th>Amount</th>
                                    <th>Payment Mode</th>
                                    <th>Reference #</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($receipts as $receipt)
                                    <tr>
                                        <td>
                                            <strong>{{ $receipt->receipt_number }}</strong>
                                        </td>
                                        <td>{{ $receipt->receipt_date->format('d M Y') }}</td>
                                        <td>
                                            @if ($receipt->order)
                                                <a href="{{ route('buyer.orders.show', $receipt->order_id) }}">
                                                    {{ $receipt->order->order_number }}
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            <strong>INR {{ number_format($receipt->received_amount, 2) }}</strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">
                                                {{ strtoupper(str_replace('_', ' ', $receipt->payment_mode)) }}
                                            </span>
                                        </td>
                                        <td>
                                            <small>{{ $receipt->reference_number }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $receipt->statusBadge }}">
                                                {{ $receipt->statusLabel }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('buyer.payments.receipts.show', $receipt->id) }}"
                                                    class="btn btn-outline-primary" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('buyer.payments.receipts.pdf', $receipt->id) }}"
                                                    class="btn btn-outline-success" title="Download PDF">
                                                    <i class="fas fa-download"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-3">
                        {{ $receipts->links() }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h5>Total Verified Payments</h5>
                        <h3>INR {{ number_format($totalPaid, 2) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h5>Total Receipts</h5>
                        <h3>{{ $receipts->total() }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h5>Payment History</h5>
                        <a href="{{ route('buyer.payments.history') }}" class="btn btn-light mt-2">
                            <i class="fas fa-history"></i> View Complete History
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
