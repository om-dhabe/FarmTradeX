@extends('trader.layouts.app')

@section('title', 'Payment Receipt Details')

@section('content')
    <div class="container-fluid py-4">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Payment Receipt Details</h2>
                <p class="text-muted mb-0">Receipt ID: #{{ $payment->id }}</p>
            </div>
            <div>
                @if ($payment->isPaid())
                    <a href="{{ route('trader.payments.receipts.download', $payment->id) }}" class="btn btn-success"
                        target="_blank">
                        <i class="fas fa-download me-1"></i>Download PDF
                    </a>
                @endif
                <a href="{{ route('trader.payments.receipts.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Back to List
                </a>
            </div>
        </div>

        <div class="row">
            <!-- Payment Status Card -->
            <div class="col-md-4 mb-4">
                <div class="card border-{{ $payment->status_badge }}">
                    <div class="card-header bg-{{ $payment->status_badge }} text-white">
                        <h5 class="mb-0">Payment Status</h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <span class="badge bg-{{ $payment->status_badge }} fs-5">
                                {{ $payment->status_label }}
                            </span>
                        </div>

                        @if ($payment->isPaymentRequested())
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i>
                                <strong>Payment Requested</strong><br>
                                <small>{{ $payment->payment_requested_at->format('d M Y, h:i A') }}</small>
                            </div>
                        @endif

                        @if ($payment->isAdminApproved())
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle"></i>
                                <strong>Admin Approved</strong><br>
                                <small>{{ $payment->approved_at->format('d M Y, h:i A') }}</small>
                                @if ($payment->approval_remarks)
                                    <br><small class="text-muted">{{ $payment->approval_remarks }}</small>
                                @endif
                            </div>
                        @endif

                        @if ($payment->is_rejected)
                            <div class="alert alert-danger">
                                <i class="fas fa-times-circle"></i>
                                <strong>Rejected</strong><br>
                                <small>{{ $payment->rejected_at->format('d M Y, h:i A') }}</small>
                                <br><small class="text-muted">{{ $payment->rejection_reason }}</small>
                            </div>
                        @endif

                        @if ($payment->payment_status == 'on_hold' && $payment->hold_reason)
                            <div class="alert alert-warning">
                                <i class="fas fa-pause-circle"></i>
                                <strong>On Hold</strong><br>
                                <small>{{ $payment->hold_reason }}</small>
                            </div>
                        @endif

                        @if ($payment->isGoodsReceived() && !$payment->isPaymentRequested() && !$payment->isPaid())
                            <button type="button" class="btn btn-primary w-100" data-bs-toggle="modal"
                                data-bs-target="#requestModal">
                                <i class="fas fa-paper-plane"></i> Request Payment
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Payment Amount Card -->
            <div class="col-md-8 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Payment Breakdown</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Order Amount:</strong></td>
                                <td class="text-end">
                                    <h5 class="mb-0">₹{{ number_format($payment->order_amount, 2) }}</h5>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Platform Commission ({{ $payment->commission_percentage }}%):</strong></td>
                                <td class="text-end text-danger">
                                    <h5 class="mb-0">- ₹{{ number_format($payment->commission_amount, 2) }}</h5>
                                </td>
                            </tr>
                            <tr class="border-top">
                                <td><strong>Net Payable Amount:</strong></td>
                                <td class="text-end text-success">
                                    <h4 class="mb-0">₹{{ number_format($payment->net_payable, 2) }}</h4>
                                </td>
                            </tr>
                        </table>

                        @if ($payment->payment_due_date)
                            <div class="alert alert-{{ $payment->isOverdue() ? 'danger' : 'info' }} mb-0">
                                <i class="fas fa-calendar-alt"></i>
                                <strong>Payment Due Date:</strong> {{ $payment->payment_due_date->format('d M Y') }}
                                @if ($payment->isOverdue())
                                    <br><small>This payment is overdue!</small>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Order Information -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Order Information</h5>
                    </div>
                    <div class="card-body">
                        @if ($payment->order)
                            <p><strong>Order Number:</strong> {{ $payment->order->order_number }}</p>
                            <p><strong>Order Date:</strong> {{ $payment->order->created_at->format('d M Y, h:i A') }}</p>
                        @endif

                        @if ($payment->traderOrder)
                            <p><strong>Supplier PO:</strong> {{ $payment->traderOrder->supplier_po_number }}</p>
                            <p><strong>Order Status:</strong>
                                <span
                                    class="badge bg-info">{{ ucwords(str_replace('_', ' ', $payment->traderOrder->order_status)) }}</span>
                            </p>
                        @endif

                        @if ($payment->goods_received_confirmed)
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle"></i>
                                <strong>Goods Received</strong><br>
                                <small>{{ $payment->goods_received_date->format('d M Y') }}</small>
                                @if ($payment->goods_receipt_notes)
                                    <br><small class="text-muted">{{ $payment->goods_receipt_notes }}</small>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Payment Details -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Payment Details</h5>
                    </div>
                    <div class="card-body">
                        @if ($payment->isPaid())
                            <p><strong>Payment Date:</strong> {{ $payment->payment_date->format('d M Y, h:i A') }}</p>
                            <p><strong>Payment Method:</strong>
                                <span class="badge bg-secondary">{{ strtoupper($payment->payment_method) }}</span>
                            </p>

                            @if ($payment->payment_reference)
                                <p><strong>Payment Reference:</strong> {{ $payment->payment_reference }}</p>
                            @endif

                            @if ($payment->utr_number)
                                <p><strong>UTR Number:</strong> {{ $payment->utr_number }}</p>
                            @endif

                            @if ($payment->processedBy)
                                <p><strong>Processed By:</strong> {{ $payment->processedBy->name ?? 'Admin' }}</p>
                                <p><strong>Processed At:</strong> {{ $payment->processed_at->format('d M Y, h:i A') }}</p>
                            @endif

                            @if ($payment->payment_remarks)
                                <div class="alert alert-info">
                                    <strong>Remarks:</strong><br>
                                    {{ $payment->payment_remarks }}
                                </div>
                            @endif
                        @else
                            <div class="alert alert-warning">
                                <i class="fas fa-info-circle"></i>
                                Payment details will be available once the payment is processed.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Bank Details -->
        @if ($payment->bankDetail)
            <div class="row">
                <div class="col-12 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Bank Account Details</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Account Holder:</strong> {{ $payment->bankDetail->account_holder_name }}</p>
                                    <p><strong>Account Number:</strong> {{ $payment->bankDetail->account_number }}</p>
                                    <p><strong>Bank Name:</strong> {{ $payment->bankDetail->bank_name }}</p>
                                    <p><strong>Branch:</strong> {{ $payment->bankDetail->branch_name }}</p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>IFSC Code:</strong> {{ $payment->bankDetail->ifsc_code }}</p>
                                    <p><strong>Account Type:</strong> {{ ucfirst($payment->bankDetail->account_type) }}</p>
                                    @if ($payment->bankDetail->swift_code)
                                        <p><strong>SWIFT Code:</strong> {{ $payment->bankDetail->swift_code }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Order Items -->
        @if ($payment->traderOrder && $payment->traderOrder->items->count() > 0)
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Order Items</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Quantity</th>
                                            <th>Price per Unit</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($payment->traderOrder->items as $item)
                                            <tr>
                                                <td>
                                                    <strong>{{ $item->product->product_name ?? 'N/A' }}</strong>
                                                    @if ($item->inventory)
                                                        <br><small class="text-muted">{{ $item->inventory->vehicle_type }}
                                                            - {{ $item->inventory->uom->parameter_value ?? 'N/A' }}</small>
                                                    @endif
                                                </td>
                                                <td>{{ $item->quantity }} units</td>
                                                <td>₹{{ number_format($item->price_per_unit, 2) }}</td>
                                                <td><strong>₹{{ number_format($item->total_amount, 2) }}</strong></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Request Payment Modal -->
    @if ($payment->isGoodsReceived() && !$payment->isPaymentRequested() && !$payment->isPaid())
        <div class="modal fade" id="requestModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('trader.payments.receipts.request', $payment->id) }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">Request Payment</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p><strong>Order:</strong> {{ $payment->order->order_number ?? 'N/A' }}</p>
                            <p><strong>Net Payable:</strong> ₹{{ number_format($payment->net_payable, 2) }}</p>
                            <div class="mb-3">
                                <label for="remarks" class="form-label">Remarks (Optional)</label>
                                <textarea name="remarks" id="remarks" class="form-control" rows="3" maxlength="500"></textarea>
                            </div>
                            <div class="alert alert-info mb-0">
                                <i class="fas fa-info-circle"></i>
                                Your payment request will be sent to admin for approval.
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check"></i> Submit Request
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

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
