@extends('trader.layouts.app')

@section('title', 'Commission Reports')

@section('content')
    <div class="container-fluid py-4">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Commission Reports</h2>
                <p class="text-muted mb-0">View your commission vouchers and earnings summary</p>
            </div>
            <div>
                <a href="{{ route('trader.commissions.summary') }}" class="btn btn-info">
                    <i class="fas fa-chart-line me-1"></i>Earnings Summary
                </a>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#statementModal">
                    <i class="fas fa-download me-1"></i>Download Statement
                </button>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card border-primary">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Total Vouchers</h6>
                                <h3 class="mb-0 text-primary">{{ $stats['total_vouchers'] }}</h3>
                            </div>
                            <div class="text-primary">
                                <i class="fas fa-file-invoice fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-success">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Total Commission</h6>
                                <h3 class="mb-0 text-success">₹{{ number_format($stats['total_commission'], 2) }}</h3>
                            </div>
                            <div class="text-success">
                                <i class="fas fa-money-bill-wave fa-2x"></i>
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
                                <h6 class="text-muted mb-1">This Month</h6>
                                <h3 class="mb-0 text-info">₹{{ number_format($stats['current_month_commission'], 2) }}</h3>
                            </div>
                            <div class="text-info">
                                <i class="fas fa-calendar-check fa-2x"></i>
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
                                <h6 class="text-muted mb-1">Pending Ack.</h6>
                                <h3 class="mb-0 text-warning">{{ $stats['pending_acknowledgement'] }}</h3>
                            </div>
                            <div class="text-warning">
                                <i class="fas fa-clock fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('trader.commissions.index') }}" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="generated" {{ request('status') == 'generated' ? 'selected' : '' }}>Generated
                            </option>
                            <option value="sent" {{ request('status') == 'sent' ? 'selected' : '' }}>Sent</option>
                            <option value="acknowledged" {{ request('status') == 'acknowledged' ? 'selected' : '' }}>
                                Acknowledged</option>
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

                    <div class="col-md-4">
                        <label class="form-label">Search</label>
                        <input type="text" name="search" class="form-control" placeholder="Voucher, Order..."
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

        <!-- Commission Vouchers List -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    Commission Vouchers
                    <span class="badge bg-secondary">{{ $vouchers->total() }} Records</span>
                </h5>
            </div>
            <div class="card-body">
                @if ($vouchers->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Voucher Date</th>
                                    <th>Voucher Number</th>
                                    <th>Order Reference</th>
                                    <th>Order Amount</th>
                                    <th>Commission</th>
                                    <th>GST (18%)</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($vouchers as $voucher)
                                    <tr>
                                        <td>
                                            <strong>{{ $voucher->voucher_date->format('d M Y') }}</strong>
                                        </td>
                                        <td>
                                            <strong class="text-primary">{{ $voucher->voucher_number }}</strong>
                                        </td>
                                        <td>
                                            @if ($voucher->order)
                                                <div>PO: {{ $voucher->order->order_number }}</div>
                                            @endif
                                            @if ($voucher->traderOrder)
                                                <small
                                                    class="text-muted">{{ $voucher->traderOrder->supplier_po_number }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            ₹{{ number_format($voucher->order_subtotal, 2) }}
                                        </td>
                                        <td>
                                            <strong
                                                class="text-danger">₹{{ number_format($voucher->commission_amount, 2) }}</strong>
                                            <br><small class="text-muted">({{ $voucher->commission_rate }}%)</small>
                                        </td>
                                        <td>
                                            ₹{{ number_format($voucher->gst_on_commission, 2) }}
                                        </td>
                                        <td>
                                            <strong
                                                class="text-danger">₹{{ number_format($voucher->total_commission, 2) }}</strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $voucher->status_badge }}">
                                                {{ $voucher->status_label }}
                                            </span>
                                            @if ($voucher->sent_at)
                                                <br><small
                                                    class="text-muted">{{ $voucher->sent_at->format('d M Y') }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group-vertical btn-group-sm">
                                                <a href="{{ route('trader.commissions.show', $voucher->id) }}"
                                                    class="btn btn-primary btn-sm">
                                                    <i class="fas fa-eye"></i> View
                                                </a>

                                                @if ($voucher->status !== 'draft')
                                                    <a href="{{ route('trader.commissions.download-voucher', $voucher->id) }}"
                                                        class="btn btn-success btn-sm" target="_blank">
                                                        <i class="fas fa-download"></i> PDF
                                                    </a>
                                                @endif

                                                @if ($voucher->status === 'sent')
                                                    <form
                                                        action="{{ route('trader.commissions.acknowledge', $voucher->id) }}"
                                                        method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-warning btn-sm w-100"
                                                            onclick="return confirm('Acknowledge receipt of this voucher?')">
                                                            <i class="fas fa-check"></i> Acknowledge
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="table-light fw-bold">
                                    <td colspan="4" class="text-end">Totals:</td>
                                    <td>₹{{ number_format($vouchers->sum('commission_amount'), 2) }}</td>
                                    <td>₹{{ number_format($vouchers->sum('gst_on_commission'), 2) }}</td>
                                    <td>₹{{ number_format($vouchers->sum('total_commission'), 2) }}</td>
                                    <td colspan="2"></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-3">
                        {{ $vouchers->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-file-invoice fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No commission vouchers found</h5>
                        <p class="text-muted">Commission vouchers will appear here once orders are completed.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Download Statement Modal -->
    <div class="modal fade" id="statementModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('trader.commissions.download-statement') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Download Commission Statement</h5>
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
                            Statement will include all generated vouchers within the selected date range.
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

    @if (session('info'))
        <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
            <div class="toast show" role="alert">
                <div class="toast-header bg-info text-white">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong class="me-auto">Info</strong>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                </div>
                <div class="toast-body">
                    {{ session('info') }}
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
