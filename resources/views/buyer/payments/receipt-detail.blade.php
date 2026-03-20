@extends('buyer.layouts.app')

@section('title', 'Payment Receipt Details')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-receipt"></i> Payment Receipt Details</h2>
            <div>
                <a href="{{ route('buyer.payments.receipts') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Receipts
                </a>
                <a href="{{ route('buyer.payments.receipts.pdf', $receipt->id) }}" class="btn btn-success">
                    <i class="fas fa-download"></i> Download PDF
                </a>
            </div>
        </div>

        <div class="row">
            <!-- Receipt Information -->
            <div class="col-md-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="m-0">Receipt Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small">Receipt Number</label>
                                <div><strong>{{ $receipt->receipt_number }}</strong></div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small">Receipt Date</label>
                                <div>{{ $receipt->receipt_date->format('d M Y') }}</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small">Order Number</label>
                                <div>
                                    @if ($receipt->order)
                                        <a href="{{ route('buyer.orders.show', $receipt->order_id) }}">
                                            {{ $receipt->order->order_number }}
                                        </a>
                                    @else
                                        -
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small">PO Number</label>
                                <div>
                                    @if ($receipt->provisionalPo)
                                        {{ $receipt->provisionalPo->po_number }}
                                    @else
                                        -
                                    @endif
                                </div>
                            </div>
                        </div>

                        <hr>

                        <h6 class="text-primary mb-3">Payment Details</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small">Payment Mode</label>
                                <div>
                                    <span class="badge bg-info">
                                        {{ strtoupper(str_replace('_', ' ', $receipt->payment_mode)) }}
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small">Reference Number</label>
                                <div><strong>{{ $receipt->reference_number }}</strong></div>
                            </div>
                            @if ($receipt->bank_name)
                                <div class="col-md-6 mb-3">
                                    <label class="text-muted small">Bank Name</label>
                                    <div>{{ $receipt->bank_name }}</div>
                                </div>
                            @endif
                            @if ($receipt->instrument_date)
                                <div class="col-md-6 mb-3">
                                    <label class="text-muted small">Instrument Date</label>
                                    <div>{{ $receipt->instrument_date->format('d M Y') }}</div>
                                </div>
                            @endif
                        </div>

                        <hr>

                        <h6 class="text-primary mb-3">Amount Breakup</h6>
                        <table class="table table-bordered">
                            <tr>
                                <td>Order Subtotal</td>
                                <td class="text-end"><strong>INR {{ number_format($receipt->order_subtotal, 2) }}</strong>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    Commission
                                    <small class="text-muted">({{ number_format($receipt->commission_rate, 2) }}%)</small>
                                </td>
                                <td class="text-end">
                                    <span class="text-danger">- INR
                                        {{ number_format($receipt->commission_amount, 2) }}</span>
                                </td>
                            </tr>
                            <tr class="table-primary">
                                <td><strong>Amount Received</strong></td>
                                <td class="text-end">
                                    <strong class="fs-5">INR {{ number_format($receipt->received_amount, 2) }}</strong>
                                </td>
                            </tr>
                        </table>

                        @if ($receipt->remarks)
                            <div class="alert alert-info mt-3">
                                <strong>Remarks:</strong> {{ $receipt->remarks }}
                            </div>
                        @endif

                        @if ($receipt->attachment_path)
                            <div class="mt-3">
                                <label class="text-muted small">Payment Proof</label>
                                <div>
                                    <a href="{{ $receipt->attachmentUrl }}" target="_blank"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-paperclip"></i> View Attachment
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Status & Verification -->
            <div class="col-md-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-header">
                        <h6 class="m-0">Verification Status</h6>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <span class="badge bg-{{ $receipt->statusBadge }} fs-5">
                                {{ $receipt->statusLabel }}
                            </span>
                        </div>

                        @if ($receipt->verified_at)
                            <div class="mb-2">
                                <label class="text-muted small">Verified On</label>
                                <div>{{ $receipt->verified_at->format('d M Y H:i') }}</div>
                            </div>
                        @endif

                        @if ($receipt->verification_remarks)
                            <div class="mb-2">
                                <label class="text-muted small">Verification Remarks</label>
                                <div class="alert alert-{{ $receipt->isVerified() ? 'success' : 'danger' }} py-2">
                                    {{ $receipt->verification_remarks }}
                                </div>
                            </div>
                        @endif

                        @if ($receipt->submitted_at)
                            <div class="mb-2">
                                <label class="text-muted small">Submitted On</label>
                                <div>{{ $receipt->submitted_at->format('d M Y H:i') }}</div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Order Items (if available) -->
                @if ($receipt->order && $receipt->order->items)
                    <div class="card shadow-sm">
                        <div class="card-header">
                            <h6 class="m-0">Order Items</h6>
                        </div>
                        <div class="card-body">
                            <div class="list-group list-group-flush">
                                @foreach ($receipt->order->items as $item)
                                    <div class="list-group-item px-0">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <small class="text-muted">{{ $item->product->product_name }}</small>
                                            </div>
                                            <div>
                                                <small>Qty: {{ $item->quantity }}</small>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
