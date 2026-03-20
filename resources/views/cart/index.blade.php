@extends('layouts.app')

@section('title', 'Preference List - FarmTradeX')

@section('content')
    <div class="container my-5">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-primary-custom"><i
                            class="bi bi-house-door me-1"></i>Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Preference List</li>
            </ol>
        </nav>

        <div class="row">
            <div class="col-12">
                <h1 class="display-5 fw-bold text-primary-custom mb-4">
                    <i class="bi bi-list-check me-2"></i> PREFERENCE LIST
                    @if ($cart && !$cart->isEmpty())
                        <span class="badge bg-primary-custom ms-2">{{ $cart->getTotalItemsCount() }} items</span>
                    @endif
                </h1>
            </div>
        </div>

        @if (!$cart || $cart->isEmpty())
            <!-- Empty Cart State -->
            <div class="row justify-content-center">
                <div class="col-md-6 text-center py-5">
                    <div class="empty-cart-icon mb-4">
                        <i class="bi bi-clipboard-x" style="font-size: 6rem; color: #ccc;"></i>
                    </div>
                    <h3 class="mb-3">Your preference list is empty</h3>
                    <p class="text-muted mb-4">Looks like you haven't added any products to your preference list yet.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-primary-custom btn-lg">
                        <i class="bi bi-shop me-2"></i> Start Browsing
                    </a>
                </div>
            </div>
        @else
            <!-- Cart Items -->
            <div class="row">
                <div class="col-lg-8">
                    @foreach ($itemsGrouped as $traderId => $items)
                        @php
                            $trader = $items->first()->product->trader;
                        @endphp

                        <!-- Trader Group Card -->
                        <div class="card hover-shadow transition-all border-0 shadow-sm mb-4">
                            <div class="card-header bg-light border-bottom">
                                <h6 class="mb-0 fw-semibold">
                                    <i class="bi bi-shop text-primary-custom me-2"></i>
                                    Items from Verified Seller
                                </h6>
                            </div>
                            <div class="card-body p-0">
                                @foreach ($items as $item)
                                    <div class="cart-item border-bottom p-3" data-item-id="{{ $item->id }}">
                                        <div class="row align-items-center">
                                            <!-- Product Image -->
                                            <div class="col-md-2 col-3 mb-3 mb-md-0">
                                                @if ($item->product->image_primary)
                                                    <img src="{{ asset('storage/' . $item->product->image_primary) }}"
                                                        alt="{{ $item->product->product_name }}" class="img-fluid rounded"
                                                        style="max-height: 100px; object-fit: cover;">
                                                @else
                                                    <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                                        style="height: 100px;">
                                                        <i class="bi bi-image text-muted" style="font-size: 2rem;"></i>
                                                    </div>
                                                @endif
                                            </div>

                                            <!-- Product Details -->
                                            <div class="col-md-4 col-9 mb-3 mb-md-0">
                                                <h6 class="mb-1 fw-semibold">
                                                    <a href="{{ route('products.show', ['id' => $item->product->id, 'slug' => $item->product->slug]) }}"
                                                        class="text-dark text-decoration-none hover-primary">
                                                        {{ $item->product->product_name }}
                                                    </a>
                                                </h6>
                                                <small class="text-muted d-block mb-1">
                                                    <i class="bi bi-upc me-1"></i> {{ $item->product->product_code }}
                                                </small>
                                                <small class="text-muted d-block">
                                                    <i class="bi bi-box me-1"></i> {{ $item->inventory_display_name }}
                                                </small>
                                                @if ($item->inventory->packageType)
                                                    <small class="text-muted d-block">
                                                        <i class="bi bi-box-seam me-1"></i> 
                                                        <strong>Packaging:</strong> {{ $item->inventory->packageType->package_type_name }}
                                                    </small>
                                                @endif
                                                @if ($item->inventory->package_description)
                                                    <small class="text-muted d-block">
                                                        {{ Str::limit($item->inventory->package_description, 50) }}
                                                    </small>
                                                @endif
                                                @if ($item->notes)
                                                    <small class="text-info d-block mt-1">
                                                        <i class="bi bi-chat-left-text me-1"></i> {{ $item->notes }}
                                                    </small>
                                                @endif
                                            </div>

                                            <!-- Quantity Controls -->
                                            <div class="col-md-2 col-6 mb-3 mb-md-0">
                                                <label class="small text-muted mb-1">Quantity</label>
                                                <div class="input-group input-group-sm">
                                                    <button class="btn btn-outline-secondary qty-decrease" type="button"
                                                        data-item-id="{{ $item->id }}">
                                                        <i class="bi bi-dash"></i>
                                                    </button>
                                                    <input type="number" class="form-control text-center qty-input"
                                                        value="{{ $item->quantity }}" min="1"
                                                        data-item-id="{{ $item->id }}" style="max-width: 60px;">
                                                    <button class="btn btn-outline-secondary qty-increase" type="button"
                                                        data-item-id="{{ $item->id }}">
                                                        <i class="bi bi-plus"></i>
                                                    </button>
                                                </div>
                                                @if ($item->product->minimum_order)
                                                    <small class="text-muted d-block mt-1">Min:
                                                        {{ $item->product->minimum_order }}</small>
                                                @endif
                                            </div>

                                            <!-- Price -->
                                            <div class="col-md-2 col-3 text-md-end mb-3 mb-md-0">
                                                <div class="small text-muted mb-1">Price</div>
                                                <div class="fw-bold text-primary-custom">₹<span
                                                        class="item-price">{{ number_format($item->price_at_addition, 2) }}</span>
                                                </div>
                                                <div class="small text-muted">Subtotal</div>
                                                <div class="fw-semibold">₹<span
                                                        class="item-subtotal">{{ number_format($item->subtotal, 2) }}</span>
                                                </div>
                                            </div>

                                            <!-- Remove Button -->
                                            <div class="col-md-2 col-3 text-end">
                                                <button class="btn btn-sm btn-outline-danger remove-item"
                                                    data-item-id="{{ $item->id }}" title="Remove">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Stock Warning -->
                                        @if ($item->inventory->track_inventory && $item->inventory->available_quantity < $item->quantity)
                                            <div class="alert alert-warning alert-sm mb-0 mt-2">
                                                <i class="bi bi-exclamation-triangle me-1"></i>
                                                Only {{ $item->inventory->available_quantity }} units available in stock!
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach

                    <!-- Cart Actions -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <a href="{{ route('products.index') }}" class="btn btn-outline-primary-custom">
                            <i class="bi bi-arrow-left me-2"></i> Continue Browsing
                        </a>
                        <button type="button" class="btn btn-outline-danger" id="clear-cart">
                            <i class="bi bi-trash me-2"></i> Clear Preference List
                        </button>
                    </div>
                </div>

                <!-- Cart Summary -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
                        <div class="card-header bg-primary-custom text-white">
                            <h5 class="mb-0"><i class="bi bi-receipt me-2"></i> Preference List Summary</h5>
                        </div>
                        <div class="card-body">
                            @php
                                $detailedTotals = $cart->calculateDetailedTotals();
                                $hasRegular = $detailedTotals['regular']['total'] > 0;
                                $hasMandi = $detailedTotals['mandi']['total'] > 0;
                            @endphp

                            <!-- Regular Format Section -->
                            @if($hasRegular)
                            <div id="regular-format-section" class="mb-3">
                                <h6 class="text-primary-custom mb-2">
                                    <i class="bi bi-calculator me-1"></i> Regular Format
                                </h6>
                                <div class="small">
                                    <div class="d-flex justify-content-between">
                                        <span>Subtotal:</span>
                                        <span>₹<span id="regular-subtotal">{{ number_format($detailedTotals['regular']['subtotal'], 2) }}</span></span>
                                    </div>
                                    @if($detailedTotals['regular']['freight'] > 0)
                                    <div class="d-flex justify-content-between">
                                        <span>Freight:</span>
                                        <span>₹<span id="regular-freight">{{ number_format($detailedTotals['regular']['freight'], 2) }}</span></span>
                                    </div>
                                    @endif
                                    @if($detailedTotals['regular']['insurance'] > 0)
                                    <div class="d-flex justify-content-between">
                                        <span>Insurance:</span>
                                        <span>₹<span id="regular-insurance">{{ number_format($detailedTotals['regular']['insurance'], 2) }}</span></span>
                                    </div>
                                    @endif
                                    @if($detailedTotals['regular']['misc_charges'] > 0)
                                    <div class="d-flex justify-content-between">
                                        <span>Misc Charges:</span>
                                        <span>₹<span id="regular-misc-charges">{{ number_format($detailedTotals['regular']['misc_charges'], 2) }}</span></span>
                                    </div>
                                    @endif
                                    @if($detailedTotals['regular']['discount'] > 0)
                                    <div class="d-flex justify-content-between text-success">
                                        <span>Discount:</span>
                                        <span>-₹<span id="regular-discount">{{ number_format($detailedTotals['regular']['discount'], 2) }}</span></span>
                                    </div>
                                    @endif
                                    <div class="d-flex justify-content-between">
                                        <span>Tax (GST):</span>
                                        <span>₹<span id="regular-tax">{{ number_format($detailedTotals['regular']['tax'], 2) }}</span></span>
                                    </div>
                                    <div class="d-flex justify-content-between fw-semibold border-top pt-1">
                                        <span>Regular Total:</span>
                                        <span>₹<span id="regular-total">{{ number_format($detailedTotals['regular']['total'], 2) }}</span></span>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- Mandi Format Section -->
                            @if($hasMandi)
                            <div id="mandi-format-section" class="mb-3">
                                <h6 class="text-success mb-2">
                                    <i class="bi bi-building me-1"></i> Mandi Format
                                </h6>
                                <div class="small">
                                    <div class="d-flex justify-content-between">
                                        <span>Subtotal:</span>
                                        <span>₹<span id="mandi-subtotal">{{ number_format($detailedTotals['mandi']['subtotal'], 2) }}</span></span>
                                    </div>
                                    @if($detailedTotals['mandi']['sorting_charges'] > 0)
                                    <div class="d-flex justify-content-between">
                                        <span>Sorting:</span>
                                        <span>₹<span id="mandi-sorting-charges">{{ number_format($detailedTotals['mandi']['sorting_charges'], 2) }}</span></span>
                                    </div>
                                    @endif
                                    @if($detailedTotals['mandi']['packing_charges'] > 0)
                                    <div class="d-flex justify-content-between">
                                        <span>Packing:</span>
                                        <span>₹<span id="mandi-packing-charges">{{ number_format($detailedTotals['mandi']['packing_charges'], 2) }}</span></span>
                                    </div>
                                    @endif
                                    @if($detailedTotals['mandi']['handling_charges'] > 0)
                                    <div class="d-flex justify-content-between">
                                        <span>Handling:</span>
                                        <span>₹<span id="mandi-handling-charges">{{ number_format($detailedTotals['mandi']['handling_charges'], 2) }}</span></span>
                                    </div>
                                    @endif
                                    @if($detailedTotals['mandi']['loading_charges'] > 0)
                                    <div class="d-flex justify-content-between">
                                        <span>Loading:</span>
                                        <span>₹<span id="mandi-loading-charges">{{ number_format($detailedTotals['mandi']['loading_charges'], 2) }}</span></span>
                                    </div>
                                    @endif
                                    @if($detailedTotals['mandi']['mandi_tax'] > 0)
                                    <div class="d-flex justify-content-between">
                                        <span>Mandi Tax:</span>
                                        <span>₹<span id="mandi-tax">{{ number_format($detailedTotals['mandi']['mandi_tax'], 2) }}</span></span>
                                    </div>
                                    @endif

                                    @if($detailedTotals['mandi']['discount'] > 0)
                                    <div class="d-flex justify-content-between text-success">
                                        <span>Discount:</span>
                                        <span>-₹<span id="mandi-discount">{{ number_format($detailedTotals['mandi']['discount'], 2) }}</span></span>
                                    </div>
                                    @endif
                                    <div class="d-flex justify-content-between">
                                        <span>Tax (GST):</span>
                                        <span>₹<span id="mandi-gst">{{ number_format($detailedTotals['mandi']['tax'], 2) }}</span></span>
                                    </div>
                                    <div class="d-flex justify-content-between fw-semibold border-top pt-1">
                                        <span>Mandi Total:</span>
                                        <span>₹<span id="mandi-total">{{ number_format($detailedTotals['mandi']['total'], 2) }}</span></span>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- Grand Total Section -->
                            <hr>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Subtotal</span>
                                    <span class="fw-semibold">₹<span id="grand-subtotal">{{ number_format($detailedTotals['grand_total']['subtotal'], 2) }}</span></span>
                                </div>
                                @if($detailedTotals['grand_total']['additional_charges'] > 0)
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Additional Charges</span>
                                    <span class="fw-semibold">₹<span id="grand-additional-charges">{{ number_format($detailedTotals['grand_total']['additional_charges'], 2) }}</span></span>
                                </div>
                                @endif
                                @if($detailedTotals['grand_total']['discount'] > 0)
                                <div class="d-flex justify-content-between mb-2 text-success">
                                    <span>Total Discount</span>
                                    <span class="fw-semibold">-₹<span id="grand-discount">{{ number_format($detailedTotals['grand_total']['discount'], 2) }}</span></span>
                                </div>
                                @endif
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Tax (GST)</span>
                                    <span class="fw-semibold">₹<span id="grand-tax">{{ number_format($detailedTotals['grand_total']['tax'], 2) }}</span></span>
                                </div>
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between mb-3">
                                <span class="fw-bold">Total</span>
                                <span class="fw-bold text-primary-custom fs-4">₹<span id="grand-total">{{ number_format($detailedTotals['grand_total']['total'], 2) }}</span></span>
                            </div>

                            <div class="d-grid gap-2">
                                <a href="{{ route('checkout.index') }}" class="btn btn-primary-custom btn-lg">
                                    <i class="bi bi-check-circle me-2"></i> Proceed to Checkout
                                </a>
                                <button type="button" class="btn btn-outline-primary-custom" id="create-po-btn">
                                    <i class="bi bi-file-earmark-text me-2"></i> Create Provisional PO
                                </button>
                            </div>

                            <div class="mt-3 p-3 bg-light rounded">
                                <small class="text-muted">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Items from {{ count($itemsGrouped) }}
                                    {{ count($itemsGrouped) === 1 ? 'trader' : 'traders' }}
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <style>
        .btn-primary-custom {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
        }

        .btn-primary-custom:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
            color: white;
        }

        .btn-outline-primary-custom {
            border-color: var(--primary-color);
            color: var(--primary-color);
        }

        .btn-outline-primary-custom:hover {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
        }

        .text-primary-custom {
            color: var(--primary-color) !important;
        }

        .bg-primary-custom {
            background-color: var(--primary-color) !important;
        }

        .hover-shadow {
            transition: all 0.3s ease;
        }

        .hover-shadow:hover {
            transform: translateY(-2px);
            box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15) !important;
        }

        .hover-primary:hover {
            color: var(--primary-color) !important;
        }

        .cart-item {
            transition: background-color 0.2s ease;
        }

        .cart-item:hover {
            background-color: #f8f9fa;
        }

        .qty-input::-webkit-inner-spin-button,
        .qty-input::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .qty-input {
            -moz-appearance: textfield;
        }
    </style>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            // Configure axios with CSRF token
            if (typeof axios !== 'undefined') {
                const csrfToken = document.querySelector('meta[name="csrf-token"]');
                if (csrfToken) {
                    axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken.content;
                    axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
                    axios.defaults.headers.common['Accept'] = 'application/json';
                }
            }

            document.addEventListener('DOMContentLoaded', function() {
                // Quantity increase
                document.querySelectorAll('.qty-increase').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const itemId = this.dataset.itemId;
                        const input = document.querySelector(`.qty-input[data-item-id="${itemId}"]`);
                        const newQty = parseInt(input.value) + 1;
                        updateQuantity(itemId, newQty);
                    });
                });

                // Quantity decrease
                document.querySelectorAll('.qty-decrease').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const itemId = this.dataset.itemId;
                        const input = document.querySelector(`.qty-input[data-item-id="${itemId}"]`);
                        const currentQty = parseInt(input.value);
                        
                        // Check if already at minimum
                        if (currentQty <= 1) {
                            showToast('warning', 'Minimum quantity is 1. Use the remove button to delete this item.');
                            return;
                        }
                        
                        const newQty = currentQty - 1;
                        updateQuantity(itemId, newQty);
                    });
                });

                // Quantity input change
                document.querySelectorAll('.qty-input').forEach(input => {
                    let timeoutId;
                    input.addEventListener('input', function() {
                        clearTimeout(timeoutId);
                        const itemId = this.dataset.itemId;
                        const newQty = Math.max(1, parseInt(this.value) || 1);

                        timeoutId = setTimeout(() => {
                            updateQuantity(itemId, newQty);
                        }, 500);
                    });
                });

                // Remove item
                document.querySelectorAll('.remove-item').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const itemId = this.dataset.itemId;

                        Swal.fire({
                            title: 'Remove Item?',
                            text: 'Are you sure you want to remove this item from your preference list?',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#dc3545',
                            cancelButtonColor: '#6c757d',
                            confirmButtonText: 'Yes, remove it',
                            cancelButtonText: 'Cancel'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                removeItem(itemId);
                            }
                        });
                    });
                });

                // Clear cart
                document.getElementById('clear-cart')?.addEventListener('click', function() {
                    Swal.fire({
                        title: 'Clear Preference List?',
                        text: 'Are you sure you want to remove all items from your preference list?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Yes, clear it',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            clearCart();
                        }
                    });
                });

                // Update quantity function
                function updateQuantity(itemId, quantity) {
                    const input = document.querySelector(`.qty-input[data-item-id="${itemId}"]`);
                    const originalValue = input.value;
                    input.disabled = true;

                    axios.put(`/api/cart/update/${itemId}`, {
                            quantity: quantity
                        })
                        .then(response => {
                            if (response.data.success) {
                                // Update input value to new quantity
                                input.value = quantity;
                                
                                // Update item subtotal
                                const cartItem = document.querySelector(`.cart-item[data-item-id="${itemId}"]`);
                                if (cartItem) {
                                    const subtotalElement = cartItem.querySelector('.item-subtotal');
                                    if (subtotalElement) {
                                        subtotalElement.textContent = response.data.item_subtotal;
                                    }
                                }

                                // Update detailed calculations if available
                                if (response.data.detailed_totals) {
                                    updateDetailedCalculationsFromResponse(response.data.detailed_totals);
                                } else {
                                    // Fallback to basic totals
                                    updateBasicTotals(response.data);
                                }

                                // Update navbar count
                                updateCartCount(response.data.cart_count);

                                showToast('success', response.data.message);
                            }
                        })
                        .catch(error => {
                            console.error('Cart update error:', error);
                            
                            // Reset to original value
                            input.value = originalValue;
                            
                            // Show specific error message
                            let errorMessage = 'Failed to update preference list. Please try again.';
                            
                            if (error.response) {
                                // Server responded with error
                                if (error.response.data && error.response.data.message) {
                                    errorMessage = error.response.data.message;
                                } else if (error.response.status === 419) {
                                    errorMessage = 'Session expired. Please refresh the page.';
                                } else if (error.response.status === 422) {
                                    errorMessage = 'Invalid quantity value.';
                                } else if (error.response.status === 404) {
                                    errorMessage = 'Item not found in preference list.';
                                }
                            } else if (error.request) {
                                // Request made but no response
                                errorMessage = 'Network error. Please check your connection.';
                            }
                            
                            showToast('error', errorMessage);
                        })
                        .finally(() => {
                            input.disabled = false;
                        });
                }

                // Update detailed calculations from response
                function updateDetailedCalculationsFromResponse(detailedTotals) {
                    // Update regular format
                    updateElementIfExists('#regular-subtotal', detailedTotals.regular.subtotal);
                    updateElementIfExists('#regular-freight', detailedTotals.regular.freight);
                    updateElementIfExists('#regular-insurance', detailedTotals.regular.insurance);
                    updateElementIfExists('#regular-misc-charges', detailedTotals.regular.misc_charges);
                    updateElementIfExists('#regular-discount', detailedTotals.regular.discount);
                    updateElementIfExists('#regular-tax', detailedTotals.regular.tax);
                    updateElementIfExists('#regular-total', detailedTotals.regular.total);

                    // Update mandi format
                    updateElementIfExists('#mandi-subtotal', detailedTotals.mandi.subtotal);
                    updateElementIfExists('#mandi-sorting-charges', detailedTotals.mandi.sorting_charges);
                    updateElementIfExists('#mandi-packing-charges', detailedTotals.mandi.packing_charges);
                    updateElementIfExists('#mandi-handling-charges', detailedTotals.mandi.handling_charges);
                    updateElementIfExists('#mandi-loading-charges', detailedTotals.mandi.loading_charges);
                    updateElementIfExists('#mandi-tax', detailedTotals.mandi.mandi_tax);

                    updateElementIfExists('#mandi-discount', detailedTotals.mandi.discount);
                    updateElementIfExists('#mandi-gst', detailedTotals.mandi.tax);
                    updateElementIfExists('#mandi-total', detailedTotals.mandi.total);

                    // Update grand totals
                    updateElementIfExists('#grand-subtotal', detailedTotals.grand_total.subtotal);
                    updateElementIfExists('#grand-additional-charges', detailedTotals.grand_total.additional_charges);
                    updateElementIfExists('#grand-discount', detailedTotals.grand_total.discount);
                    updateElementIfExists('#grand-tax', detailedTotals.grand_total.tax);
                    updateElementIfExists('#grand-total', detailedTotals.grand_total.total);
                }

                // Update basic totals (fallback)
                function updateBasicTotals(data) {
                    updateElementIfExists('#grand-subtotal', data.cart_subtotal);
                    updateElementIfExists('#grand-tax', data.cart_tax);
                    updateElementIfExists('#grand-total', data.cart_total);
                }

                // Helper function to update element if it exists
                function updateElementIfExists(selector, value) {
                    const element = document.querySelector(selector);
                    if (element) {
                        element.textContent = value;
                    }
                }

                // Remove item function
                function removeItem(itemId) {
                    axios.delete(`/api/cart/remove/${itemId}`)
                        .then(response => {
                            if (response.data.success) {
                                // Remove item from DOM
                                const cartItem = document.querySelector(`.cart-item[data-item-id="${itemId}"]`);
                                if (cartItem) {
                                    cartItem.remove();
                                }

                                // Update detailed calculations if available
                                if (response.data.detailed_totals) {
                                    updateDetailedCalculationsFromResponse(response.data.detailed_totals);
                                } else {
                                    // Fallback to basic totals
                                    updateBasicTotals(response.data);
                                }

                                // Update navbar count
                                updateCartCount(response.data.cart_count);

                                showToast('success', response.data.message);

                                // Reload if cart is empty
                                if (response.data.is_empty) {
                                    setTimeout(() => {
                                        window.location.reload();
                                    }, 1000);
                                }
                            }
                        })
                        .catch(error => {
                            showToast('error', 'Failed to remove item');
                        });
                }

                // Clear cart function
                function clearCart() {
                    axios.delete('/api/cart/clear')
                        .then(response => {
                            if (response.data.success) {
                                showToast('success', response.data.message);
                                setTimeout(() => {
                                    window.location.reload();
                                }, 1000);
                            }
                        })
                        .catch(error => {
                            console.error('Clear cart error:', error);
                            showToast('error', 'Failed to clear preference list. Please try again.');
                        });
                }

                // Update cart count in navbar
                function updateCartCount(count) {
                    const badge = document.querySelector('.cart-count-badge');
                    if (badge) {
                        badge.textContent = count;
                        if (count === 0) {
                            badge.style.display = 'none';
                        } else {
                            badge.style.display = 'inline-block';
                        }
                    }
                }

                // Show toast notification
                function showToast(type, message) {
                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true,
                        didOpen: (toast) => {
                            toast.addEventListener('mouseenter', Swal.stopTimer)
                            toast.addEventListener('mouseleave', Swal.resumeTimer)
                        }
                    });

                    Toast.fire({
                        icon: type,
                        title: message
                    });
                }
            });
        </script>
    @endpush
@endsection
