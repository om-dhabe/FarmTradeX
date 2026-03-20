@extends('trader.layouts.app')

@section('title', 'Checkout - Subscription')

@section('content')
    <div class="container-fluid py-4">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Subscription Checkout</h2>
                <p class="text-muted mb-0">Complete your subscription purchase</p>
            </div>
            <div>
                <a href="{{ route('trader.subscriptions.plans') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Back to Plans
                </a>
            </div>
        </div>

        <div class="row">
            <!-- Checkout Form -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-credit-card me-2"></i>Payment Details
                        </h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('trader.subscriptions.purchase', $plan->id) }}" method="POST">
                            @csrf

                            <!-- Payment Method -->
                            <div class="mb-4">
                                <label class="form-label">Payment Method <span class="text-danger">*</span></label>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div
                                            class="form-check card p-3 {{ old('payment_method') == 'online' || !old('payment_method') ? 'border-primary' : '' }}">
                                            <input class="form-check-input" type="radio" name="payment_method"
                                                id="online" value="online"
                                                {{ old('payment_method') == 'online' || !old('payment_method') ? 'checked' : '' }}>
                                            <label class="form-check-label w-100" for="online">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-globe fa-2x text-primary me-3"></i>
                                                    <div>
                                                        <strong>Online Payment</strong>
                                                        <p class="mb-0 small text-muted">Pay now via payment gateway</p>
                                                    </div>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div
                                            class="form-check card p-3 {{ old('payment_method') == 'offline' ? 'border-primary' : '' }}">
                                            <input class="form-check-input" type="radio" name="payment_method"
                                                id="offline" value="offline"
                                                {{ old('payment_method') == 'offline' ? 'checked' : '' }}>
                                            <label class="form-check-label w-100" for="offline">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-university fa-2x text-success me-3"></i>
                                                    <div>
                                                        <strong>Offline Payment</strong>
                                                        <p class="mb-0 small text-muted">Bank transfer/Cash</p>
                                                    </div>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                @error('payment_method')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Payment Reference (for offline) -->
                            <div id="offlinePaymentFields" class="mb-4"
                                style="display: {{ old('payment_method') == 'offline' ? 'block' : 'none' }}">
                                <div class="alert alert-info">
                                    <h6><i class="fas fa-info-circle me-2"></i>Bank Details for Payment</h6>
                                    <p class="mb-1"><strong>Account Name:</strong> FarmTradeX Platform</p>
                                    <p class="mb-1"><strong>Account Number:</strong> 1234567890</p>
                                    <p class="mb-1"><strong>IFSC Code:</strong> HDFC0001234</p>
                                    <p class="mb-0"><strong>Bank:</strong> HDFC Bank</p>
                                </div>

                                <label for="payment_reference" class="form-label">Payment Reference/Transaction ID <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('payment_reference') is-invalid @enderror"
                                    id="payment_reference" name="payment_reference"
                                    placeholder="Enter transaction ID or reference number"
                                    value="{{ old('payment_reference') }}">
                                @error('payment_reference')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">
                                    Enter the transaction reference after making the payment. Admin will verify and activate
                                    your subscription.
                                </small>
                            </div>

                            <!-- Terms & Conditions -->
                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="terms" required>
                                    <label class="form-check-label" for="terms">
                                        I agree to the <a href="#" target="_blank">Terms & Conditions</a> and <a
                                            href="#" target="_blank">Privacy Policy</a>
                                    </label>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-lock me-2"></i>Complete Purchase
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Security Notice -->
                <div class="alert alert-success mt-3">
                    <i class="fas fa-shield-alt me-2"></i>
                    Your payment information is secure and encrypted.
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-receipt me-2"></i>Order Summary
                        </h5>
                    </div>
                    <div class="card-body">
                        <h4 class="mb-3">{{ $plan->name }}</h4>

                        @if ($plan->description)
                            <p class="text-muted">{{ $plan->description }}</p>
                        @endif

                        <hr>

                        <!-- Features -->
                        @if ($plan->features && count($plan->features) > 0)
                            <h6 class="mb-3">Includes:</h6>
                            <ul class="list-unstyled mb-3">
                                @foreach ($plan->features as $feature)
                                    <li class="mb-2">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        {{ $feature }}
                                    </li>
                                @endforeach
                            </ul>
                            <hr>
                        @endif

                        <!-- Pricing -->
                        <div class="mb-2 d-flex justify-content-between">
                            <span>Plan Price:</span>
                            <strong>₹{{ number_format($plan->price, 2) }}</strong>
                        </div>
                        <div class="mb-2 d-flex justify-content-between">
                            <span>Duration:</span>
                            <strong>{{ $plan->duration_days }} days</strong>
                        </div>
                        <div class="mb-2 d-flex justify-content-between">
                            <span>Valid From:</span>
                            <strong>{{ now()->format('d M Y') }}</strong>
                        </div>
                        <div class="mb-3 d-flex justify-content-between">
                            <span>Valid Until:</span>
                            <strong>{{ now()->addDays($plan->duration_days)->format('d M Y') }}</strong>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Total Amount:</h5>
                            <h4 class="mb-0 text-primary">₹{{ number_format($plan->price, 2) }}</h4>
                        </div>
                    </div>
                </div>

                <!-- Support -->
                <div class="card mt-3">
                    <div class="card-body text-center">
                        <i class="fas fa-headset fa-2x text-primary mb-2"></i>
                        <h6>Need Help?</h6>
                        <p class="text-muted small mb-2">Contact our support team</p>
                        <a href="#" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-envelope me-1"></i>Contact Support
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if (session('error'))
        <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
            <div class="toast show" role="alert">
                <div class="toast-header bg-danger text-white">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong class="me-auto">Error</strong>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                </div>
                <div class="toast-body">{{ session('error') }}</div>
            </div>
        </div>
    @endif

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const onlineRadio = document.getElementById('online');
                const offlineRadio = document.getElementById('offline');
                const offlineFields = document.getElementById('offlinePaymentFields');
                const paymentReferenceInput = document.getElementById('payment_reference');

                function toggleOfflineFields() {
                    if (offlineRadio.checked) {
                        offlineFields.style.display = 'block';
                        paymentReferenceInput.required = true;
                    } else {
                        offlineFields.style.display = 'none';
                        paymentReferenceInput.required = false;
                    }
                }

                onlineRadio.addEventListener('change', toggleOfflineFields);
                offlineRadio.addEventListener('change', toggleOfflineFields);
            });
        </script>
    @endpush
@endsection
