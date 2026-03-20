@extends('buyer.layouts.app')

@section('title', 'Payment History')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-history"></i> Payment History</h2>
            <a href="{{ route('buyer.payments.receipts') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Receipts
            </a>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-success text-white shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title">Total Paid</h6>
                        <h3 class="mb-0">INR {{ number_format($stats['total_paid'], 2) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-primary text-white shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title">Total Transactions</h6>
                        <h3 class="mb-0">{{ $stats['total_transactions'] }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title">Verified Payments</h6>
                        <h3 class="mb-0">{{ $stats['verified_count'] }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title">Pending Verification</h6>
                        <h3 class="mb-0">{{ $stats['pending_count'] }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Date Filter -->
        <div class="card mb-3">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">From Date</label>
                        <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">To Date</label>
                        <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                    </div>
                    @if (request()->hasAny(['from_date', 'to_date']))
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <a href="{{ route('buyer.payments.history') }}" class="btn btn-secondary w-100">
                                <i class="fas fa-redo"></i> Reset
                            </a>
                        </div>
                    @endif
                </form>
            </div>
        </div>

        <!-- Payment History by Month -->
        @if ($receiptsByMonth->isEmpty())
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-receipt fa-4x text-muted mb-3"></i>
                    <p class="text-muted">No payment history found</p>
                </div>
            </div>
        @else
            @foreach ($receiptsByMonth as $month => $receipts)
                <div class="card shadow-sm mb-3">
                    <div class="card-header bg-light">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="m-0">
                                <i class="fas fa-calendar"></i>
                                {{ \Carbon\Carbon::parse($month . '-01')->format('F Y') }}
                            </h5>
                            <span class="badge bg-primary">
                                {{ $receipts->count() }} Payments | INR
                                {{ number_format($receipts->sum('received_amount'), 2) }}
                            </span>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Receipt #</th>
                                        <th>Order #</th>
                                        <th>Amount</th>
                                        <th>Mode</th>
                                        <th>Reference</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($receipts as $receipt)
                                        <tr>
                                            <td>{{ $receipt->receipt_date->format('d M') }}</td>
                                            <td><small>{{ $receipt->receipt_number }}</small></td>
                                            <td>
                                                @if ($receipt->order)
                                                    <a href="{{ route('buyer.orders.show', $receipt->order_id) }}">
                                                        {{ $receipt->order->order_number }}
                                                    </a>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td><strong>INR {{ number_format($receipt->received_amount, 2) }}</strong></td>
                                            <td>
                                                <span class="badge bg-info">
                                                    {{ strtoupper(str_replace('_', ' ', $receipt->payment_mode)) }}
                                                </span>
                                            </td>
                                            <td><small>{{ $receipt->reference_number }}</small></td>
                                            <td>
                                                <span class="badge bg-{{ $receipt->statusBadge }}">
                                                    {{ $receipt->statusLabel }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('buyer.payments.receipts.show', $receipt->id) }}"
                                                        class="btn btn-outline-primary" title="View">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('buyer.payments.receipts.pdf', $receipt->id) }}"
                                                        class="btn btn-outline-success" title="Download">
                                                        <i class="fas fa-download"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
@endsection
