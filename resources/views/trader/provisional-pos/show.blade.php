@extends('layouts.app')

@section('title', 'Provisional PO Details - ' . $provisionalPO->po_number . ' - FarmTradeX')

@section('content')
    <div class="container my-5">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-primary-custom"><i
                            class="bi bi-house-door me-1"></i>Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('trader.provisional-pos.index') }}"
                        class="text-primary-custom">Provisional POs</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $provisionalPO->po_number }}</li>
            </ol>
        </nav>

        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-start flex-wrap">
                    <div>
                        <h1 class="display-6 fw-bold text-primary-custom mb-2">
                            Provisional PO #{{ $provisionalPO->po_number }}
                        </h1>
                        <p class="text-muted mb-0">
                            Created on {{ $provisionalPO->po_date->format('d M, Y h:i A') }}
                        </p>
                    </div>
                    <div class="mt-3 mt-md-0">
                        <a href="{{ route('trader.provisional-pos.index') }}" class="btn btn-outline-primary-custom">
                            <i class="bi bi-arrow-left me-2"></i> Back to List
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Banner -->
        <div class="row mb-4">
            <div class="col-12">
                @if ($provisionalPO->isConverted())
                    {{-- Show success message when converted to order --}}
                    <div class="alert alert-success d-flex align-items-center" role="alert">
                        <i class="bi bi-check-circle-fill me-3 fs-4"></i>
                        <div>
                            <strong>Converted to Order</strong>
                            <p class="mb-0 small">
                                This provisional PO has been successfully converted to order
                                @if ($provisionalPO->order_id)
                                    <a href="{{ route('trader.orders.show', $provisionalPO->order_id) }}"
                                        class="alert-link fw-bold">
                                        {{ $provisionalPO->order->order_number }}
                                    </a>
                                @endif
                            </p>
                        </div>
                    </div>
                @elseif ($provisionalPO->isExpired())
                    <div class="alert alert-danger d-flex align-items-center" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-3 fs-4"></i>
                        <div>
                            <strong>Provisional PO Expired</strong>
                            <p class="mb-0 small">This provisional purchase order expired at
                                {{ $provisionalPO->expires_at->format('h:i A') }} on
                                {{ $provisionalPO->expires_at->format('d M, Y') }}
                            </p>
                        </div>
                    </div>
                @elseif($provisionalPO->isCancelled())
                    <div class="alert alert-warning d-flex align-items-center" role="alert">
                        <i class="bi bi-x-circle-fill me-3 fs-4"></i>
                        <div>
                            <strong>Provisional PO Cancelled</strong>
                            <p class="mb-0 small">This provisional purchase order was cancelled</p>
                        </div>
                    </div>
                @else
                    {{-- Show payment pending only for active POs --}}
                    <div class="alert alert-warning d-flex align-items-center" role="alert">
                        <i class="bi bi-clock-history me-3 fs-4"></i>
                        <div>
                            <strong>Payment Pending</strong>
                            <p class="mb-0 small">
                                This provisional PO will expire at
                                <strong>{{ $provisionalPO->expires_at->format('h:i A') }}</strong> today.
                                Please complete payment to confirm your order.
                            </p>
                        </div>
                        @if (!$provisionalPO->isExpired())
                            <a href="{{ route('checkout.provisional-po', $provisionalPO->id) }}"
                                class="btn btn-success btn-sm ms-auto">
                                Complete Payment
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- PO Information -->
                <div class="card hover-shadow transition-all border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0 py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 text-primary-custom">
                                <i class="bi bi-info-circle me-2"></i> PO Information
                            </h5>
                            <span
                                class="badge bg-{{ $provisionalPO->status === 1 ? 'warning' : ($provisionalPO->status === 2 ? 'success' : 'secondary') }} fs-6">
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
                                <p class="fw-bold mb-0">{{ $provisionalPO->po_date->format('d M, Y h:i A') }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <p class="text-muted mb-1">Expires At</p>
                                <p class="fw-bold mb-0 {{ $provisionalPO->isExpired() ? 'text-danger' : '' }}">
                                    {{ $provisionalPO->expires_at->format('d M, Y h:i A') }}
                                    @if ($provisionalPO->isExpired())
                                        <span class="badge bg-danger ms-2">Expired</span>
                                    @endif
                                </p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <p class="text-muted mb-1">Total Amount</p>
                                <p class="fw-bold text-primary-custom mb-0 fs-5">
                                    ₹{{ number_format($provisionalPO->total_amount, 2) }}</p>
                            </div>
                            @if ($provisionalPO->order_id)
                                <div class="col-md-12">
                                    <p class="text-muted mb-1">Converted to Order</p>
                                    <a href="{{ route('trader.orders.show', $provisionalPO->order_id) }}"
                                        class="fw-bold text-primary-custom">
                                        {{ $provisionalPO->order->order_number }}
                                    </a>
                                </div>
                            @endif
                        </div>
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
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 60px;"></th>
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
                                                    @if ($item->product_image)
                                                        <img src="{{ asset('storage/' . $item->product_image) }}"
                                                            alt="{{ $item->product_name }}" class="rounded"
                                                            style="width: 50px; height: 50px; object-fit: cover;">
                                                    @else
                                                        <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                                            style="width: 50px; height: 50px;">
                                                            <i class="bi bi-box text-muted"></i>
                                                        </div>
                                                    @endif
                                                </td>
                                                <td>
                                                    <strong class="d-block">{{ $item->product_name }}</strong>
                                                    <small class="text-muted">{{ $item->product_code }}</small>
                                                </td>
                                                <td>
                                                    <span class="badge bg-info">{{ $item->inventory_display_name }}</span>
                                                </td>
                                                <td class="text-center"><strong>{{ $item->quantity }}</strong></td>
                                                <td class="text-end">₹{{ number_format($item->unit_price, 2) }}</td>
                                                <td class="text-end">₹{{ number_format($item->tax_amount, 2) }}</td>
                                                <td class="text-end"><strong>₹{{ number_format($item->total, 2) }}</strong>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot class="table-light">
                                        <tr>
                                            <td colspan="6" class="text-end"><strong>Subtotal:</strong></td>
                                            <td class="text-end">
                                                <strong>₹{{ number_format($traderData['subtotal'], 2) }}</strong>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="6" class="text-end"><strong>Tax:</strong></td>
                                            <td class="text-end">
                                                <strong>₹{{ number_format($traderData['tax'], 2) }}</strong>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="6" class="text-end"><strong>Total:</strong></td>
                                            <td class="text-end"><strong
                                                    class="text-primary-custom fs-5">₹{{ number_format($traderData['total'], 2) }}</strong>
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                @endforeach

                <!-- Addresses -->
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card hover-shadow transition-all border-0 shadow-sm h-100">
                            <div class="card-header bg-white border-0 py-3">
                                <h5 class="mb-0 text-primary-custom">
                                    <i class="bi bi-geo-alt me-2"></i> Shipping Address
                                </h5>
                            </div>
                            <div class="card-body">
                                @php
                                    $shippingAddress = is_string($provisionalPO->shipping_address)
                                        ? json_decode($provisionalPO->shipping_address, true)
                                        : $provisionalPO->shipping_address;
                                @endphp
                                <address class="mb-0">
                                    <strong class="d-block mb-2">{{ $shippingAddress['building'] ?? '' }}</strong>
                                    {{ $shippingAddress['street'] ?? '' }}<br>
                                    @if (!empty($shippingAddress['address_line1']))
                                        {{ $shippingAddress['address_line1'] }}<br>
                                    @endif
                                    @if (!empty($shippingAddress['address_line2']))
                                        {{ $shippingAddress['address_line2'] }}<br>
                                    @endif
                                    @if (!empty($shippingAddress['landmark']))
                                        <em class="text-muted">Landmark: {{ $shippingAddress['landmark'] }}</em><br>
                                    @endif
                                    {{ $shippingAddress['city'] ?? '' }}, {{ $shippingAddress['state'] ?? '' }}
                                    {{ $shippingAddress['zip_code'] ?? '' }}<br>
                                    <strong>{{ $shippingAddress['country'] ?? '' }}</strong>
                                </address>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="card hover-shadow transition-all border-0 shadow-sm h-100">
                            <div class="card-header bg-white border-0 py-3">
                                <h5 class="mb-0 text-primary-custom">
                                    <i class="bi bi-receipt me-2"></i> Billing Address
                                </h5>
                            </div>
                            <div class="card-body">
                                @php
                                    $billingAddress = is_string($provisionalPO->billing_address)
                                        ? json_decode($provisionalPO->billing_address, true)
                                        : $provisionalPO->billing_address;
                                @endphp
                                <address class="mb-0">
                                    <strong class="d-block mb-2">{{ $billingAddress['building'] ?? '' }}</strong>
                                    {{ $billingAddress['street'] ?? '' }}<br>
                                    @if (!empty($billingAddress['address_line1']))
                                        {{ $billingAddress['address_line1'] }}<br>
                                    @endif
                                    @if (!empty($billingAddress['address_line2']))
                                        {{ $billingAddress['address_line2'] }}<br>
                                    @endif
                                    @if (!empty($billingAddress['landmark']))
                                        <em class="text-muted">Landmark: {{ $billingAddress['landmark'] }}</em><br>
                                    @endif
                                    {{ $billingAddress['city'] ?? '' }}, {{ $billingAddress['state'] ?? '' }}
                                    {{ $billingAddress['zip_code'] ?? '' }}<br>
                                    <strong>{{ $billingAddress['country'] ?? '' }}</strong>
                                </address>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Summary Card -->
                <div class="card hover-shadow transition-all border-0 shadow-sm mb-4 sticky-top" style="top: 20px;">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="mb-0 text-primary-custom">
                            <i class="bi bi-calculator me-2"></i> PO Summary
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <strong>₹{{ number_format($provisionalPO->subtotal, 2) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Tax:</span>
                            <strong>₹{{ number_format($provisionalPO->tax_amount, 2) }}</strong>
                        </div>
                        @if ($provisionalPO->discount_amount > 0)
                            <div class="d-flex justify-content-between mb-2 text-success">
                                <span>Discount:</span>
                                <strong>-₹{{ number_format($provisionalPO->discount_amount, 2) }}</strong>
                            </div>
                        @endif
                        @if ($provisionalPO->shipping_amount > 0)
                            <div class="d-flex justify-content-between mb-2">
                                <span>Shipping:</span>
                                <strong>₹{{ number_format($provisionalPO->shipping_amount, 2) }}</strong>
                            </div>
                        @endif

                        <hr>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="mb-0">Total Amount:</h5>
                            <h4 class="mb-0 text-primary-custom fw-bold">
                                ₹{{ number_format($provisionalPO->total_amount, 2) }}</h4>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-grid gap-2">
                            @if ($provisionalPO->pdf_path)
                                <a href="{{ route('checkout.provisional-po.view-pdf', $provisionalPO->id) }}"
                                    class="btn btn-primary-custom" target="_blank">
                                    <i class="bi bi-eye me-2"></i> View PDF
                                </a>
                                <a href="{{ route('checkout.provisional-po.download', $provisionalPO->id) }}"
                                    class="btn btn-outline-primary-custom">
                                    <i class="bi bi-download me-2"></i> Download PDF
                                </a>
                            @endif

                            @if ($provisionalPO->isPending() && !$provisionalPO->isExpired())
                                <a href="{{ route('checkout.provisional-po', $provisionalPO->id) }}"
                                    class="btn btn-success">
                                    <i class="bi bi-credit-card me-2"></i> Complete Payment
                                </a>
                            @endif

                            @if ($provisionalPO->isApprovedAwaitingPayment())
                                <a href="{{ route('checkout.provisional-po.payment-request', $provisionalPO->id) }}"
                                    class="btn btn-success">
                                    <i class="bi bi-credit-card me-2"></i> Complete Payment
                                </a>
                            @endif

                            @if ($provisionalPO->order_id)
                                <a href="{{ route('trader.orders.show', $provisionalPO->order_id) }}"
                                    class="btn btn-success">
                                    <i class="bi bi-box-seam me-2"></i> View Order
                                </a>
                            @endif

                            @if ($provisionalPO->isPending() && !$provisionalPO->order_id)
                                <button type="button" class="btn btn-outline-danger" id="cancelPOBtn">
                                    <i class="bi bi-x-circle me-2"></i> Cancel PO
                                </button>
                            @endif

                            <button class="btn btn-outline-primary-custom" onclick="window.print()">
                                <i class="bi bi-printer me-2"></i> Print
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Validity Info -->
                @if ($provisionalPO->isPending() && !$provisionalPO->isExpired())
                    <div class="card border-0 bg-warning bg-opacity-10 mb-4">
                        <div class="card-body">
                            <h6 class="mb-3">
                                <i class="bi bi-clock-history text-warning me-2"></i>
                                <span class="text-warning">Validity</span>
                            </h6>
                            <p class="small mb-2">
                                This provisional PO is valid until:
                            </p>
                            <p class="fw-bold mb-0">
                                {{ $provisionalPO->expires_at->format('h:i A, d M Y') }}
                            </p>
                        </div>
                    </div>
                @endif

                <!-- Support Card -->
                <div class="card border-0 bg-light">
                    <div class="card-body">
                        <h6 class="mb-3"><i class="bi bi-headset text-primary-custom me-2"></i> Need Help?</h6>
                        <p class="small text-muted mb-3">
                            Have questions about this provisional PO? Contact our support team.
                        </p>
                        <a href="#" class="btn btn-sm btn-outline-primary-custom w-100">
                            <i class="bi bi-chat-dots me-2"></i> Contact Support
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
        <style>
            .hover-shadow:hover {
                box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
            }

            .transition-all {
                transition: all 0.3s ease;
            }

            @media print {
                /* Hide non-essential elements */
                .btn,
                .sticky-top,
                nav,
                .alert,
                .breadcrumb {
                    display: none !important;
                }

                /* Reset page margins */
                @page {
                    size: A4;
                    margin: 10mm;
                }

                body {
                    margin: 0;
                    padding: 0;
                }

                .container {
                    max-width: 100% !important;
                    padding: 0 !important;
                    margin: 0 !important;
                }

                /* Card styling for print */
                .card {
                    border: 1px solid #ddd !important;
                    box-shadow: none !important;
                    page-break-inside: avoid;
                    margin-bottom: 10px !important;
                }

                .card-header {
                    background-color: #f8f9fa !important;
                    border-bottom: 1px solid #ddd !important;
                    padding: 8px 12px !important;
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }

                .card-body {
                    padding: 10px !important;
                }

                /* Hide sidebar */
                .col-lg-4 {
                    display: none !important;
                }

                .col-lg-8 {
                    width: 100% !important;
                    max-width: 100% !important;
                    flex: 0 0 100% !important;
                }

                /* Table optimization for print */
                .table-responsive {
                    overflow: visible !important;
                }

                table {
                    width: 100% !important;
                    font-size: 10px !important;
                    page-break-inside: auto;
                }

                table thead {
                    display: table-header-group;
                }

                table tbody {
                    display: table-row-group;
                }

                table tr {
                    page-break-inside: avoid;
                    page-break-after: auto;
                }

                table th,
                table td {
                    padding: 4px 6px !important;
                    font-size: 10px !important;
                    white-space: nowrap;
                }

                /* Hide product images in print to save space */
                table td:first-child {
                    display: none !important;
                }

                table th:first-child {
                    display: none !important;
                }

                /* Adjust column widths for better fit */
                table th:nth-child(2),
                table td:nth-child(2) {
                    width: 30% !important;
                    white-space: normal !important;
                    word-wrap: break-word;
                }

                table th:nth-child(3),
                table td:nth-child(3) {
                    width: 20% !important;
                    font-size: 9px !important;
                }

                table th:nth-child(4),
                table td:nth-child(4) {
                    width: 8% !important;
                    text-align: center !important;
                }

                table th:nth-child(5),
                table td:nth-child(5),
                table th:nth-child(6),
                table td:nth-child(6),
                table th:nth-child(7),
                table td:nth-child(7) {
                    width: 14% !important;
                    text-align: right !important;
                }

                /* Make badges smaller */
                .badge {
                    font-size: 8px !important;
                    padding: 2px 4px !important;
                }

                /* Optimize footer totals */
                tfoot td {
                    font-size: 10px !important;
                    padding: 4px 6px !important;
                }

                tfoot strong {
                    font-weight: 600 !important;
                }

                /* Address cards side by side */
                .row {
                    display: flex !important;
                    flex-wrap: wrap !important;
                }

                .col-md-6 {
                    width: 48% !important;
                    float: left !important;
                    margin-right: 2% !important;
                }

                .col-md-6:last-child {
                    margin-right: 0 !important;
                }

                /* Smaller fonts for addresses */
                address {
                    font-size: 10px !important;
                    line-height: 1.4 !important;
                }

                /* Page header */
                .display-6 {
                    font-size: 18px !important;
                    margin-bottom: 5px !important;
                }

                h5 {
                    font-size: 12px !important;
                    margin-bottom: 5px !important;
                }

                /* Remove extra spacing */
                .mb-4,
                .my-5 {
                    margin-bottom: 10px !important;
                }

                .mb-3 {
                    margin-bottom: 8px !important;
                }

                /* Ensure colors print */
                .text-primary-custom,
                .text-success,
                .text-danger {
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }

                /* Small text adjustments */
                small,
                .small {
                    font-size: 9px !important;
                }

                /* Remove hover effects */
                .hover-shadow {
                    box-shadow: none !important;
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
                    html: `Are you sure you want to cancel <strong>{{ $provisionalPO->po_number }}</strong>?<br><br>This action cannot be undone.`,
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
                        // Show loading
                        Swal.fire({
                            title: 'Cancelling PO...',
                            text: 'Please wait',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            showConfirmButton: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });

                        // Make AJAX request
                        fetch('{{ route('checkout.provisional-po.cancel', $provisionalPO->id) }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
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
                                        title: 'PO Cancelled',
                                        text: data.message,
                                        confirmButtonColor: 'var(--primary-color, #28a745)'
                                    }).then(() => {
                                        // Reload page to show updated status
                                        window.location.reload();
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: data.message || 'Failed to cancel PO',
                                        confirmButtonColor: 'var(--primary-color, #28a745)'
                                    });
                                }
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'An error occurred while cancelling the PO. Please try again.',
                                    confirmButtonColor: 'var(--primary-color, #28a745)'
                                });
                            });
                    }
                });
            });
        </script>
    @endpush
@endsection
