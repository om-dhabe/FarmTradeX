@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <!-- Alert Container -->
            <div id="alertContainer" class="mb-4"></div>
            
            <!-- Payment Header -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h1 class="text-2xl font-bold text-gray-800 mb-4">Complete Your Payment</h1>

                <!-- PO Details -->
                <div class="border-t border-gray-200 pt-4">
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <p class="text-sm text-gray-600">PO Number</p>
                            <p class="font-semibold">{{ $provisionalPo->po_number }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">PO Date</p>
                            <p class="font-semibold">{{ $provisionalPo->created_at->format('d M, Y') }}</p>
                        </div>
                    </div>

                    <div class="bg-blue-50 rounded-lg p-4 mb-4">
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-semibold text-gray-700">Total Amount:</span>
                            <span class="text-2xl font-bold text-blue-600">₹{{ number_format($amount, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Options -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Choose Payment Method</h2>

                <!-- Online Payment -->
                <div class="border-2 border-blue-500 rounded-lg p-6 mb-4">
                    <div class="flex items-center mb-4">
                        <svg class="w-6 h-6 text-blue-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z">
                            </path>
                        </svg>
                        <h3 class="text-lg font-semibold">Pay Online (Recommended)</h3>
                    </div>

                    <p class="text-gray-600 mb-4">Pay securely using UPI, Credit/Debit Card, Net Banking, or Wallet</p>

                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">UPI</span>
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">Credit Card</span>
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">Debit Card</span>
                        <span class="px-3 py-1 bg-purple-100 text-purple-800 rounded-full text-sm">Net Banking</span>
                        <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm">Wallets</span>
                    </div>

                    <button type="button" id="rzp-button"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition duration-150">
                        Pay ₹{{ number_format($amount, 2) }} Now
                    </button>
                </div>

                <!-- OR Divider -->
                <div class="flex items-center my-6">
                    <div class="flex-grow border-t border-gray-300"></div>
                    <span class="px-4 text-gray-500 font-semibold">OR</span>
                    <div class="flex-grow border-t border-gray-300"></div>
                </div>

                <!-- Offline Payment -->
                <div class="border-2 border-gray-300 rounded-lg p-6">
                    <div class="flex items-center mb-4">
                        <svg class="w-6 h-6 text-gray-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                        <h3 class="text-lg font-semibold">Pay Offline (Bank Transfer)</h3>
                    </div>

                    <p class="text-gray-600 mb-4">Make a bank transfer and upload payment proof for verification</p>

                    <a href="{{ route('payment.offline', $provisionalPo->id) }}"
                        class="block w-full text-center bg-gray-600 hover:bg-gray-700 text-white font-bold py-3 px-6 rounded-lg transition duration-150">
                        Choose Offline Payment
                    </a>

                    <p class="text-xs text-gray-500 mt-2">
                        Note: Your order will be processed after admin verification (1-2 business days)
                    </p>
                </div>
            </div>

            <!-- Security Badge -->
            <div class="text-center text-sm text-gray-600">
                <div class="flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <span>Secure Payment Gateway • Your payment information is encrypted and secure</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Razorpay Checkout Script -->
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        document.getElementById('rzp-button').onclick = function(e) {
            e.preventDefault();

            var options = {
                "key": "{{ $razorpayKeyId }}", // Razorpay Key ID
                "amount": "{{ $amount * 100 }}", // Amount in paise
                "currency": "INR",
                "name": "FarmTradeX",
                "description": "Order Payment - PO#{{ $provisionalPo->po_number }}",
                "order_id": "{{ $razorpayOrderId }}", // Razorpay Order ID
                "handler": function(response) {
                    // Payment successful - redirect to callback
                    var callbackUrl = "{{ route('payment.callback') }}" +
                        "?razorpay_order_id=" + response.razorpay_order_id +
                        "&razorpay_payment_id=" + response.razorpay_payment_id +
                        "&razorpay_signature=" + response.razorpay_signature;

                    window.location.href = callbackUrl;
                },
                "prefill": {
                    "name": "{{ Auth::guard('trader')->user()->company_name ?? Auth::guard('trader')->user()->name }}",
                    "email": "{{ Auth::guard('trader')->user()->email }}",
                    "contact": "{{ Auth::guard('trader')->user()->phone }}"
                },
                "notes": {
                    "provisional_po_id": "{{ $provisionalPo->id }}",
                    "po_number": "{{ $provisionalPo->po_number }}"
                },
                "theme": {
                    "color": "#3B82F6"
                },
                "modal": {
                    "ondismiss": function() {
                        // User closed the payment modal
                        console.log('Payment cancelled by user');
                    }
                }
            };

            var rzp1 = new Razorpay(options);
            rzp1.on('payment.failed', function(response) {
                // Payment failed
                showAlert('Payment failed: ' + response.error.description, 'danger');
                setTimeout(() => {
                    window.location.href = "{{ route('payment.failed', $transaction->id) }}";
                }, 2000);
            });

            rzp1.open();
        }
        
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
            alertContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            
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
    </script>
@endsection
