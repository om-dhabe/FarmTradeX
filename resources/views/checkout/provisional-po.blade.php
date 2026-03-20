@extends('layouts.app')

@section('title', 'Provisional Purchase Order - FarmTradeX')

@section('content')
    <div class="container my-5">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-primary-custom"><i
                            class="bi bi-house-door me-1"></i>Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('cart.index') }}" class="text-primary-custom">Preference List</a></li>
                <li class="breadcrumb-item active" aria-current="page">Provisional PO</li>
            </ol>
        </nav>

        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="display-5 fw-bold text-primary-custom mb-2">
                    <i class="bi bi-file-earmark-text me-2"></i> Provisional Purchase Order
                </h1>
                <p class="text-muted">PO Number: <strong>{{ $provisionalPO->po_number }}</strong></p>
            </div>
        </div>

        <!-- Checkout Steps Progress -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="checkout-steps">
                    <div class="step completed">
                        <div class="step-number"><i class="bi bi-check"></i></div>
                        <div class="step-label">Address</div>
                    </div>
                    <div class="step-line completed"></div>
                    <div class="step completed">
                        <div class="step-number"><i class="bi bi-check"></i></div>
                        <div class="step-label">Review</div>
                    </div>
                    <div class="step-line completed"></div>
                    <div class="step active">
                        <div class="step-number">3</div>
                        <div class="step-label">Provisional PO</div>
                    </div>
                    <div class="step-line"></div>
                    <div class="step">
                        <div class="step-number">4</div>
                        <div class="step-label">Confirmation</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Alerts -->
        @if ($provisionalPO->isExpired())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <strong>Expired!</strong> This provisional purchase order has expired. Please create a new order.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @elseif($provisionalPO->isCancelled())
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="bi bi-x-circle-fill me-2"></i>
                <strong>Cancelled!</strong> This provisional purchase order has been cancelled.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @elseif($provisionalPO->isPending())
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="bi bi-clock-fill me-2"></i>
                <strong>Action Required!</strong> This provisional PO will expire at
                <strong>{{ $provisionalPO->expires_at->format('h:i A') }}</strong> today.
                Please complete your payment to confirm the order.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            <!-- PO Details Column -->
            <div class="col-lg-8">
                <!-- PO Information Card -->
                <div class="card hover-shadow transition-all border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0 py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 text-primary-custom">
                                <i class="bi bi-info-circle me-2"></i> PO Information
                            </h5>
                            <span
                                class="badge bg-{{ $provisionalPO->status === 1 ? 'warning' : ($provisionalPO->status === 2 ? 'success' : 'secondary') }}">
                                {{ $provisionalPO->status_label }}
                            </span>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <p class="text-muted mb-1">PO Number</p>
                                <p class="fw-bold mb-0">{{ $provisionalPO->po_number }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <p class="text-muted mb-1">PO Date</p>
                                <p class="fw-bold mb-0">{{ $provisionalPO->po_date->format('d M, Y') }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <p class="text-muted mb-1">Expires At</p>
                                <p class="fw-bold mb-0">{{ $provisionalPO->expires_at->format('d M, Y h:i A') }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <p class="text-muted mb-1">Total Amount</p>
                                <p class="fw-bold text-primary-custom mb-0 fs-5">
                                    ₹{{ number_format($provisionalPO->total_amount, 2) }}</p>
                            </div>
                        </div>

                        @if ($provisionalPO->pdf_path)
                            <hr>
                            <div class="d-flex gap-2">
                                <a href="{{ route('checkout.provisional-po.view-pdf', $provisionalPO->id) }}"
                                    class="btn btn-outline-primary-custom" target="_blank">
                                    <i class="bi bi-eye me-2"></i> View PDF
                                </a>
                                <a href="{{ route('checkout.provisional-po.download', $provisionalPO->id) }}"
                                    class="btn btn-outline-primary-custom">
                                    <i class="bi bi-download me-2"></i> Download PDF
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Items by Trader -->
                @foreach ($itemsByTrader as $traderId => $traderData)
                    <div class="card hover-shadow transition-all border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-0 py-3">
                            <h5 class="mb-0 text-primary-custom">
                                <i class="bi bi-shop me-2"></i> Supplier:
                                Verified Seller
                            </h5>
                            <small class="text-muted">{{ $traderData['items']->count() }} item(s)</small>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Product</th>
                                            <th>Inventory</th>
                                            <th class="text-center">Qty</th>
                                            <th class="text-end">Unit Price</th>
                                            <th class="text-end">Tax</th>
                                            <th class="text-end">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($traderData['items'] as $item)
                                            <tr>
                                                <td>
                                                    <strong>{{ $item->product_name }}</strong><br>
                                                    <small class="text-muted">{{ $item->product_code }}</small>
                                                </td>
                                                <td>
                                                    <span class="badge bg-info">{{ $item->inventory_display_name }}</span>
                                                </td>
                                                <td class="text-center">{{ $item->quantity }}</td>
                                                <td class="text-end">₹{{ number_format($item->unit_price, 2) }}</td>
                                                <td class="text-end">₹{{ number_format($item->tax_amount, 2) }}</td>
                                                <td class="text-end">
                                                    <strong>₹{{ number_format($item->total, 2) }}</strong>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot class="table-light">
                                        <tr>
                                            <td colspan="5" class="text-end"><strong>Subtotal:</strong></td>
                                            <td class="text-end">
                                                <strong>₹{{ number_format($traderData['subtotal'], 2) }}</strong>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="5" class="text-end"><strong>Tax:</strong></td>
                                            <td class="text-end">
                                                <strong>₹{{ number_format($traderData['tax'], 2) }}</strong>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="5" class="text-end"><strong>Total:</strong></td>
                                            <td class="text-end"><strong
                                                    class="text-primary-custom">₹{{ number_format($traderData['total'], 2) }}</strong>
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Payment Options Column -->
            <div class="col-lg-4">
                <div class="card hover-shadow transition-all border-0 shadow-sm mb-4 sticky-top" style="top: 20px;">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="mb-0 text-primary-custom">
                            <i class="bi bi-info-circle me-2"></i> Status & Next Steps
                        </h5>
                    </div>
                    <div class="card-body">
                        @if ($provisionalPO->isPendingApproval())
                            <!-- PO Pending Admin Approval -->
                            <div class="text-center mb-4">
                                <i class="bi bi-clock-history text-warning" style="font-size: 3rem;"></i>
                                <h6 class="mt-3 text-warning">Waiting for Admin Approval</h6>
                                <p class="text-muted small">
                                    Your provisional purchase order has been submitted and is currently under review by our
                                    admin team.
                                    You will be notified once it's approved.
                                </p>
                            </div>

                            <div class="alert alert-info">
                                <i class="bi bi-info-circle me-2"></i>
                                <strong>What happens next?</strong><br>
                                1. Admin reviews your PO<br>
                                2. If approved, you'll be notified to submit payment proof<br>
                                3. Admin verifies payment<br>
                                4. Order is confirmed and processed
                            </div>
                        @elseif($provisionalPO->isApprovedAwaitingPayment())
                            <!-- PO Approved - Submit Payment Proof -->
                            <div class="text-center mb-4">
                                <i class="bi bi-check-circle text-success" style="font-size: 3rem;"></i>
                                <h6 class="mt-3 text-success">PO Approved!</h6>
                                <p class="text-muted small">
                                    Your PO has been approved. Please submit your payment proof to complete the order.
                                </p>
                            </div>

                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="mb-0">Amount to Pay:</h6>
                                    <h5 class="mb-0 text-primary-custom fw-bold">
                                        ₹{{ number_format($provisionalPO->total_amount, 2) }}</h5>
                                </div>
                            </div>

                            <a href="{{ route('checkout.provisional-po.payment-request', $provisionalPO->id) }}"
                                class="btn btn-primary-custom w-100 btn-lg mb-2">
                                <i class="bi bi-upload me-2"></i> Submit Payment Proof
                            </a>

                            <div class="alert alert-info small">
                                <i class="bi bi-info-circle me-1"></i>
                                Upload your payment receipt or transaction proof. Admin will verify and confirm your order.
                            </div>
                        @elseif($provisionalPO->isPaymentSubmitted())
                            <!-- Payment Proof Submitted - Waiting Verification -->
                            <div class="text-center mb-4">
                                <i class="bi bi-hourglass-split text-primary" style="font-size: 3rem;"></i>
                                <h6 class="mt-3 text-primary">Payment Proof Submitted</h6>
                                <p class="text-muted small">
                                    Your payment proof has been submitted and is being verified by our admin team.
                                </p>
                            </div>

                            <div class="alert alert-info">
                                <i class="bi bi-info-circle me-2"></i>
                                <strong>Verification in Progress</strong><br>
                                Our team is reviewing your payment proof. You'll receive a confirmation once verified.
                            </div>
                        @elseif($provisionalPO->isPaymentVerified())
                            <!-- Payment Verified - Order Being Created -->
                            <div class="text-center mb-4">
                                <i class="bi bi-check-circle-fill text-success" style="font-size: 3rem;"></i>
                                <h6 class="mt-3 text-success">Payment Verified!</h6>
                                <p class="text-muted small">
                                    Your payment has been verified. Your order is being processed.
                                </p>
                            </div>

                            <div class="alert alert-success">
                                <i class="bi bi-check-circle me-2"></i>
                                <strong>Order Confirmed!</strong><br>
                                Your order has been confirmed and will be processed shortly.
                            </div>
                        @elseif($provisionalPO->isConverted())
                            <!-- Converted to Order -->
                            <div class="text-center mb-4">
                                <i class="bi bi-bag-check text-success" style="font-size: 3rem;"></i>
                                <h6 class="mt-3 text-success">Order Created!</h6>
                                <p class="text-muted small">
                                    Your provisional PO has been converted to a confirmed order.
                                </p>
                            </div>

                            <a href="{{ route('trader.orders.show', $provisionalPO->order_id) }}"
                                class="btn btn-success w-100 btn-lg mb-2">
                                <i class="bi bi-eye me-2"></i> View Order
                            </a>
                        @elseif($provisionalPO->isRejected())
                            <!-- PO Rejected -->
                            <div class="text-center mb-4">
                                <i class="bi bi-x-circle text-danger" style="font-size: 3rem;"></i>
                                <h6 class="mt-3 text-danger">PO Rejected</h6>
                                <p class="text-muted small">
                                    Your provisional purchase order was not approved.
                                </p>
                            </div>

                            <div class="alert alert-danger">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                <strong>Rejection Reason:</strong><br>
                                {{ $provisionalPO->admin_rejection_reason ?? 'No reason provided.' }}
                            </div>

                            <a href="{{ route('cart.index') }}" class="btn btn-primary-custom w-100 mt-3">
                                <i class="bi bi-list-check me-2"></i> Create New Order
                            </a>
                        @elseif($provisionalPO->isCancelled())
                            <!-- PO Cancelled -->
                            <div class="text-center mb-4">
                                <i class="bi bi-x-circle text-secondary" style="font-size: 3rem;"></i>
                                <h6 class="mt-3 text-secondary">PO Cancelled</h6>
                                <p class="text-muted small">
                                    This provisional purchase order has been cancelled.
                                </p>
                            </div>

                            <a href="{{ route('cart.index') }}" class="btn btn-primary-custom w-100 mt-3">
                                <i class="bi bi-list-check me-2"></i> Create New Order
                            </a>
                        @elseif($provisionalPO->isExpired())
                            <!-- PO Expired -->
                            <div class="text-center mb-4">
                                <i class="bi bi-clock text-danger" style="font-size: 3rem;"></i>
                                <h6 class="mt-3 text-danger">PO Expired</h6>
                                <p class="text-muted small">
                                    This provisional purchase order has expired.
                                </p>
                            </div>

                            <a href="{{ route('cart.index') }}" class="btn btn-primary-custom w-100 mt-3">
                                <i class="bi bi-list-check me-2"></i> Create New Order
                            </a>
                        @else
                            <!-- Unknown Status -->
                            <div class="alert alert-warning mb-0">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                Unknown PO status. Please contact support.
                            </div>
                        @endif

                        <!-- Cancel PO Button (only for pending/approved/payment-submitted/verified POs - basically anytime before conversion) -->
                        @if (!$provisionalPO->isConverted() && !$provisionalPO->isRejected() && !$provisionalPO->isCancelled() && !$provisionalPO->isExpired())
                            <hr>
                            <button type="button" class="btn btn-outline-danger w-100" id="cancelPOBtn">
                                <i class="bi bi-x-circle me-2"></i> Cancel PO
                            </button>
                        @endif
                    </div>
                </div>

                <!-- Security Info -->
                <div class="card border-0 bg-light">
                    <div class="card-body">
                        <h6 class="mb-3"><i class="bi bi-shield-check text-success me-2"></i> Secure Payment</h6>
                        <ul class="list-unstyled small mb-0">
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i> SSL Encrypted</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i> Secure Checkout</li>
                            <li class="mb-0"><i class="bi bi-check-circle text-success me-2"></i> Money-back Guarantee
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
        <style>
            .checkout-steps {
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 20px 0;
            }

            .step {
                display: flex;
                flex-direction: column;
                align-items: center;
                position: relative;
            }

            .step-number {
                width: 45px;
                height: 45px;
                border-radius: 50%;
                background-color: #e9ecef;
                color: #6c757d;
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: bold;
                font-size: 1.1rem;
                margin-bottom: 8px;
                transition: all 0.3s ease;
            }

            .step.completed .step-number {
                background-color: var(--primary-color, #28a745);
                color: white;
            }

            .step.active .step-number {
                background-color: var(--primary-color, #28a745);
                color: white;
                box-shadow: 0 0 0 4px rgba(40, 167, 69, 0.2);
            }

            .step-label {
                font-size: 0.85rem;
                color: #6c757d;
                font-weight: 500;
            }

            .step.completed .step-label,
            .step.active .step-label {
                color: var(--primary-color, #28a745);
                font-weight: 600;
            }

            .step-line {
                width: 80px;
                height: 2px;
                background-color: #e9ecef;
                margin: 0 10px;
                align-self: flex-start;
                margin-top: 22px;
            }

            .step-line.completed {
                background-color: var(--primary-color, #28a745);
            }

            @media (max-width: 768px) {
                .checkout-steps {
                    overflow-x: auto;
                    justify-content: flex-start;
                }

                .step-line {
                    width: 40px;
                }

                .step-number {
                    width: 35px;
                    height: 35px;
                    font-size: 0.9rem;
                }

                .step-label {
                    font-size: 0.75rem;
                }
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            // Handle PO cancellation
            document.getElementById('cancelPOBtn')?.addEventListener('click', function() {
                Swal.fire({
                    title: 'Cancel Provisional PO?',
                    text: 'Are you sure you want to cancel this provisional purchase order?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, cancel it',
                    cancelButtonText: 'No, keep it',
                    input: 'textarea',
                    inputPlaceholder: 'Please provide a reason for cancellation (optional)',
                    inputAttributes: {
                        'aria-label': 'Cancellation reason'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Make AJAX request to cancel
                        fetch('{{ route('checkout.provisional-po.cancel', $provisionalPO->id) }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({
                                    reason: result.value || null
                                })
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Cancelled',
                                        text: data.message,
                                        confirmButtonColor: 'var(--primary-color, #28a745)'
                                    }).then(() => {
                                        window.location.href = '{{ route('cart.index') }}';
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: data.message,
                                        confirmButtonColor: 'var(--primary-color, #28a745)'
                                    });
                                }
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Failed to cancel PO. Please try again.',
                                    confirmButtonColor: 'var(--primary-color, #28a745)'
                                });
                            });
                    }
                });
            });
        </script>
    @endpush
@endsection
