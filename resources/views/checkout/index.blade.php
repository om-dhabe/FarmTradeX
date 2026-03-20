@extends('layouts.app')

@section('title', 'Checkout - FarmTradeX')

@section('content')
    <div class="container my-5">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-primary-custom"><i
                            class="bi bi-house-door me-1"></i>Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('cart.index') }}" class="text-primary-custom">Preference List</a></li>
                <li class="breadcrumb-item active" aria-current="page">Checkout</li>
            </ol>
        </nav>

        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="display-5 fw-bold text-primary-custom mb-2">
                    <i class="bi bi-credit-card me-2"></i> Checkout
                </h1>
                <p class="text-muted">Complete your order by providing shipping details</p>
            </div>
        </div>

        <!-- Checkout Steps Progress -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="checkout-steps">
                    <div class="step active">
                        <div class="step-number">1</div>
                        <div class="step-label">Address</div>
                    </div>
                    <div class="step-line"></div>
                    <div class="step">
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

        <!-- Alert Container -->
        <div id="alertContainer" class="mb-4"></div>

        <form action="{{ route('checkout.review') }}" method="POST" id="checkoutForm">
            @csrf

            <div class="row">
                <!-- Address Form Column -->
                <div class="col-lg-8">
                    <!-- Billing Address Card -->
                    <div class="card hover-shadow transition-all border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-0 py-3">
                            <h5 class="mb-0 text-primary-custom">
                                <i class="bi bi-geo-alt me-2"></i> Billing Address
                            </h5>
                        </div>
                        <div class="card-body">
                            @if(isset($savedBillingAddresses) && $savedBillingAddresses->count() > 0)
                                <!-- Saved Addresses Selector -->
                                <div class="saved-addresses-section mb-4">
                                    <h6 class="mb-3"><i class="bi bi-bookmark-check me-2"></i>Select a Saved Billing Address</h6>
                                    <div class="row g-3 mb-3">
                                        @foreach($savedBillingAddresses as $address)
                                        <div class="col-md-6">
                                            <div class="address-card {{ $address->is_default ? 'default-address' : '' }} {{ $defaultBilling && $defaultBilling->id === $address->id ? 'selected' : '' }}" 
                                                 data-address-id="{{ $address->id }}"
                                                 data-address-type="billing">
                                                <div class="address-card-header">
                                                    <strong>{{ $address->label ?? 'Address ' . $loop->iteration }}</strong>
                                                    @if($address->is_default)
                                                        <span class="badge bg-primary">Default</span>
                                                    @endif
                                                </div>
                                                <div class="address-card-body" onclick="selectSavedAddress({{ $address->id }}, 'billing')">
                                                    <p class="mb-1"><strong>{{ $address->contact_name }}</strong></p>
                                                    <p class="mb-1 text-muted small">{{ $address->phone }}</p>
                                                    <p class="mb-0 text-muted small">{{ $address->fullAddress }}</p>
                                                </div>
                                                <div class="address-card-footer">
                                                    <div class="d-flex gap-2 justify-content-between">
                                                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="selectSavedAddress({{ $address->id }}, 'billing'); event.stopPropagation();">
                                                            <i class="bi bi-check-circle"></i> Select
                                                        </button>
                                                        <div class="d-flex gap-1">
                                                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="editAddress({{ $address->id }}, 'billing'); event.stopPropagation();" title="Edit">
                                                                <i class="bi bi-pencil"></i>
                                                            </button>
                                                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteAddress({{ $address->id }}, 'billing'); event.stopPropagation();" title="Delete">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                        
                                        <!-- Add New Address Card -->
                                        <div class="col-md-6">
                                            <div class="address-card add-new-address" onclick="showManualAddressForm('billing')">
                                                <div class="text-center py-4">
                                                    <i class="bi bi-plus-circle fs-1 text-primary"></i>
                                                    <p class="mb-0 mt-2">Add New Address</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Hidden input to store selected address ID -->
                                    <input type="hidden" name="saved_billing_address_id" id="saved_billing_address_id" value="{{ $defaultBilling ? $defaultBilling->id : '' }}">
                                </div>
                            @else
                                <!-- No Saved Addresses - Show Add Button -->
                                <div class="text-center mb-4">
                                    <button type="button" class="btn btn-primary btn-lg" onclick="showManualAddressForm('billing')">
                                        <i class="bi bi-plus-circle me-2"></i>Add Billing Address
                                    </button>
                                    <p class="text-muted mt-2 small">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Or <a href="{{ route('buyer.profile.edit') }}" target="_blank">add addresses in your profile</a> for faster checkout
                                    </p>
                                </div>
                            @endif
                            
                            <!-- Manual Address Form -->
                            <div id="manual_billing_form" style="display: {{ (isset($savedBillingAddresses) && $savedBillingAddresses->count() > 0) ? 'none' : 'block' }};">
                                <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="billing_country" class="form-label">Country <span
                                            class="text-danger">*</span></label>
                                    <input type="text"
                                        class="form-control @error('billing_address.country') is-invalid @enderror"
                                        id="billing_country" name="billing_address[country]"
                                        value="{{ old('billing_address.country', $billingAddress['country'] ?? '') }}"
                                        {{ (isset($savedBillingAddresses) && $savedBillingAddresses->count() > 0) ? '' : 'required' }}>
                                    @error('billing_address.country')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="billing_state" class="form-label">State <span
                                            class="text-danger">*</span></label>
                                    <input type="text"
                                        class="form-control @error('billing_address.state') is-invalid @enderror"
                                        id="billing_state" name="billing_address[state]"
                                        value="{{ old('billing_address.state', $billingAddress['state'] ?? '') }}" {{ (isset($savedBillingAddresses) && $savedBillingAddresses->count() > 0) ? '' : 'required' }}>
                                    @error('billing_address.state')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="billing_city" class="form-label">City <span
                                            class="text-danger">*</span></label>
                                    <input type="text"
                                        class="form-control @error('billing_address.city') is-invalid @enderror"
                                        id="billing_city" name="billing_address[city]"
                                        value="{{ old('billing_address.city', $billingAddress['city'] ?? '') }}" {{ (isset($savedBillingAddresses) && $savedBillingAddresses->count() > 0) ? '' : 'required' }}>
                                    @error('billing_address.city')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="billing_zip_code" class="form-label">Zip / Pin Code <span
                                            class="text-danger">*</span></label>
                                    <input type="text"
                                        class="form-control @error('billing_address.zip_code') is-invalid @enderror"
                                        id="billing_zip_code" name="billing_address[zip_code]"
                                        value="{{ old('billing_address.zip_code', $billingAddress['zip_code'] ?? '') }}"
                                        {{ (isset($savedBillingAddresses) && $savedBillingAddresses->count() > 0) ? '' : 'required' }}>
                                    @error('billing_address.zip_code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="billing_building" class="form-label">Building Name</label>
                                    <input type="text"
                                        class="form-control @error('billing_address.building') is-invalid @enderror"
                                        id="billing_building" name="billing_address[building]"
                                        value="{{ old('billing_address.building', $billingAddress['building'] ?? '') }}">
                                    @error('billing_address.building')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="billing_street" class="form-label">Street</label>
                                    <input type="text"
                                        class="form-control @error('billing_address.street') is-invalid @enderror"
                                        id="billing_street" name="billing_address[street]"
                                        value="{{ old('billing_address.street', $billingAddress['street'] ?? '') }}">
                                    @error('billing_address.street')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <label for="billing_address_line_1" class="form-label">Address Line 1 <span
                                            class="text-danger">*</span></label>
                                    <input type="text"
                                        class="form-control @error('billing_address.address_line_1') is-invalid @enderror"
                                        id="billing_address_line_1" name="billing_address[address_line_1]"
                                        value="{{ old('billing_address.address_line_1', $billingAddress['address_line_1'] ?? '') }}"
                                        {{ (isset($savedBillingAddresses) && $savedBillingAddresses->count() > 0) ? '' : 'required' }}>
                                    @error('billing_address.address_line_1')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <label for="billing_address_line_2" class="form-label">Address Line 2</label>
                                    <input type="text"
                                        class="form-control @error('billing_address.address_line_2') is-invalid @enderror"
                                        id="billing_address_line_2" name="billing_address[address_line_2]"
                                        value="{{ old('billing_address.address_line_2', $billingAddress['address_line_2'] ?? '') }}">
                                    @error('billing_address.address_line_2')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <label for="billing_landmark" class="form-label">Landmark</label>
                                    <input type="text"
                                        class="form-control @error('billing_address.landmark') is-invalid @enderror"
                                        id="billing_landmark" name="billing_address[landmark]"
                                        value="{{ old('billing_address.landmark', $billingAddress['landmark'] ?? '') }}">
                                    @error('billing_address.landmark')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <!-- Save for Future Use Button -->
                                <div class="col-12 mt-3">
                                    <button type="button" class="btn btn-outline-primary" onclick="saveAddressForFutureUse('billing')">
                                        <i class="bi bi-bookmark-plus me-2"></i>Save This Address for Future Use
                                    </button>
                                    <small class="text-muted d-block mt-2">
                                        <i class="bi bi-info-circle me-1"></i>Save this address to use it quickly in future orders
                                    </small>
                                </div>
                            </div>
                            </div>
                        </div>
                    </div>

                    <!-- Shipping Address Toggle -->
                    <div class="card hover-shadow transition-all border-0 shadow-sm mb-4">
                        <div class="card-body">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="use_billing_as_shipping"
                                    name="use_billing_as_shipping" value="1"
                                    {{ old('use_billing_as_shipping') ? 'checked' : '' }}
                                    onchange="toggleShippingAddress()">
                                <label class="form-check-label" for="use_billing_as_shipping">
                                    <strong>Use billing address as shipping address</strong>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Shipping Address Card -->
                    <div class="card hover-shadow transition-all border-0 shadow-sm mb-4" id="shippingAddressCard">
                        <div class="card-header bg-white border-0 py-3">
                            <h5 class="mb-0 text-primary-custom">
                                <i class="bi bi-truck me-2"></i> Shipping Address
                            </h5>
                        </div>
                        <div class="card-body">
                            @if(isset($savedShippingAddresses) && $savedShippingAddresses->count() > 0)
                                <!-- Saved Addresses Selector -->
                                <div class="saved-addresses-section mb-4">
                                    <h6 class="mb-3"><i class="bi bi-truck me-2"></i>Select a Saved Shipping Address</h6>
                                    <div class="row g-3 mb-3">
                                        @foreach($savedShippingAddresses as $address)
                                        <div class="col-md-6">
                                            <div class="address-card {{ $address->is_default ? 'default-address' : '' }} {{ $defaultShipping && $defaultShipping->id === $address->id ? 'selected' : '' }}" 
                                                 data-address-id="{{ $address->id }}"
                                                 data-address-type="shipping">
                                                <div class="address-card-header">
                                                    <strong>{{ $address->label ?? 'Address ' . $loop->iteration }}</strong>
                                                    @if($address->is_default)
                                                        <span class="badge bg-primary">Default</span>
                                                    @endif
                                                </div>
                                                <div class="address-card-body" onclick="selectSavedAddress({{ $address->id }}, 'shipping')">
                                                    <p class="mb-1"><strong>{{ $address->contact_name }}</strong></p>
                                                    <p class="mb-1 text-muted small">{{ $address->phone }}</p>
                                                    <p class="mb-0 text-muted small">{{ $address->fullAddress }}</p>
                                                </div>
                                                <div class="address-card-footer">
                                                    <div class="d-flex gap-2 justify-content-between">
                                                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="selectSavedAddress({{ $address->id }}, 'shipping'); event.stopPropagation();">
                                                            <i class="bi bi-check-circle"></i> Select
                                                        </button>
                                                        <div class="d-flex gap-1">
                                                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="editAddress({{ $address->id }}, 'shipping'); event.stopPropagation();" title="Edit">
                                                                <i class="bi bi-pencil"></i>
                                                            </button>
                                                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteAddress({{ $address->id }}, 'shipping'); event.stopPropagation();" title="Delete">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                        
                                        <!-- Add New Address Card -->
                                        <div class="col-md-6">
                                            <div class="address-card add-new-address" onclick="showManualAddressForm('shipping')">
                                                <div class="text-center py-4">
                                                    <i class="bi bi-plus-circle fs-1 text-primary"></i>
                                                    <p class="mb-0 mt-2">Add New Address</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Hidden input to store selected address ID -->
                                    <input type="hidden" name="saved_shipping_address_id" id="saved_shipping_address_id" value="{{ $defaultShipping ? $defaultShipping->id : '' }}">
                                </div>
                            @else
                                <!-- No Saved Addresses - Show Add Button -->
                                <div class="text-center mb-4">
                                    <button type="button" class="btn btn-success btn-lg" onclick="showManualAddressForm('shipping')">
                                        <i class="bi bi-plus-circle me-2"></i>Add Shipping Address
                                    </button>
                                    <p class="text-muted mt-2 small">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Or <a href="{{ route('buyer.profile.edit') }}" target="_blank">add addresses in your profile</a> for faster checkout
                                    </p>
                                </div>
                            @endif
                            
                            <!-- Manual Address Form -->
                            <div id="manual_shipping_form" style="display: {{ (isset($savedShippingAddresses) && $savedShippingAddresses->count() > 0) ? 'none' : 'block' }};">
                                <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="shipping_country" class="form-label">Country <span
                                            class="text-danger">*</span></label>
                                    <input type="text"
                                        class="form-control @error('shipping_address.country') is-invalid @enderror"
                                        id="shipping_country" name="shipping_address[country]"
                                        value="{{ old('shipping_address.country', $shippingAddress['country'] ?? '') }}"
                                        {{ (isset($savedShippingAddresses) && $savedShippingAddresses->count() > 0) ? '' : 'required' }}>
                                    @error('shipping_address.country')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="shipping_state" class="form-label">State <span
                                            class="text-danger">*</span></label>
                                    <input type="text"
                                        class="form-control @error('shipping_address.state') is-invalid @enderror"
                                        id="shipping_state" name="shipping_address[state]"
                                        value="{{ old('shipping_address.state', $shippingAddress['state'] ?? '') }}"
                                        {{ (isset($savedShippingAddresses) && $savedShippingAddresses->count() > 0) ? '' : 'required' }}>
                                    @error('shipping_address.state')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="shipping_city" class="form-label">City <span
                                            class="text-danger">*</span></label>
                                    <input type="text"
                                        class="form-control @error('shipping_address.city') is-invalid @enderror"
                                        id="shipping_city" name="shipping_address[city]"
                                        value="{{ old('shipping_address.city', $shippingAddress['city'] ?? '') }}"
                                        {{ (isset($savedShippingAddresses) && $savedShippingAddresses->count() > 0) ? '' : 'required' }}>
                                    @error('shipping_address.city')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="shipping_zip_code" class="form-label">Zip / Pin Code <span
                                            class="text-danger">*</span></label>
                                    <input type="text"
                                        class="form-control @error('shipping_address.zip_code') is-invalid @enderror"
                                        id="shipping_zip_code" name="shipping_address[zip_code]"
                                        value="{{ old('shipping_address.zip_code', $shippingAddress['zip_code'] ?? '') }}"
                                        {{ (isset($savedShippingAddresses) && $savedShippingAddresses->count() > 0) ? '' : 'required' }}>
                                    @error('shipping_address.zip_code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="shipping_building" class="form-label">Building Name</label>
                                    <input type="text"
                                        class="form-control @error('shipping_address.building') is-invalid @enderror"
                                        id="shipping_building" name="shipping_address[building]"
                                        value="{{ old('shipping_address.building', $shippingAddress['building'] ?? '') }}">
                                    @error('shipping_address.building')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="shipping_street" class="form-label">Street</label>
                                    <input type="text"
                                        class="form-control @error('shipping_address.street') is-invalid @enderror"
                                        id="shipping_street" name="shipping_address[street]"
                                        value="{{ old('shipping_address.street', $shippingAddress['street'] ?? '') }}">
                                    @error('shipping_address.street')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <label for="shipping_address_line_1" class="form-label">Address Line 1 <span
                                            class="text-danger">*</span></label>
                                    <input type="text"
                                        class="form-control @error('shipping_address.address_line_1') is-invalid @enderror"
                                        id="shipping_address_line_1" name="shipping_address[address_line_1]"
                                        value="{{ old('shipping_address.address_line_1', $shippingAddress['address_line_1'] ?? '') }}"
                                        {{ (isset($savedShippingAddresses) && $savedShippingAddresses->count() > 0) ? '' : 'required' }}>
                                    @error('shipping_address.address_line_1')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <label for="shipping_address_line_2" class="form-label">Address Line 2</label>
                                    <input type="text"
                                        class="form-control @error('shipping_address.address_line_2') is-invalid @enderror"
                                        id="shipping_address_line_2" name="shipping_address[address_line_2]"
                                        value="{{ old('shipping_address.address_line_2', $shippingAddress['address_line_2'] ?? '') }}">
                                    @error('shipping_address.address_line_2')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <label for="shipping_landmark" class="form-label">Landmark</label>
                                    <input type="text"
                                        class="form-control @error('shipping_address.landmark') is-invalid @enderror"
                                        id="shipping_landmark" name="shipping_address[landmark]"
                                        value="{{ old('shipping_address.landmark', $shippingAddress['landmark'] ?? '') }}">
                                    @error('shipping_address.landmark')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <!-- Save for Future Use Button -->
                                <div class="col-12 mt-3">
                                    <button type="button" class="btn btn-outline-success" onclick="saveAddressForFutureUse('shipping')">
                                        <i class="bi bi-bookmark-plus me-2"></i>Save This Address for Future Use
                                    </button>
                                    <small class="text-muted d-block mt-2">
                                        <i class="bi bi-info-circle me-1"></i>Save this address to use it quickly in future orders
                                    </small>
                                </div>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Summary Column -->
                <div class="col-lg-4">
                    <div class="card hover-shadow transition-all border-0 shadow-sm mb-4 sticky-top" style="top: 20px;">
                        <div class="card-header bg-white border-0 py-3">
                            <h5 class="mb-0 text-primary-custom">
                                <i class="bi bi-receipt me-2"></i> Order Summary
                            </h5>
                        </div>
                        <div class="card-body">
                            @php
                                $totals = $cart->calculateTotals();
                                $detailedTotals = $cart->calculateDetailedTotals();
                                $hasRegular = $detailedTotals['regular']['total'] > 0;
                                $hasMandi = $detailedTotals['mandi']['total'] > 0;
                            @endphp

                            <!-- Cart Items Summary -->
                            <div class="mb-3">
                                <h6 class="text-muted mb-3">Items ({{ $cart->getTotalItemsCount() }})</h6>
                                @foreach ($cart->items as $item)
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div class="flex-grow-1">
                                            <p class="mb-0 small">{{ $item->product->product_name }}</p>
                                            <small class="text-muted">Qty: {{ $item->quantity }}
                                                @if($item->product->format_type === 'mandi')
                                                    <span class="badge bg-success ms-1">Mandi</span>
                                                @else
                                                    <span class="badge bg-primary ms-1">Regular</span>
                                                @endif
                                            </small>
                                        </div>
                                        <span class="fw-bold">₹{{ number_format($item->total, 2) }}</span>
                                    </div>
                                @endforeach
                            </div>

                            <hr>

                            <!-- Detailed Price Breakdown -->
                            <div class="mb-3">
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

                            <!-- Total -->
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="mb-0">Total:</h5>
                                <h4 class="mb-0 text-primary-custom fw-bold">₹{{ number_format($detailedTotals['grand_total']['total'], 2) }}
                                </h4>
                            </div>

                            <!-- Continue Button -->
                            <button type="submit" class="btn btn-primary-custom w-100 btn-lg mb-2">
                                <i class="bi bi-arrow-right-circle me-2"></i> Continue to Review
                            </button>

                            <!-- Back to Preference List -->
                            <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary w-100">
                                <i class="bi bi-arrow-left me-2"></i> Back to Preference List
                            </a>
                        </div>
                    </div>

                    <!-- Security Info -->
                    <div class="card border-0 bg-light">
                        <div class="card-body">
                            <h6 class="mb-3"><i class="bi bi-shield-check text-success me-2"></i> Secure Checkout</h6>
                            <ul class="list-unstyled small mb-0">
                                <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i> SSL Encrypted</li>
                                <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i> PCI DSS Compliant
                                </li>
                                <li class="mb-0"><i class="bi bi-check-circle text-success me-2"></i> 100% Secure
                                    Payments
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Edit Address Modal -->
    <div class="modal fade" id="editAddressModal" tabindex="-1" aria-labelledby="editAddressModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editAddressModalLabel">
                        <i class="bi bi-pencil me-2"></i>Edit Address
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editAddressForm">
                        <input type="hidden" id="edit_address_id">
                        <input type="hidden" id="edit_address_type">
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="edit_contact_name" class="form-label">Contact Name *</label>
                                <input type="text" class="form-control" id="edit_contact_name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="edit_phone" class="form-label">Phone *</label>
                                <input type="text" class="form-control" id="edit_phone" required>
                            </div>
                            <div class="col-md-6">
                                <label for="edit_country" class="form-label">Country *</label>
                                <input type="text" class="form-control" id="edit_country" required>
                            </div>
                            <div class="col-md-6">
                                <label for="edit_state" class="form-label">State *</label>
                                <input type="text" class="form-control" id="edit_state" required>
                            </div>
                            <div class="col-md-6">
                                <label for="edit_city" class="form-label">City *</label>
                                <input type="text" class="form-control" id="edit_city" required>
                            </div>
                            <div class="col-md-6">
                                <label for="edit_pincode" class="form-label">Pincode *</label>
                                <input type="text" class="form-control" id="edit_pincode" required>
                            </div>
                            <div class="col-12">
                                <label for="edit_address_line_1" class="form-label">Address Line 1 *</label>
                                <input type="text" class="form-control" id="edit_address_line_1" required>
                            </div>
                            <div class="col-12">
                                <label for="edit_address_line_2" class="form-label">Address Line 2</label>
                                <input type="text" class="form-control" id="edit_address_line_2">
                            </div>
                            <div class="col-12">
                                <label for="edit_landmark" class="form-label">Landmark</label>
                                <input type="text" class="form-control" id="edit_landmark">
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="saveEditedAddress()">
                        <i class="bi bi-save me-1"></i>Save Changes
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
        <style>
            /* Address Card Styles */
            .address-card {
                border: 2px solid #e9ecef;
                border-radius: 8px;
                padding: 15px;
                cursor: pointer;
                transition: all 0.3s ease;
                height: 100%;
                min-height: 150px;
            }

            .address-card:hover {
                border-color: var(--primary-color, #28a745);
                box-shadow: 0 4px 12px rgba(0,0,0,0.1);
                transform: translateY(-2px);
            }

            .address-card.selected {
                border-color: var(--primary-color, #28a745);
                border-width: 3px;
                background-color: rgba(40, 167, 69, 0.1);
                box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.2);
            }

            .address-card.default-address {
                border-color: #0d6efd;
            }

            .add-new-address {
                border-style: dashed;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .add-new-address:hover {
                background-color: rgba(40, 167, 69, 0.05);
            }

            .address-card-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 10px;
                padding-bottom: 10px;
                border-bottom: 1px solid #e9ecef;
            }

            .address-card-body {
                margin-bottom: 10px;
            }

            .address-card-footer {
                display: flex;
                justify-content: flex-end;
            }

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

                /* Mobile address card styles */
                .address-card {
                    min-height: 120px;
                }

                .address-card-footer .btn {
                    min-width: 44px;
                    min-height: 44px;
                }
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            // Bootstrap Alert Helper Function
            function showAlert(message, type = 'info') {
                const alertContainer = document.getElementById('alertContainer');
                const alertId = 'alert-' + Date.now();
                
                const alertHTML = `
                    <div id="${alertId}" class="alert alert-${type} alert-dismissible fade show" role="alert">
                        <i class="bi bi-${getAlertIcon(type)} me-2"></i>
                        ${message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `;
                
                alertContainer.innerHTML = alertHTML;
                
                // Scroll to alert
                alertContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                
                // Auto-dismiss after 5 seconds
                setTimeout(() => {
                    const alertElement = document.getElementById(alertId);
                    if (alertElement) {
                        const bsAlert = new bootstrap.Alert(alertElement);
                        bsAlert.close();
                    }
                }, 5000);
            }
            
            function getAlertIcon(type) {
                const icons = {
                    'success': 'check-circle-fill',
                    'danger': 'exclamation-triangle-fill',
                    'warning': 'exclamation-circle-fill',
                    'info': 'info-circle-fill'
                };
                return icons[type] || 'info-circle-fill';
            }
            
            // Select saved address
            function selectSavedAddress(addressId, type) {
                // Remove selected class from all cards of this type
                document.querySelectorAll(`.address-card[data-address-type="${type}"]`).forEach(card => {
                    card.classList.remove('selected');
                });
                
                // Find and add selected class to the card with this address ID
                const selectedCard = document.querySelector(`.address-card[data-address-id="${addressId}"][data-address-type="${type}"]`);
                if (selectedCard) {
                    selectedCard.classList.add('selected');
                    
                    // Show success message with address label
                    const addressLabel = selectedCard.querySelector('.address-card-header strong')?.textContent || 'Address';
                    showAlert(`${type === 'billing' ? 'Billing' : 'Shipping'} address "${addressLabel}" selected successfully!`, 'success');
                }
                
                // Set hidden input value
                document.getElementById(`saved_${type}_address_id`).value = addressId;
                
                // Hide manual form
                const manualForm = document.getElementById(`manual_${type}_form`);
                if (manualForm) {
                    manualForm.style.display = 'none';
                }
                
                // Clear manual form fields to avoid validation conflicts
                clearManualAddressFields(type);
            }

            // Show manual address form
            function showManualAddressForm(type) {
                // Clear selected address
                document.getElementById(`saved_${type}_address_id`).value = '';
                
                // Remove selected class from all cards of this type
                document.querySelectorAll(`.address-card[data-address-type="${type}"]`).forEach(card => {
                    card.classList.remove('selected');
                });
                
                // Show manual form
                const manualForm = document.getElementById(`manual_${type}_form`);
                if (manualForm) {
                    manualForm.style.display = 'block';
                    
                    // Restore required attributes to required fields
                    const requiredFields = ['country', 'state', 'city', 'zip_code', 'address_line_1'];
                    requiredFields.forEach(field => {
                        const input = document.getElementById(`${type}_${field}`);
                        if (input) {
                            input.setAttribute('required', 'required');
                        }
                    });
                    
                    // Scroll to form
                    manualForm.scrollIntoView({ 
                        behavior: 'smooth', 
                        block: 'start' 
                    });
                }
            }

            // Clear manual address fields
            function clearManualAddressFields(type) {
                const fields = ['country', 'state', 'city', 'zip_code', 'building', 'street', 
                               'address_line_1', 'address_line_2', 'landmark'];
                
                fields.forEach(field => {
                    const input = document.getElementById(`${type}_${field}`);
                    if (input) {
                        input.value = '';
                        // Remove required attribute when using saved address
                        input.removeAttribute('required');
                    }
                });
            }

            // Auto-select default address on page load
            document.addEventListener('DOMContentLoaded', function() {
                // Check if there are saved billing addresses
                const savedBillingAddresses = document.querySelectorAll('.address-card[data-address-type="billing"]:not(.add-new-address)');
                if (savedBillingAddresses.length > 0) {
                    // Hide manual billing form and remove required attributes
                    const manualBillingForm = document.getElementById('manual_billing_form');
                    if (manualBillingForm) {
                        manualBillingForm.style.display = 'none';
                        clearManualAddressFields('billing');
                    }
                    
                    // Check if a default address is already selected (from server-side)
                    const selectedBillingCard = document.querySelector('.address-card.selected[data-address-type="billing"]');
                    if (selectedBillingCard) {
                        const addressId = selectedBillingCard.dataset.addressId;
                        document.getElementById('saved_billing_address_id').value = addressId;
                        console.log('Auto-selected billing address:', addressId);
                    }
                }
                
                // Check if there are saved shipping addresses
                const savedShippingAddresses = document.querySelectorAll('.address-card[data-address-type="shipping"]:not(.add-new-address)');
                if (savedShippingAddresses.length > 0) {
                    // Hide manual shipping form and remove required attributes
                    const manualShippingForm = document.getElementById('manual_shipping_form');
                    if (manualShippingForm) {
                        manualShippingForm.style.display = 'none';
                        clearManualAddressFields('shipping');
                    }
                    
                    // Check if a default address is already selected (from server-side)
                    const selectedShippingCard = document.querySelector('.address-card.selected[data-address-type="shipping"]');
                    if (selectedShippingCard) {
                        const addressId = selectedShippingCard.dataset.addressId;
                        document.getElementById('saved_shipping_address_id').value = addressId;
                        console.log('Auto-selected shipping address:', addressId);
                    }
                }
            });

            function toggleShippingAddress() {
                const checkbox = document.getElementById('use_billing_as_shipping');
                const shippingCard = document.getElementById('shippingAddressCard');
                const shippingInputs = shippingCard.querySelectorAll('input');
                const savedShippingId = document.getElementById('saved_shipping_address_id');

                if (checkbox.checked) {
                    // Hide shipping card
                    shippingCard.style.display = 'none';
                    
                    // Remove all required attributes
                    shippingInputs.forEach(input => {
                        input.removeAttribute('required');
                    });
                    
                    // Clear shipping address selection to avoid validation issues
                    if (savedShippingId) {
                        savedShippingId.value = '';
                    }
                    
                    // Clear all shipping form fields
                    clearManualAddressFields('shipping');
                    
                    // Remove selected class from shipping address cards
                    document.querySelectorAll('.address-card[data-address-type="shipping"]').forEach(card => {
                        card.classList.remove('selected');
                    });
                } else {
                    // Show shipping card
                    shippingCard.style.display = 'block';
                    
                    // Check if there are saved addresses
                    const hasSavedAddresses = document.querySelectorAll('.address-card[data-address-type="shipping"]:not(.add-new-address)').length > 0;
                    
                    if (!hasSavedAddresses) {
                        // No saved addresses - show manual form and add required attributes
                        const manualForm = document.getElementById('manual_shipping_form');
                        if (manualForm) {
                            manualForm.style.display = 'block';
                            const requiredFields = ['shipping_country', 'shipping_state', 'shipping_city', 'shipping_zip_code', 'shipping_address_line_1'];
                            requiredFields.forEach(fieldId => {
                                const field = document.getElementById(fieldId);
                                if (field) {
                                    field.setAttribute('required', 'required');
                                }
                            });
                        }
                    } else {
                        // Has saved addresses - check if one is already selected
                        const selectedCard = document.querySelector('.address-card.selected[data-address-type="shipping"]');
                        if (!selectedCard) {
                            // No address selected - hide manual form
                            const manualForm = document.getElementById('manual_shipping_form');
                            if (manualForm) {
                                manualForm.style.display = 'none';
                            }
                        }
                    }
                }
            }

            function copyBillingToShipping() {
                // Copy all billing address fields to shipping address fields
                const fields = ['country', 'state', 'city', 'zip_code', 'building', 'street', 'address_line_1',
                    'address_line_2', 'landmark'
                ];

                fields.forEach(field => {
                    const billingField = document.getElementById(`billing_${field}`);
                    const shippingField = document.getElementById(`shipping_${field}`);

                    if (billingField && shippingField) {
                        shippingField.value = billingField.value;
                    }
                });
            }

            function clearShippingAddress() {
                // Clear all shipping address fields
                const fields = ['country', 'state', 'city', 'zip_code', 'building', 'street', 'address_line_1',
                    'address_line_2', 'landmark'
                ];

                fields.forEach(field => {
                    const shippingField = document.getElementById(`shipping_${field}`);
                    if (shippingField) {
                        shippingField.value = '';
                    }
                });
            }

            function updateShippingFromBilling() {
                const checkbox = document.getElementById('use_billing_as_shipping');
                if (checkbox.checked) {
                    copyBillingToShipping();
                }
            }

            // Initialize on page load
            document.addEventListener('DOMContentLoaded', function() {
                toggleShippingAddress();

                // Add event listener for checkbox change
                document.getElementById('use_billing_as_shipping').addEventListener('change', function() {
                    if (!this.checked) {
                        // Clear shipping address when unchecking
                        clearShippingAddress();
                    }
                    toggleShippingAddress();
                });

                // Add event listeners to billing address fields to update shipping when checkbox is checked
                const billingFields = ['billing_country', 'billing_state', 'billing_city', 'billing_zip_code',
                    'billing_building', 'billing_street', 'billing_address_line_1',
                    'billing_address_line_2', 'billing_landmark'
                ];

                billingFields.forEach(fieldId => {
                    const field = document.getElementById(fieldId);
                    if (field) {
                        field.addEventListener('input', updateShippingFromBilling);
                        field.addEventListener('change', updateShippingFromBilling);
                    }
                });
                
                // Form validation before submit
                document.getElementById('checkoutForm').addEventListener('submit', function(e) {
                    // Check if using billing as shipping
                    const useBillingAsShipping = document.getElementById('use_billing_as_shipping').checked;
                    
                    // Check billing address
                    const savedBillingId = document.getElementById('saved_billing_address_id').value;
                    const billingManualForm = document.getElementById('manual_billing_form');
                    
                    if (!savedBillingId) {
                        // Check if manual form is visible and filled
                        if (billingManualForm && billingManualForm.style.display !== 'none') {
                            const billingCountry = document.getElementById('billing_country').value;
                            const billingState = document.getElementById('billing_state').value;
                            const billingCity = document.getElementById('billing_city').value;
                            const billingZip = document.getElementById('billing_zip_code').value;
                            const billingAddress1 = document.getElementById('billing_address_line_1').value;
                            
                            if (!billingCountry || !billingState || !billingCity || !billingZip || !billingAddress1) {
                                e.preventDefault();
                                showAlert('Please fill in all required billing address fields (Country, State, City, Zip Code, and Address Line 1).', 'warning');
                                return false;
                            }
                        } else {
                            // No saved address and manual form is hidden - error
                            e.preventDefault();
                            showAlert('Please select a billing address or click "Add New Address" to enter one manually.', 'warning');
                            return false;
                        }
                    }
                    
                    // Check shipping address ONLY if not using billing as shipping
                    if (!useBillingAsShipping) {
                        const savedShippingId = document.getElementById('saved_shipping_address_id').value;
                        const shippingManualForm = document.getElementById('manual_shipping_form');
                        
                        if (!savedShippingId) {
                            // Check if manual form is visible and filled
                            if (shippingManualForm && shippingManualForm.style.display !== 'none') {
                                const shippingCountry = document.getElementById('shipping_country').value;
                                const shippingState = document.getElementById('shipping_state').value;
                                const shippingCity = document.getElementById('shipping_city').value;
                                const shippingZip = document.getElementById('shipping_zip_code').value;
                                const shippingAddress1 = document.getElementById('shipping_address_line_1').value;
                                
                                if (!shippingCountry || !shippingState || !shippingCity || !shippingZip || !shippingAddress1) {
                                    e.preventDefault();
                                    showAlert('Please fill in all required shipping address fields (Country, State, City, Zip Code, and Address Line 1).', 'warning');
                                    return false;
                                }
                            } else {
                                // No saved address and manual form is hidden - error
                                e.preventDefault();
                                showAlert('Please select a shipping address or click "Add New Address" to enter one manually.', 'warning');
                                return false;
                            }
                        }
                    }
                    
                    // All validation passed
                    console.log('Form validation passed:', {
                        useBillingAsShipping: useBillingAsShipping,
                        savedBillingId: savedBillingId,
                        savedShippingId: useBillingAsShipping ? 'N/A' : document.getElementById('saved_shipping_address_id').value
                    });
                    
                    return true;
                });
            });
            
            // Save address for future use
            function saveAddressForFutureUse(type) {
                // Get form values
                const country = document.getElementById(`${type}_country`).value;
                const state = document.getElementById(`${type}_state`).value;
                const city = document.getElementById(`${type}_city`).value;
                const zipCode = document.getElementById(`${type}_zip_code`).value;
                const building = document.getElementById(`${type}_building`).value;
                const street = document.getElementById(`${type}_street`).value;
                const addressLine1 = document.getElementById(`${type}_address_line_1`).value;
                const addressLine2 = document.getElementById(`${type}_address_line_2`).value;
                const landmark = document.getElementById(`${type}_landmark`).value;
                
                // Validate required fields
                if (!country || !state || !city || !zipCode || !addressLine1) {
                    showAlert('Please fill in all required address fields (Country, State, City, Zip Code, and Address Line 1) before saving.', 'warning');
                    return;
                }
                
                // Get trader name and phone (from authenticated user)
                const traderName = '{{ Auth::guard("trader")->check() ? Auth::guard("trader")->user()->trader_name : "" }}';
                const traderPhone = '{{ Auth::guard("trader")->check() ? Auth::guard("trader")->user()->mobile_no : "" }}';
                
                // Prepare data
                const data = {
                    _token: '{{ csrf_token() }}',
                    type: type,
                    label: type === 'billing' ? 'Billing Address' : 'Shipping Address',
                    contact_name: traderName,
                    phone: traderPhone,
                    address_line_1: addressLine1,
                    address_line_2: addressLine2,
                    city: city,
                    state: state,
                    pincode: zipCode,
                    country: country,
                    landmark: landmark,
                    is_default: false // Don't set as default automatically
                };
                
                // Show loading state
                const button = event.target;
                const originalText = button.innerHTML;
                button.disabled = true;
                button.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Saving...';
                
                // Send AJAX request
                fetch('{{ route("checkout.save-address") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(data)
                })
                .then(response => response.json())
                .then(data => {
                    button.disabled = false;
                    button.innerHTML = originalText;
                    
                    if (data.success) {
                        showAlert(data.message, 'success');
                        // Auto-reload to show the new address card
                        setTimeout(() => window.location.reload(), 1500);
                    } else {
                        showAlert('Error: ' + data.message, 'danger');
                    }
                })
                .catch(error => {
                    button.disabled = false;
                    button.innerHTML = originalText;
                    showAlert('Error saving address. Please try again.', 'danger');
                    console.error('Error:', error);
                });
            }
            
            // Edit address - inline modal
            function editAddress(addressId, type) {
                // Fetch address details
                fetch(`/checkout/address/${addressId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Populate modal fields
                            document.getElementById('edit_address_id').value = addressId;
                            document.getElementById('edit_address_type').value = type;
                            document.getElementById('edit_contact_name').value = data.address.contact_name || '';
                            document.getElementById('edit_phone').value = data.address.phone || '';
                            document.getElementById('edit_country').value = data.address.country || '';
                            document.getElementById('edit_state').value = data.address.state || '';
                            document.getElementById('edit_city').value = data.address.city || '';
                            document.getElementById('edit_pincode').value = data.address.pincode || '';
                            document.getElementById('edit_address_line_1').value = data.address.address_line_1 || '';
                            document.getElementById('edit_address_line_2').value = data.address.address_line_2 || '';
                            document.getElementById('edit_landmark').value = data.address.landmark || '';
                            
                            // Show modal
                            const modal = new bootstrap.Modal(document.getElementById('editAddressModal'));
                            modal.show();
                        } else {
                            showAlert('Error loading address details', 'danger');
                        }
                    })
                    .catch(error => {
                        showAlert('Error loading address. Please try again.', 'danger');
                        console.error('Error:', error);
                    });
            }
            
            // Save edited address
            function saveEditedAddress() {
                const addressId = document.getElementById('edit_address_id').value;
                const type = document.getElementById('edit_address_type').value;
                
                // Validate required fields
                const contactName = document.getElementById('edit_contact_name').value;
                const phone = document.getElementById('edit_phone').value;
                const country = document.getElementById('edit_country').value;
                const state = document.getElementById('edit_state').value;
                const city = document.getElementById('edit_city').value;
                const pincode = document.getElementById('edit_pincode').value;
                const addressLine1 = document.getElementById('edit_address_line_1').value;
                
                if (!contactName || !phone || !country || !state || !city || !pincode || !addressLine1) {
                    showAlert('Please fill in all required fields (marked with *)', 'warning');
                    return;
                }
                
                const data = {
                    type: type,
                    label: type === 'billing' ? 'Billing Address' : 'Shipping Address',
                    contact_name: contactName,
                    phone: phone,
                    country: country,
                    state: state,
                    city: city,
                    pincode: pincode,
                    address_line_1: addressLine1,
                    address_line_2: document.getElementById('edit_address_line_2').value || '',
                    landmark: document.getElementById('edit_landmark').value || '',
                    is_default: false
                };
                
                console.log('Sending update request:', data);
                
                // Send update request
                fetch(`/buyer/profile/addresses/${addressId}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify(data)
                })
                .then(response => {
                    console.log('Response status:', response.status);
                    return response.json();
                })
                .then(data => {
                    console.log('Response data:', data);
                    if (data.success) {
                        showAlert('Address updated successfully!', 'success');
                        const modalElement = document.getElementById('editAddressModal');
                        const modalInstance = bootstrap.Modal.getInstance(modalElement);
                        if (modalInstance) {
                            modalInstance.hide();
                        }
                        setTimeout(() => window.location.reload(), 1500);
                    } else {
                        showAlert('Error: ' + (data.message || 'Failed to update address'), 'danger');
                    }
                })
                .catch(error => {
                    console.error('Error details:', error);
                    showAlert('Error updating address. Please check console for details.', 'danger');
                });
            }
            
            // Delete address
            function deleteAddress(addressId, type) {
                if (!confirm('Are you sure you want to delete this address? This action cannot be undone.')) {
                    return;
                }
                
                // Find the address card and show loading state
                const addressCard = document.querySelector(`.address-card[data-address-id="${addressId}"][data-address-type="${type}"]`);
                if (addressCard) {
                    addressCard.style.opacity = '0.5';
                    addressCard.style.pointerEvents = 'none';
                }
                
                // Send delete request
                fetch(`/buyer/profile/addresses/${addressId}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => {
                    console.log('Delete response status:', response.status);
                    if (!response.ok) {
                        return response.json().then(data => {
                            throw new Error(data.message || `HTTP error! status: ${response.status}`);
                        }).catch(() => {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        });
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Delete response data:', data);
                    if (data.success) {
                        showAlert('Address deleted successfully!', 'success');
                        setTimeout(() => window.location.reload(), 1500);
                    } else {
                        // Restore card state
                        if (addressCard) {
                            addressCard.style.opacity = '1';
                            addressCard.style.pointerEvents = 'auto';
                        }
                        showAlert('Error: ' + (data.message || 'Failed to delete address'), 'danger');
                    }
                })
                .catch(error => {
                    console.error('Delete error details:', error);
                    // Restore card state
                    if (addressCard) {
                        addressCard.style.opacity = '1';
                        addressCard.style.pointerEvents = 'auto';
                    }
                    showAlert('Error deleting address: ' + error.message, 'danger');
                });
            }
        </script>
    @endpush
@endsection
