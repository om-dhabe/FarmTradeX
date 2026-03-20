@extends('trader.layouts.app')

@section('title', 'Commission Voucher Details')

@section('content')
    <div class="container-fluid py-4">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Commission Voucher</h2>
                <p class="text-muted mb-0">{{ $voucher->voucher_number }}</p>
            </div>
            <div>
                <a href="{{ route('trader.commissions.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Back to List
                </a>
                @if ($voucher->status !== 'draft')
                    <a href="{{ route('trader.commissions.download-voucher', $voucher->id) }}" class="btn btn-success"
                        target="_blank">
                        <i class="fas fa-download me-1"></i>Download PDF
                    </a>
                @endif
            </div>
        </div>

        <div class="row">
            <!-- Voucher Details -->
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-file-invoice me-2"></i>Voucher Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Voucher Number:</strong>
                                <p class="text-primary fs-5">{{ $voucher->voucher_number }}</p>
                            </div>
                            <div class="col-md-6">
                                <strong>Voucher Date:</strong>
                                <p>{{ $voucher->voucher_date->format('d M Y, h:i A') }}</p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Status:</strong>
                                <p>
                                    <span class="badge bg-{{ $voucher->status_badge }} fs-6">
                                        {{ $voucher->status_label }}
                                    </span>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <strong>Commission Rate:</strong>
                                <p class="text-danger fs-5">{{ $voucher->commission_rate }}%</p>
                            </div>
                        </div>

                        @if ($voucher->sent_at)
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Sent Date:</strong>
                                    <p>{{ $voucher->sent_at->format('d M Y, h:i A') }}</p>
                                </div>
                                @if ($voucher->sent_by_user_id && $voucher->sentBy)
                                    <div class="col-md-6">
                                        <strong>Sent By:</strong>
                                        <p>{{ $voucher->sentBy->name }}</p>
                                    </div>
                                @endif
                            </div>
                        @endif

                        @if ($voucher->acknowledged_at)
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <div class="alert alert-success">
                                        <i class="fas fa-check-circle me-2"></i>
                                        <strong>Acknowledged on
                                            {{ $voucher->acknowledged_at->format('d M Y, h:i A') }}</strong>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Order Information -->
                @if ($voucher->order)
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-box me-2"></i>Order Information
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Order Number:</strong>
                                    <p>{{ $voucher->order->order_number }}</p>
                                </div>
                                @if ($voucher->traderOrder)
                                    <div class="col-md-6">
                                        <strong>Supplier PO Number:</strong>
                                        <p>{{ $voucher->traderOrder->supplier_po_number }}</p>
                                    </div>
                                @endif
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Order Date:</strong>
                                    <p>{{ $voucher->order->created_at->format('d M Y') }}</p>
                                </div>
                                <div class="col-md-6">
                                    <strong>Order Status:</strong>
                                    <p>
                                        <span class="badge bg-info">{{ ucfirst($voucher->order->status) }}</span>
                                    </p>
                                </div>
                            </div>

                            @if ($voucher->order->buyer)
                                <div class="row">
                                    <div class="col-md-12">
                                        <strong>Buyer:</strong>
                                        <p>{{ $voucher->order->buyer->name ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Order Items -->
                @if ($voucher->order && $voucher->order->orderItems->count() > 0)
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-list me-2"></i>Order Items
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Product</th>
                                            <th class="text-end">Quantity</th>
                                            <th class="text-end">Unit Price</th>
                                            <th class="text-end">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($voucher->order->orderItems as $item)
                                            <tr>
                                                <td>
                                                    <strong>{{ $item->product_name }}</strong>
                                                    @if ($item->inventory)
                                                        <br><small class="text-muted">{{ $item->inventory->vehicle_type }}
                                                            - {{ $item->inventory->uom }}</small>
                                                    @endif
                                                </td>
                                                <td class="text-end">{{ $item->quantity }}</td>
                                                <td class="text-end">₹{{ number_format($item->unit_price, 2) }}</td>
                                                <td class="text-end">₹{{ number_format($item->total_price, 2) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Commission Breakdown -->
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-calculator me-2"></i>Commission Breakdown
                        </h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Order Subtotal:</strong></td>
                                <td class="text-end">₹{{ number_format($voucher->order_subtotal, 2) }}</td>
                            </tr>
                            <tr>
                                <td><strong>Commission Rate:</strong></td>
                                <td class="text-end text-danger">{{ $voucher->commission_rate }}%</td>
                            </tr>
                            <tr class="border-top">
                                <td><strong>Commission Amount:</strong></td>
                                <td class="text-end text-primary">
                                    <strong>₹{{ number_format($voucher->commission_amount, 2) }}</strong>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>GST (18%):</strong></td>
                                <td class="text-end">₹{{ number_format($voucher->gst_on_commission, 2) }}</td>
                            </tr>
                            <tr class="border-top">
                                <td><strong class="text-success fs-5">Total Commission:</strong></td>
                                <td class="text-end">
                                    <strong
                                        class="text-success fs-5">₹{{ number_format($voucher->total_commission, 2) }}</strong>
                                </td>
                            </tr>
                        </table>

                        @if ($voucher->status === 'sent')
                            <div class="mt-4">
                                <form action="{{ route('trader.commissions.acknowledge', $voucher->id) }}" method="POST"
                                    onsubmit="return confirm('Acknowledge receipt of this commission voucher?')">
                                    @csrf
                                    <button type="submit" class="btn btn-warning w-100">
                                        <i class="fas fa-check-circle me-1"></i>Acknowledge Receipt
                                    </button>
                                </form>
                                <small class="text-muted mt-2 d-block">
                                    Acknowledge that you have received and reviewed this voucher.
                                </small>
                            </div>
                        @endif

                        @if ($voucher->status === 'acknowledged')
                            <div class="alert alert-success mt-3">
                                <i class="fas fa-check-circle me-2"></i>
                                <strong>Acknowledged</strong>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Admin Information -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-user-shield me-2"></i>Admin Information
                        </h5>
                    </div>
                    <div class="card-body">
                        @if ($voucher->generated_by_user_id && $voucher->generatedBy)
                            <div class="mb-3">
                                <strong>Generated By:</strong>
                                <p>{{ $voucher->generatedBy->name }}</p>
                            </div>
                        @endif

                        @if ($voucher->sent_by_user_id && $voucher->sentBy)
                            <div class="mb-3">
                                <strong>Sent By:</strong>
                                <p>{{ $voucher->sentBy->name }}</p>
                            </div>
                        @endif

                        <div>
                            <strong>Created:</strong>
                            <p>{{ $voucher->created_at->format('d M Y, h:i A') }}</p>
                        </div>

                        @if ($voucher->updated_at != $voucher->created_at)
                            <div>
                                <strong>Last Updated:</strong>
                                <p>{{ $voucher->updated_at->format('d M Y, h:i A') }}</p>
                            </div>
                        @endif
                    </div>
                </div>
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
