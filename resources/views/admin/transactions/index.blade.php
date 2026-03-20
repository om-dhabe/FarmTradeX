@extends('admin.layouts.app')

@section('title', 'Transactions Management')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0">Transactions Management</h1>
                <p class="text-muted mb-0">View and manage all financial transactions</p>
            </div>
            <div class="btn-group" role="group">
                <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-money-bill-wave me-1"></i>View Payments
                </a>
                <a href="{{ route('admin.commissions.index') }}" class="btn btn-outline-success btn-sm">
                    <i class="fas fa-percentage me-1"></i>View Commissions
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Filters -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.transactions.index') }}">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Transaction Type</label>
                            <select name="type" class="form-select">
                                <option value="">All Types</option>
                                <option value="commission" {{ request('type') == 'commission' ? 'selected' : '' }}>
                                    Commission</option>
                                <option value="payment" {{ request('type') == 'payment' ? 'selected' : '' }}>Payment
                                </option>
                                <option value="refund" {{ request('type') == 'refund' ? 'selected' : '' }}>Refund</option>
                                <option value="fee" {{ request('type') == 'fee' ? 'selected' : '' }}>Fee</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Date Range</label>
                            <select name="date_range" class="form-select">
                                <option value="">All Time</option>
                                <option value="today" {{ request('date_range') == 'today' ? 'selected' : '' }}>Today
                                </option>
                                <option value="week" {{ request('date_range') == 'week' ? 'selected' : '' }}>This Week
                                </option>
                                <option value="month" {{ request('date_range') == 'month' ? 'selected' : '' }}>This Month
                                </option>
                                <option value="year" {{ request('date_range') == 'year' ? 'selected' : '' }}>This Year
                                </option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Search</label>
                            <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                                placeholder="Transaction ID, Trader name...">
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="fas fa-search me-1"></i> Filter
                            </button>
                            <a href="{{ route('admin.transactions.index') }}" class="btn btn-secondary">
                                <i class="fas fa-redo me-1"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Transactions Table -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    Transactions List ({{ $transactions->count() ?? count($transactions) }})
                </h5>
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-outline-info btn-sm" onclick="exportTransactions()">
                        <i class="fas fa-download me-1"></i>Export
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                @if ($transactions && count($transactions) > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Transaction ID</th>
                                    <th>Type</th>
                                    <th>Trader</th>
                                    <th>Amount</th>
                                    <th>Description</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transactions as $transaction)
                                    <tr>
                                        <td>
                                            <strong class="text-primary">#{{ $transaction['id'] }}</strong>
                                        </td>
                                        <td>
                                            @if ($transaction['type'] == 'Commission')
                                                <span class="badge bg-success">
                                                    <i class="fas fa-percentage me-1"></i>Commission
                                                </span>
                                            @elseif($transaction['type'] == 'Payment')
                                                <span class="badge bg-primary">
                                                    <i class="fas fa-money-bill-wave me-1"></i>Payment
                                                </span>
                                            @elseif($transaction['type'] == 'Refund')
                                                <span class="badge bg-warning text-dark">
                                                    <i class="fas fa-undo me-1"></i>Refund
                                                </span>
                                            @elseif($transaction['type'] == 'Fee')
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-minus-circle me-1"></i>Fee
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">{{ $transaction['type'] }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $transaction['trader'] }}</strong>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                @if (in_array($transaction['type'], ['Commission', 'Payment']))
                                                    <span class="text-success fw-bold">
                                                        +₹{{ number_format($transaction['amount'], 2) }}
                                                    </span>
                                                @else
                                                    <span class="text-danger fw-bold">
                                                        -₹{{ number_format($transaction['amount'], 2) }}
                                                    </span>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div class="small">
                                                @if ($transaction['type'] == 'Commission')
                                                    Commission earned on order fulfillment
                                                @elseif($transaction['type'] == 'Payment')
                                                    Payment received from trader
                                                @elseif($transaction['type'] == 'Refund')
                                                    Refund processed to trader
                                                @elseif($transaction['type'] == 'Fee')
                                                    Platform fee charged
                                                @else
                                                    Transaction processed
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div class="small">
                                                {{ \Carbon\Carbon::parse($transaction['date'])->format('d M Y') }}
                                                <br><span
                                                    class="text-muted">{{ \Carbon\Carbon::parse($transaction['date'])->diffForHumans() }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle me-1"></i>Completed
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-sm btn-outline-info"
                                                    onclick="viewTransaction({{ $transaction['id'] }})"
                                                    title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-secondary"
                                                    onclick="downloadReceipt({{ $transaction['id'] }})"
                                                    title="Download Receipt">
                                                    <i class="fas fa-download"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-exchange-alt text-muted" style="font-size: 3rem;"></i>
                        <h5 class="text-muted mt-3">No Transactions Found</h5>
                        <p class="text-muted">
                            @if (request()->hasAny(['type', 'date_range', 'search']))
                                No transactions match your filter criteria. Try adjusting your filters.
                            @else
                                No transactions have been recorded yet.
                            @endif
                        </p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Transaction Summary Cards -->
        <div class="row mt-4">
            <div class="col-md-3">
                <div class="card border-success">
                    <div class="card-body text-center">
                        <i class="fas fa-arrow-up text-success" style="font-size: 2rem;"></i>
                        <h5 class="card-title mt-2">Total Income</h5>
                        <h3 class="text-success">
                            ₹{{ number_format($transactions->whereIn('type', ['Commission', 'Payment'])->sum('amount'), 2) }}
                        </h3>
                        <small class="text-muted">{{ $transactions->whereIn('type', ['Commission', 'Payment'])->count() }}
                            transactions</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-danger">
                    <div class="card-body text-center">
                        <i class="fas fa-arrow-down text-danger" style="font-size: 2rem;"></i>
                        <h5 class="card-title mt-2">Total Expenses</h5>
                        <h3 class="text-danger">
                            ₹{{ number_format($transactions->whereIn('type', ['Refund', 'Fee'])->sum('amount'), 2) }}
                        </h3>
                        <small class="text-muted">{{ $transactions->whereIn('type', ['Refund', 'Fee'])->count() }}
                            transactions</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-info">
                    <div class="card-body text-center">
                        <i class="fas fa-balance-scale text-info" style="font-size: 2rem;"></i>
                        <h5 class="card-title mt-2">Net Balance</h5>
                        <h3 class="text-info">
                            ₹{{ number_format(
                                $transactions->whereIn('type', ['Commission', 'Payment'])->sum('amount') -
                                    $transactions->whereIn('type', ['Refund', 'Fee'])->sum('amount'),
                                2,
                            ) }}
                        </h3>
                        <small class="text-muted">This period</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-primary">
                    <div class="card-body text-center">
                        <i class="fas fa-chart-line text-primary" style="font-size: 2rem;"></i>
                        <h5 class="card-title mt-2">Total Transactions</h5>
                        <h3 class="text-primary">{{ $transactions->count() }}</h3>
                        <small class="text-muted">All time</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function viewTransaction(id) {
                window.location.href = `{{ url('admin/transactions') }}/${id}`;
            }

            function downloadReceipt(id) {
                // Download receipt logic
                window.open(`{{ url('admin/transactions') }}/${id}/receipt`, '_blank');
            }

            function exportTransactions() {
                // Export transactions logic
                window.location.href = `{{ route('admin.transactions.index') }}?export=1`;
            }
        </script>
    @endpush
@endsection
