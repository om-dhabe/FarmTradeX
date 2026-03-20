@extends('layouts.app')

@section('title', 'Review Order - FarmTradeX')

@section('content')
    <div class="container my-5">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-primary-custom"><i
                            class="bi bi-house-door me-1"></i>Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('cart.index') }}" class="text-primary-custom">Preference List</a></li>
                <li class="breadcrumb-item"><a href="{{ route('checkout.index') }}" class="text-primary-custom">Checkout</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Review Order</li>
            </ol>
        </nav>

        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="display-5 fw-bold text-primary-custom mb-2">
                    <i class="bi bi-clipboard-check me-2"></i> Review Your Order
                </h1>
                <p class="text-muted">Please review your order details before proceeding to payment</p>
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
                    <div class="step active">
                        <div class="step-number">2</div>
                        <div class="step-label">Review</div>
                    </div>
                    <div class="step-line"></div>
                    <div class="step">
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

        <div class="row">
            <!-- Order Details Column -->
            <div class="col-lg-8">
                @php
                    $billingAddress = session('checkout.billing_address', []);
                    $shippingAddress = session('checkout.shipping_address', []);
                @endphp

                <!-- Addresses Card -->
                <div class="card hover-shadow transition-all border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0 py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 text-primary-custom">
                                <i class="bi bi-geo-alt me-2"></i> Delivery Addresses
                            </h5>
                            <a href="{{ route('checkout.index') }}" class="btn btn-sm btn-outline-primary-custom">
                                <i class="bi bi-pencil me-1"></i> Edit
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Billing Address -->
                            <div class="col-md-6 mb-3 mb-md-0">
                                <h6 class="text-primary-custom mb-3"><i class="bi bi-receipt me-2"></i> Billing Address</h6>
                                @if (!empty($billingAddress['contact_name']) || !empty($billingAddress['phone']))
                                    <p class="mb-2">
                                        @if (!empty($billingAddress['contact_name']))
                                            <strong>{{ $billingAddress['contact_name'] }}</strong><br>
                                        @endif
                                        @if (!empty($billingAddress['phone']))
                                            <i class="bi bi-telephone me-1"></i> {{ $billingAddress['phone'] }}<br>
                                        @endif
                                    </p>
                                @endif
                                <address class="mb-0">
                                    @if (!empty($billingAddress['building']))
                                        <strong>{{ $billingAddress['building'] }}</strong><br>
                                    @endif
                                    @if (!empty($billingAddress['street']))
                                        {{ $billingAddress['street'] }}<br>
                                    @endif
                                    {{ $billingAddress['address_line_1'] ?? '' }}<br>
                                    @if (!empty($billingAddress['address_line_2']))
                                        {{ $billingAddress['address_line_2'] }}<br>
                                    @endif
                                    @if (!empty($billingAddress['landmark']))
                                        Near {{ $billingAddress['landmark'] }}<br>
                                    @endif
                                    {{ $billingAddress['city'] ?? '' }}, {{ $billingAddress['state'] ?? '' }}<br>
                                    {{ $billingAddress['country'] ?? '' }} - {{ $billingAddress['zip_code'] ?? '' }}
                                </address>
                            </div>

                            <!-- Shipping Address -->
                            <div class="col-md-6">
                                <h6 class="text-primary-custom mb-3"><i class="bi bi-truck me-2"></i> Shipping Address</h6>
                                @if (!empty($shippingAddress['contact_name']) || !empty($shippingAddress['phone']))
                                    <p class="mb-2">
                                        @if (!empty($shippingAddress['contact_name']))
                                            <strong>{{ $shippingAddress['contact_name'] }}</strong><br>
                                        @endif
                                        @if (!empty($shippingAddress['phone']))
                                            <i class="bi bi-telephone me-1"></i> {{ $shippingAddress['phone'] }}<br>
                                        @endif
                                    </p>
                                @endif
                                <address class="mb-0">
                                    @if (!empty($shippingAddress['building']))
                                        <strong>{{ $shippingAddress['building'] }}</strong><br>
                                    @endif
                                    @if (!empty($shippingAddress['street']))
                                        {{ $shippingAddress['street'] }}<br>
                                    @endif
                                    {{ $shippingAddress['address_line_1'] ?? '' }}<br>
                                    @if (!empty($shippingAddress['address_line_2']))
                                        {{ $shippingAddress['address_line_2'] }}<br>
                                    @endif
                                    @if (!empty($shippingAddress['landmark']))
                                        Near {{ $shippingAddress['landmark'] }}<br>
                                    @endif
                                    {{ $shippingAddress['city'] ?? '' }}, {{ $shippingAddress['state'] ?? '' }}<br>
                                    {{ $shippingAddress['country'] ?? '' }} - {{ $shippingAddress['zip_code'] ?? '' }}
                                </address>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Items by Trader -->
                @php
                    $itemsGrouped = $cart->items->groupBy('product.trader_id');
                @endphp

                @foreach ($itemsGrouped as $traderId => $items)
                    @php
                        $trader = $items->first()->product->trader ?? null;
                        $traderName = 'Verified Seller';
                        $traderSubtotal = $items->sum('subtotal');
                        $traderTax = $items->sum('tax_amount');
                        $traderTotal = $items->sum('total');
                    @endphp

                    <div class="card hover-shadow transition-all border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-0 py-3">
                            <h5 class="mb-0 text-primary-custom">
                                <i class="bi bi-shop me-2"></i> Supplier: {{ $traderName }}
                            </h5>
                            <small class="text-muted">{{ $items->count() }} item(s)</small>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Product</th>
                                            <th>Inventory</th>
                                            <th class="text-center">Quantity</th>
                                            <th class="text-end">Unit Price</th>
                                            <th class="text-end">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($items as $item)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        @if ($item->product && $item->product->featured_image)
                                                            <img src="{{ asset($item->product->featured_image) }}"
                                                                alt="{{ $item->product->product_name ?? 'Product' }}"
                                                                class="rounded me-2"
                                                                style="width: 50px; height: 50px; object-fit: cover;">
                                                        @endif
                                                        <div>
                                                            <strong>{{ $item->product->product_name ?? 'Unknown Product' }}</strong><br>
                                                            <small
                                                                class="text-muted">{{ $item->product->product_code ?? 'N/A' }}</small>
                                                            @if ($item->inventory && $item->inventory->packageType)
                                                                <br><small class="text-muted">
                                                                    <i class="bi bi-box-seam me-1"></i>{{ $item->inventory->packageType->package_type_name }}
                                                                </small>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span
                                                        class="badge bg-info">{{ $item->inventory_display_name ?? 'Unknown Inventory' }}</span>
                                                </td>
                                                <td class="text-center">
                                                    <strong>{{ $item->quantity }}</strong>
                                                </td>
                                                <td class="text-end">
                                                    ₹{{ number_format($item->price_at_addition, 2) }}
                                                </td>
                                                <td class="text-end">
                                                    <strong>₹{{ number_format($item->total, 2) }}</strong>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot class="table-light">
                                        <tr>
                                            <td colspan="4" class="text-end"><strong>Subtotal:</strong></td>
                                            <td class="text-end"><strong>₹{{ number_format($traderSubtotal, 2) }}</strong>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="4" class="text-end"><strong>Tax (GST):</strong></td>
                                            <td class="text-end"><strong>₹{{ number_format($traderTax, 2) }}</strong></td>
                                        </tr>
                                        <tr>
                                            <td colspan="4" class="text-end"><strong>Total:</strong></td>
                                            <td class="text-end"><strong
                                                    class="text-primary-custom">₹{{ number_format($traderTotal, 2) }}</strong>
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Order Summary Column -->
            <div class="col-lg-4">
                <div class="card hover-shadow transition-all border-0 shadow-sm mb-4 sticky-top" style="top: 20px;">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="mb-0 text-primary-custom">
                            <i class="bi bi-receipt me-2"></i> Order Total
                        </h5>
                    </div>
                    <div class="card-body">
                        @php
                            $totals = $cart->calculateTotals();
                            $detailedTotals = $cart->calculateDetailedTotals();
                            $hasRegular = $detailedTotals['regular']['total'] > 0;
                            $hasMandi = $detailedTotals['mandi']['total'] > 0;
                        @endphp

                        <!-- Price Breakdown -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Items:</span>
                                <span>{{ $cart->getTotalItemsCount() }}</span>
                            </div>
                            
                            @if($hasRegular && $hasMandi)
                                <!-- Both formats present -->
                                <div class="small mb-2">
                                    <div class="d-flex justify-content-between">
                                        <span class="text-primary">Regular Format:</span>
                                        <span class="fw-semibold">₹{{ number_format($detailedTotals['regular']['total'], 2) }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span class="text-success">Mandi Format:</span>
                                        <span class="fw-semibold">₹{{ number_format($detailedTotals['mandi']['total'], 2) }}</span>
                                    </div>
                                </div>
                                <hr class="my-2">
                            @endif
                            
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <span class="fw-semibold">₹{{ number_format($detailedTotals['grand_total']['subtotal'], 2) }}</span>
                            </div>
                            
                            @if($detailedTotals['grand_total']['additional_charges'] > 0)
                            <div class="d-flex justify-content-between mb-2">
                                <span>Additional Charges:</span>
                                <span class="fw-semibold">₹{{ number_format($detailedTotals['grand_total']['additional_charges'], 2) }}</span>
                            </div>
                            @endif
                            
                            @if($detailedTotals['grand_total']['discount'] > 0)
                            <div class="d-flex justify-content-between mb-2 text-success">
                                <span>Discount:</span>
                                <span class="fw-semibold">-₹{{ number_format($detailedTotals['grand_total']['discount'], 2) }}</span>
                            </div>
                            @endif
                            
                            <div class="d-flex justify-content-between mb-2">
                                <span>Tax (GST):</span>
                                <span class="fw-semibold">₹{{ number_format($detailedTotals['grand_total']['tax'], 2) }}</span>
                            </div>
                            
                            <div class="d-flex justify-content-between mb-2">
                                <span>Shipping:</span>
                                <span class="fw-semibold">To be calculated</span>
                            </div>
                        </div>

                        <hr>

                        <!-- Grand Total -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="mb-0">Grand Total:</h5>
                            <h4 class="mb-0 text-primary-custom fw-bold">₹{{ number_format($detailedTotals['grand_total']['total'], 2) }}</h4>
                        </div>

                        <!-- Create PO Button -->
                        <button type="button" class="btn btn-primary-custom w-100 btn-lg mb-2" id="createPOBtn">
                            <i class="bi bi-file-earmark-text me-2"></i> Create Provisional PO
                        </button>

                        <!-- Back Button -->
                        <a href="{{ route('checkout.index') }}" class="btn btn-outline-secondary w-100">
                            <i class="bi bi-arrow-left me-2"></i> Back to Addresses
                        </a>

                        <!-- Important Note -->
                        <div class="alert alert-info mt-3 small mb-0">
                            <i class="bi bi-info-circle me-1"></i>
                            A Provisional Purchase Order will be created. You'll have until end of day to complete the
                            payment.
                        </div>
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
            document.getElementById('createPOBtn').addEventListener('click', function() {
                const btn = this;
                const originalText = btn.innerHTML;

                // Disable button and show loading
                btn.disabled = true;
                btn.innerHTML =
                    '<span class="spinner-border spinner-border-sm me-2"></span> Creating Provisional PO...';

                // Make AJAX request with timeout
                const controller = new AbortController();
                const timeoutId = setTimeout(() => controller.abort(), 30000); // 30 second timeout

                fetch('{{ route('checkout.create-provisional-po') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        signal: controller.signal
                    })
                    .then(response => {
                        clearTimeout(timeoutId);
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            // Show success message
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: data.message,
                                confirmButtonColor: 'var(--primary-color, #28a745)',
                                confirmButtonText: 'Continue to Payment'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    // Redirect to provisional PO page
                                    window.location.href = data.data.redirect_url;
                                }
                            });
                        } else {
                            // Show error message
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: data.message,
                                confirmButtonColor: 'var(--primary-color, #28a745)'
                            });

                            // Re-enable button
                            btn.disabled = false;
                            btn.innerHTML = originalText;
                        }
                    })
                    .catch(error => {
                        clearTimeout(timeoutId);
                        console.error('Error:', error);

                        let errorMessage = 'An error occurred. Please try again.';
                        if (error.name === 'AbortError') {
                            errorMessage = 'Request timed out. Please try again.';
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: errorMessage,
                            confirmButtonColor: 'var(--primary-color, #28a745)'
                        });

                        // Re-enable button
                        btn.disabled = false;
                        btn.innerHTML = originalText;
                    });
            });
        </script>
    @endpush
@endsection
