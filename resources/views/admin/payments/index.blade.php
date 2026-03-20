@extends('admin.layouts.app')

@section('title', 'Payments Management')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0">Payments Management</h1>
                <p class="text-muted mb-0">Manage receivables, payables, and payment processing</p>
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

        <!-- Payment Type Tabs -->
        <div class="card mb-4">
            <div class="card-header">
                <ul class="nav nav-tabs card-header-tabs" id="paymentTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active" id="all-tab" href="#all" data-bs-toggle="tab" role="tab"
                            aria-controls="all" aria-selected="true">
                            <i class="fas fa-list me-1"></i>All Payments
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" href="{{ route('admin.payments.receivables') }}" role="tab">
                            <i class="fas fa-arrow-down me-1"></i>Receivables
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" href="{{ route('admin.payments.payables') }}" role="tab">
                            <i class="fas fa-arrow-up me-1"></i>Payables
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" href="{{ route('admin.payments.receipts.index') }}" role="tab">
                            <i class="fas fa-receipt me-1"></i>Payment Receipts
                        </a>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content" id="paymentTabsContent">
                    <div class="tab-pane fade show active" id="all" role="tabpanel" aria-labelledby="all-tab">
                        <!-- Filters -->
                        <form method="GET" action="{{ route('admin.payments.index') }}">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label">Type</label>
                                    <select name="type" class="form-select">
                                        <option value="">All Types</option>
                                        <option value="receivable" {{ request('type') == 'receivable' ? 'selected' : '' }}>
                                            Receivable</option>
                                        <option value="payable" {{ request('payable') == 'payable' ? 'selected' : '' }}>
                                            Payable</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-select">
                                        <option value="">All Status</option>
                                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                                            Pending</option>
                                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>
                                            Completed</option>
                                        <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>
                                            Overdue</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Search</label>
                                    <input type="text" name="search" class="form-control"
                                        value="{{ request('search') }}" placeholder="Trader name, ID...">
                                </div>
                                <div class="col-md-3 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary me-2">
                                        <i class="fas fa-search me-1"></i> Filter
                                    </button>
                                    <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-redo me-1"></i> Reset
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payments Table -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    Payments Overview ({{ $payments->count() ?? count($payments) }})
                </h5>
                <div class="btn-group" role="group">
                    <a href="{{ route('admin.transactions.index') }}" class="btn btn-outline-info btn-sm">
                        <i class="fas fa-history me-1"></i>View Transactions
                    </a>
                    <a href="{{ route('admin.commissions.index') }}" class="btn btn-outline-success btn-sm">
                        <i class="fas fa-percentage me-1"></i>View Commissions
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                @if ($payments && count($payments) > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Trader</th>
                                    <th>Type</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Due Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($payments as $payment)
                                    <tr>
                                        <td>
                                            <strong class="text-primary">#{{ $payment['id'] }}</strong>
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $payment['trader'] }}</strong>
                                            </div>
                                        </td>
                                        <td>
                                            @if ($payment['type'] == 'Receivable')
                                                <span class="badge bg-success">
                                                    <i class="fas fa-arrow-down me-1"></i>Receivable
                                                </span>
                                            @elseif($payment['type'] == 'Payable')
                                                <span class="badge bg-warning text-dark">
                                                    <i class="fas fa-arrow-up me-1"></i>Payable
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">{{ $payment['type'] }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <strong class="text-primary">
                                                ₹{{ number_format($payment['amount'], 2) }}
                                            </strong>
                                        </td>
                                        <td>
                                            @if ($payment['status'] == 'Completed')
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check-circle me-1"></i>Completed
                                                </span>
                                            @elseif($payment['status'] == 'Pending')
                                                <span class="badge bg-warning text-dark">
                                                    <i class="fas fa-clock me-1"></i>Pending
                                                </span>
                                            @elseif($payment['status'] == 'Overdue')
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-exclamation-triangle me-1"></i>Overdue
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">{{ $payment['status'] }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if (isset($payment['due_date']))
                                                <div class="small">
                                                    {{ \Carbon\Carbon::parse($payment['due_date'])->format('d M Y') }}
                                                    <br><span
                                                        class="text-muted">{{ \Carbon\Carbon::parse($payment['due_date'])->diffForHumans() }}</span>
                                                </div>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                @if ($payment['status'] == 'Pending')
                                                    <button type="button" class="btn btn-sm btn-outline-success"
                                                        onclick="processPayment({{ $payment['id'] }})"
                                                        title="Process Payment">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                @endif
                                                <button type="button" class="btn btn-sm btn-outline-info"
                                                    onclick="viewDetails({{ $payment['id'] }})" title="View Details">
                                                    <i class="fas fa-eye"></i>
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
                        <i class="fas fa-money-bill-wave text-muted" style="font-size: 3rem;"></i>
                        <h5 class="text-muted mt-3">No Payments Found</h5>
                        <p class="text-muted">
                            @if (request()->hasAny(['type', 'status', 'search']))
                                No payments match your filter criteria. Try adjusting your filters.
                            @else
                                No payment records have been created yet.
                            @endif
                        </p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Payment Summary Cards -->
        <div class="row mt-4">
            <div class="col-md-3">
                <div class="card border-success">
                    <div class="card-body text-center">
                        <i class="fas fa-arrow-down text-success" style="font-size: 2rem;"></i>
                        <h5 class="card-title mt-2">Total Receivables</h5>
                        <h3 class="text-success">
                            ₹{{ number_format($payments->where('type', 'Receivable')->sum('amount'), 2) }}</h3>
                        <small class="text-muted">{{ $payments->where('type', 'Receivable')->count() }} items</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-warning">
                    <div class="card-body text-center">
                        <i class="fas fa-arrow-up text-warning" style="font-size: 2rem;"></i>
                        <h5 class="card-title mt-2">Total Payables</h5>
                        <h3 class="text-warning">
                            ₹{{ number_format($payments->where('type', 'Payable')->sum('amount'), 2) }}</h3>
                        <small class="text-muted">{{ $payments->where('type', 'Payable')->count() }} items</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-info">
                    <div class="card-body text-center">
                        <i class="fas fa-clock text-info" style="font-size: 2rem;"></i>
                        <h5 class="card-title mt-2">Pending</h5>
                        <h3 class="text-info">
                            ₹{{ number_format($payments->where('status', 'Pending')->sum('amount'), 2) }}</h3>
                        <small class="text-muted">{{ $payments->where('status', 'Pending')->count() }} items</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-success">
                    <div class="card-body text-center">
                        <i class="fas fa-check-circle text-success" style="font-size: 2rem;"></i>
                        <h5 class="card-title mt-2">Completed</h5>
                        <h3 class="text-success">
                            ₹{{ number_format($payments->where('status', 'Completed')->sum('amount'), 2) }}</h3>
                        <small class="text-muted">{{ $payments->where('status', 'Completed')->count() }} items</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Process Payment Modal -->
    <div class="modal fade" id="processModal" tabindex="-1" aria-labelledby="processModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="processModalLabel">Process Payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="processForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <p>Are you sure you want to mark this payment as processed?</p>
                        <div class="mb-3">
                            <label for="process_notes" class="form-label">Notes (Optional)</label>
                            <textarea class="form-control" id="process_notes" name="notes" rows="3"
                                placeholder="Add processing notes..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Process Payment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function processPayment(id) {
                const form = document.getElementById('processForm');
                form.action = `{{ url('admin/payments') }}/${id}/process`;
                new bootstrap.Modal(document.getElementById('processModal')).show();
            }

            function viewDetails(id) {
                // Redirect to payment details page (if exists)
                window.location.href = `{{ url('admin/payments') }}/${id}`;
            }
        </script>
    @endpush
@endsection
