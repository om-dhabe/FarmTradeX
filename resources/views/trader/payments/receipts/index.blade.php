@extends('trader.layouts.app')

@section('title', 'Payment Receipts')

@section('content')
    <div class="container-fluid py-4">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Payment Receipts</h2>
                <p class="text-muted mb-0">View and manage your payment history</p>
            </div>
            <div>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#statementModal">
                    <i class="fas fa-download me-1"></i>Download Statement
                </button>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card border-success">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Total Received</h6>
                                <h3 class="mb-0 text-success">₹{{ number_format($stats['total_received'], 2) }}</h3>
                            </div>
                            <div class="text-success">
                                <i class="fas fa-check-circle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-warning">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Pending Amount</h6>
                                <h3 class="mb-0 text-warning">₹{{ number_format($stats['pending_amount'], 2) }}</h3>
                            </div>
                            <div class="text-warning">
                                <i class="fas fa-clock fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-info">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Processing</h6>
                                <h3 class="mb-0 text-info">₹{{ number_format($stats['processing_amount'], 2) }}</h3>
                            </div>
                            <div class="text-info">
                                <i class="fas fa-spinner fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-primary">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Total Payments</h6>
                                <h3 class="mb-0 text-primary">{{ $stats['paid_count'] }}/{{ $stats['total_count'] }}</h3>
                            </div>
                            <div class="text-primary">
                                <i class="fas fa-receipt fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('trader.payments.receipts.index') }}" class="row g-3">
                    <div class="col-md-2">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing
                            </option>
                            <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="on_hold" {{ request('status') == 'on_hold' ? 'selected' : '' }}>On Hold</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Payment Method</label>
                        <select name="payment_method" class="form-select">
                            <option value="">All Methods</option>
                            @foreach ($paymentMethods as $key => $label)
                                <option value="{{ $key }}"
                                    {{ request('payment_method') == $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">From Date</label>
                        <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">To Date</label>
                        <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Search</label>
                        <input type="text" name="search" class="form-control" placeholder="Order, Reference, UTR..."
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-1 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-filter"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Payments List -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    Payment History
                    <span class="badge bg-secondary">{{ $payments->total() }} Records</span>
                </h5>
            </div>
            <div class="card-body">
                @if ($payments->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Order Reference</th>
                                    <th>Order Amount</th>
                                    <th>Commission</th>
                                    <th>Net Payable</th>
                                    <th>Status</th>
                                    <th>Payment Method</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($payments as $payment)
                                    <tr>
                                        <td>
                                            @if ($payment->payment_date)
                                                <strong>{{ $payment->payment_date->format('d M Y') }}</strong>
                                                <br><small
                                                    class="text-muted">{{ $payment->payment_date->format('h:i A') }}</small>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div>
                                                @if ($payment->order)
                                                    <strong>PO: {{ $payment->order->order_number }}</strong>
                                                @endif
                                                @if ($payment->traderOrder)
                                                    <br><small class="text-muted">Supplier PO:
                                                        {{ $payment->traderOrder->supplier_po_number }}</small>
                                                @endif
                                                @if ($payment->payment_reference)
                                                    <br><small class="badge bg-secondary">Ref:
                                                        {{ $payment->payment_reference }}</small>
                                                @endif
                                                @if ($payment->utr_number)
                                                    <br><small class="badge bg-info">UTR:
                                                        {{ $payment->utr_number }}</small>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <strong>₹{{ number_format($payment->order_amount, 2) }}</strong>
                                        </td>
                                        <td>
                                            <span
                                                class="text-danger">-₹{{ number_format($payment->commission_amount, 2) }}</span>
                                            <br><small class="text-muted">({{ $payment->commission_percentage }}%)</small>
                                        </td>
                                        <td>
                                            <strong
                                                class="text-success">₹{{ number_format($payment->net_payable, 2) }}</strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $payment->status_badge }}">
                                                {{ $payment->status_label }}
                                            </span>
                                            @if ($payment->isPaymentRequested())
                                                <br><small class="badge bg-info mt-1">Requested</small>
                                            @endif
                                            @if ($payment->isAdminApproved())
                                                <br><small class="badge bg-success mt-1">Approved</small>
                                            @endif
                                            @if ($payment->is_rejected)
                                                <br><small class="badge bg-danger mt-1">Rejected</small>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($payment->payment_method)
                                                <span
                                                    class="badge bg-secondary">{{ strtoupper($payment->payment_method) }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group-vertical btn-group-sm">
                                                <a href="{{ route('trader.payments.receipts.show', $payment->id) }}"
                                                    class="btn btn-primary btn-sm">
                                                    <i class="fas fa-eye"></i> View
                                                </a>

                                                @if ($payment->isPaid())
                                                    <a href="{{ route('trader.payments.receipts.download', $payment->id) }}"
                                                        class="btn btn-success btn-sm" target="_blank">
                                                        <i class="fas fa-download"></i> PDF
                                                    </a>
                                                @endif

                                                @if ($payment->isGoodsReceived() && !$payment->isPaymentRequested() && !$payment->isPaid())
                                                    <button type="button" class="btn btn-warning btn-sm"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#requestModal{{ $payment->id }}">
                                                        <i class="fas fa-paper-plane"></i> Request
                                                    </button>
                                                @endif
                                            </div>

                                            <!-- Request Payment Modal -->
                                            @if ($payment->isGoodsReceived() && !$payment->isPaymentRequested() && !$payment->isPaid())
                                                <div class="modal fade" id="requestModal{{ $payment->id }}"
                                                    tabindex="-1">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <form
                                                                action="{{ route('trader.payments.receipts.request', $payment->id) }}"
                                                                method="POST">
                                                                @csrf
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title">Request Payment</h5>
                                                                    <button type="button" class="btn-close"
                                                                        data-bs-dismiss="modal"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <p><strong>Order:</strong>
                                                                        {{ $payment->order->order_number ?? 'N/A' }}</p>
                                                                    <p><strong>Amount:</strong>
                                                                        ₹{{ number_format($payment->net_payable, 2) }}</p>
                                                                    <div class="mb-3">
                                                                        <label for="remarks{{ $payment->id }}"
                                                                            class="form-label">Remarks (Optional)</label>
                                                                        <textarea name="remarks" id="remarks{{ $payment->id }}" class="form-control" rows="3" maxlength="500"></textarea>
                                                                    </div>
                                                                    <div class="alert alert-info">
                                                                        <i class="fas fa-info-circle"></i>
                                                                        Your payment request will be sent to admin for
                                                                        approval.
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        data-bs-dismiss="modal">Cancel</button>
                                                                    <button type="submit" class="btn btn-primary">
                                                                        <i class="fas fa-check"></i> Submit Request
                                                                    </button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-3">
                        {{ $payments->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No payment records found</h5>
                        <p class="text-muted">Your payment history will appear here once orders are completed.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Download Statement Modal -->
    <div class="modal fade" id="statementModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('trader.payments.receipts.statement') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Download Payment Statement</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="from_date" class="form-label">From Date <span
                                    class="text-danger">*</span></label>
                            <input type="date" name="from_date" id="from_date" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="to_date" class="form-label">To Date <span class="text-danger">*</span></label>
                            <input type="date" name="to_date" id="to_date" class="form-control" required>
                        </div>
                        <div class="alert alert-info mb-0">
                            <i class="fas fa-info-circle"></i>
                            Statement will include all paid transactions within the selected date range.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-download"></i> Download PDF
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Success/Error Messages -->
    @if (session('success'))
        <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
            <div class="toast show" role="alert">
                <div class="toast-header bg-success text-white">
                    <i class="fas fa-check-circle me-2"></i>
                    <strong class="me-auto">Success</strong>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                </div>
                <div class="toast-body">
                    {{ session('success') }}
                </div>
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
            <div class="toast show" role="alert">
                <div class="toast-header bg-danger text-white">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong class="me-auto">Error</strong>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                </div>
                <div class="toast-body">
                    {{ session('error') }}
                </div>
            </div>
        </div>
    @endif

    @push('scripts')
        <script>
            // Auto-hide toasts after 5 seconds
            document.addEventListener('DOMContentLoaded', function() {
                const toasts = document.querySelectorAll('.toast');
                toasts.forEach(toast => {
                    setTimeout(() => {
                        toast.classList.remove('show');
                    }, 5000);
                });
            });
        </script>
    @endpush
@endsection
