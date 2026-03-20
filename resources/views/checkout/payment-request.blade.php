@extends('layouts.app')

@section('title', 'Payment Request - Provisional PO #' . $provisionalPO->po_number)

@section('content')
    <div class="container my-5">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-primary-custom"><i
                            class="bi bi-house-door me-1"></i>Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('trader.provisional-pos.index') }}"
                        class="text-primary-custom">My POs</a></li>
                <li class="breadcrumb-item"><a href="{{ route('trader.provisional-pos.show', $provisionalPO->id) }}"
                        class="text-primary-custom">PO #{{ $provisionalPO->po_number }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Payment Request</li>
            </ol>
        </nav>

        <!-- Alert Container -->
        <div id="alertContainer" class="mb-4"></div>
        
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex align-items-center mb-3">
                    @if ($company->logo_url)
                        <img src="{{ $company->logo_url }}" alt="{{ $company->company_name }}" class="me-3"
                            style="max-height: 60px;">
                    @endif
                    <div>
                        <h1 class="display-6 fw-bold text-primary-custom mb-0">Payment Request</h1>
                        <p class="text-muted mb-0">{{ $company->company_name }}</p>
                    </div>
                </div>
                <div class="alert alert-success" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <strong>Congratulations!</strong> Your Purchase Order #{{ $provisionalPO->po_number }} has been approved
                    by the admin. Please complete the payment to confirm your order.
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Order Summary -->
            <div class="col-lg-8">
                <!-- PO Summary Card -->
                <div class="card hover-shadow transition-all border-0 shadow-sm mb-4">
                    <div class="card-header bg-primary-custom text-white py-3">
                        <h5 class="mb-0">
                            <i class="bi bi-file-earmark-text me-2"></i>Purchase Order Summary
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p class="text-muted mb-1">PO Number</p>
                                <p class="fw-bold mb-0">{{ $provisionalPO->po_number }}</p>
                            </div>
                            <div class="col-md-6">
                                <p class="text-muted mb-1">PO Date</p>
                                <p class="fw-bold mb-0">{{ $provisionalPO->po_date->format('d M, Y') }}</p>
                            </div>
                        </div>

                        <!-- Items by Trader -->
                        @foreach ($itemsByTrader as $traderId => $traderItems)
                            <div class="border-top pt-3 mt-3">
                                <h6 class="text-primary-custom mb-3">
                                    <i class="bi bi-shop me-2"></i>Verified Seller
                                </h6>
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Product</th>
                                                <th class="text-center">Qty</th>
                                                <th class="text-end">Unit Price</th>
                                                <th class="text-end">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($traderItems['items'] as $item)
                                                <tr>
                                                    <td>
                                                        <div class="fw-medium">{{ $item->product_name }}</div>
                                                        <small
                                                            class="text-muted">{{ $item->inventory_display_name }}</small>
                                                    </td>
                                                    <td class="text-center">{{ $item->quantity }}</td>
                                                    <td class="text-end">₹{{ number_format($item->unit_price, 2) }}</td>
                                                    <td class="text-end fw-medium">₹{{ number_format($item->total, 2) }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endforeach

                        <!-- Totals Section -->
                        <div class="border-top pt-3 mt-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <span class="fw-medium">₹{{ number_format($provisionalPO->subtotal, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Tax (GST):</span>
                                <span class="fw-medium">₹{{ number_format($provisionalPO->tax_amount, 2) }}</span>
                            </div>
                            <!-- Commission Breakdown REMOVED for Buyer Privacy -->

                    </div>
                </div>

                <!-- Payment Submission Form -->
                <div class="card hover-shadow transition-all border-0 shadow-sm mb-4">
                    <div class="card-header bg-success text-white py-3">
                        <h5 class="mb-0">
                            <i class="bi bi-credit-card me-2"></i>Submit Payment Proof
                        </h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('checkout.provisional-po.submit-payment', $provisionalPO->id) }}"
                            method="POST" enctype="multipart/form-data" id="paymentForm">
                            @csrf

                            <div class="alert alert-info">
                                <i class="bi bi-info-circle me-2"></i>
                                Please transfer the amount to our bank account and upload the payment proof below.
                            </div>

                            <div class="row">
                                <!-- Payment Mode -->
                                <div class="col-md-6 mb-3">
                                    <label for="payment_mode" class="form-label">Payment Mode <span
                                            class="text-danger">*</span></label>
                                    <select name="payment_mode" id="payment_mode"
                                        class="form-select @error('payment_mode') is-invalid @enderror" required>
                                        <option value="">-- Select Payment Mode --</option>
                                        <option value="bank_transfer"
                                            {{ old('payment_mode') == 'bank_transfer' ? 'selected' : '' }}>
                                            Bank Transfer</option>
                                        <option value="neft" {{ old('payment_mode') == 'neft' ? 'selected' : '' }}>NEFT
                                        </option>
                                        <option value="rtgs" {{ old('payment_mode') == 'rtgs' ? 'selected' : '' }}>RTGS
                                        </option>
                                        <option value="imps" {{ old('payment_mode') == 'imps' ? 'selected' : '' }}>IMPS
                                        </option>
                                        <option value="upi" {{ old('payment_mode') == 'upi' ? 'selected' : '' }}>UPI
                                        </option>
                                        <option value="cheque" {{ old('payment_mode') == 'cheque' ? 'selected' : '' }}>
                                            Cheque
                                        </option>
                                        <option value="demand_draft"
                                            {{ old('payment_mode') == 'demand_draft' ? 'selected' : '' }}>
                                            Demand Draft</option>
                                    </select>
                                    @error('payment_mode')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Reference Number -->
                                <div class="col-md-6 mb-3">
                                    <label for="reference_number" class="form-label">Transaction/Reference Number <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="reference_number" id="reference_number"
                                        class="form-control @error('reference_number') is-invalid @enderror"
                                        value="{{ old('reference_number') }}" placeholder="UTR/Transaction ID" required>
                                    @error('reference_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Paid Amount -->
                                <div class="col-md-6 mb-3">
                                    <label for="paid_amount" class="form-label">Paid Amount (₹) <span
                                            class="text-danger">*</span></label>
                                    <input type="number" name="paid_amount" id="paid_amount"
                                        class="form-control @error('paid_amount') is-invalid @enderror"
                                        value="{{ old('paid_amount', number_format($netPayable, 2, '.', '')) }}"
                                        step="0.01" min="0" required>
                                    @error('paid_amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Payment Date -->
                                <div class="col-md-6 mb-3">
                                    <label for="receipt_date" class="form-label">Payment Date <span
                                            class="text-danger">*</span></label>
                                    <input type="date" name="receipt_date" id="receipt_date"
                                        class="form-control @error('receipt_date') is-invalid @enderror"
                                        value="{{ old('receipt_date', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}"
                                        required>
                                    @error('receipt_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Bank Name (Optional) -->
                                <div class="col-md-6 mb-3">
                                    <label for="bank_name" class="form-label">Your Bank Name</label>
                                    <input type="text" name="bank_name" id="bank_name"
                                        class="form-control @error('bank_name') is-invalid @enderror"
                                        value="{{ old('bank_name') }}" placeholder="e.g., HDFC Bank">
                                    @error('bank_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Instrument Date (for Cheque/DD) -->
                                <div class="col-md-6 mb-3" id="instrument_date_wrapper" style="display: none;">
                                    <label for="instrument_date" class="form-label">Cheque/DD Date <span
                                            class="text-danger">*</span></label>
                                    <input type="date" name="instrument_date" id="instrument_date"
                                        class="form-control @error('instrument_date') is-invalid @enderror"
                                        value="{{ old('instrument_date') }}">
                                    @error('instrument_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Payment Proof Upload -->
                                <div class="col-12 mb-3">
                                    <label for="payment_proof" class="form-label">Upload Payment Proof <span
                                            class="text-danger">*</span></label>
                                    <input type="file" name="payment_proof" id="payment_proof"
                                        class="form-control @error('payment_proof') is-invalid @enderror"
                                        accept="image/jpeg,image/png,image/jpg,application/pdf" required>
                                    <small class="text-muted">Accepted formats: JPG, PNG, PDF (Max 5MB)</small>
                                    @error('payment_proof')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Remarks -->
                                <div class="col-12 mb-3">
                                    <label for="remarks" class="form-label">Remarks (Optional)</label>
                                    <textarea name="remarks" id="remarks" class="form-control @error('remarks') is-invalid @enderror" rows="3"
                                        placeholder="Any additional notes...">{{ old('remarks') }}</textarea>
                                    @error('remarks')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="bi bi-send me-2"></i>Submit Payment Proof
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Company Bank Details Sidebar -->
            <div class="col-lg-4">
                <!-- Bank Details Card -->
                <div class="card hover-shadow transition-all border-0 shadow-sm mb-4 sticky-top" style="top: 20px;">
                    <div class="card-header bg-info text-white py-3">
                        <h5 class="mb-0">
                            <i class="bi bi-bank me-2"></i>Bank Details
                        </h5>
                    </div>
                    <div class="card-body">
                        @if ($company->hasBankDetails())
                            <div class="mb-3">
                                <p class="text-muted mb-1 small">Bank Name</p>
                                <p class="fw-bold mb-0">{{ $company->bank_name }}</p>
                            </div>

                            @if ($company->account_holder_name)
                                <div class="mb-3">
                                    <p class="text-muted mb-1 small">Account Holder Name</p>
                                    <p class="fw-bold mb-0">{{ $company->account_holder_name }}</p>
                                </div>
                            @endif

                            <div class="mb-3">
                                <p class="text-muted mb-1 small">Account Number</p>
                                <div class="d-flex align-items-center">
                                    <p class="fw-bold mb-0 font-monospace">{{ $company->account_number }}</p>
                                    <button type="button" class="btn btn-sm btn-link"
                                        onclick="copyToClipboard('{{ $company->account_number }}', 'Account Number')">
                                        <i class="bi bi-clipboard"></i>
                                    </button>
                                </div>
                            </div>

                            @if ($company->ifsc_code)
                                <div class="mb-3">
                                    <p class="text-muted mb-1 small">IFSC Code</p>
                                    <div class="d-flex align-items-center">
                                        <p class="fw-bold mb-0 font-monospace">{{ $company->ifsc_code }}</p>
                                        <button type="button" class="btn btn-sm btn-link"
                                            onclick="copyToClipboard('{{ $company->ifsc_code }}', 'IFSC Code')">
                                            <i class="bi bi-clipboard"></i>
                                        </button>
                                    </div>
                                </div>
                            @endif

                            @if ($company->branch_name)
                                <div class="mb-3">
                                    <p class="text-muted mb-1 small">Branch</p>
                                    <p class="fw-bold mb-0">{{ $company->branch_name }}</p>
                                </div>
                            @endif

                            @if ($company->branch_address)
                                <div class="mb-3">
                                    <p class="text-muted mb-1 small">Branch Address</p>
                                    <p class="mb-0 small">{{ $company->branch_address }}</p>
                                </div>
                            @endif

                            @if ($company->upi_id)
                                <div class="mb-3 border-top pt-3">
                                    <p class="text-muted mb-1 small">UPI ID</p>
                                    <div class="d-flex align-items-center">
                                        <p class="fw-bold mb-0 font-monospace">{{ $company->upi_id }}</p>
                                        <button type="button" class="btn btn-sm btn-link"
                                            onclick="copyToClipboard('{{ $company->upi_id }}', 'UPI ID')">
                                            <i class="bi bi-clipboard"></i>
                                        </button>
                                    </div>
                                </div>
                            @endif

                            @if ($company->qr_code_url)
                                <div class="text-center border-top pt-3">
                                    <p class="text-muted mb-2 small">Scan QR Code to Pay</p>
                                    <img src="{{ $company->qr_code_url }}" alt="Payment QR Code" class="img-fluid"
                                        style="max-width: 200px;">
                                </div>
                            @endif
                        @else
                            <div class="alert alert-warning mb-0">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                Bank details are not available. Please contact admin.
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Help Card -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="text-primary-custom mb-3">
                            <i class="bi bi-question-circle me-2"></i>Need Help?
                        </h6>
                        <p class="small text-muted mb-2">If you have any questions about the payment, please contact us:
                        </p>
                        @if ($company->support_email)
                            <p class="small mb-1">
                                <i class="bi bi-envelope me-1"></i>
                                <a href="mailto:{{ $company->support_email }}">{{ $company->support_email }}</a>
                            </p>
                        @endif
                        @if ($company->mobile)
                            <p class="small mb-1">
                                <i class="bi bi-telephone me-1"></i>
                                <a href="tel:{{ $company->mobile }}">{{ $company->mobile }}</a>
                            </p>
                        @endif
                        @if ($company->toll_free)
                            <p class="small mb-0">
                                <i class="bi bi-phone me-1"></i>
                                <a href="tel:{{ $company->toll_free }}">{{ $company->toll_free }}</a> (Toll Free)
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Commission breakdown toggle function - Simple display toggle
            function toggleCommissionBreakdown() {
                const breakdown = document.getElementById('commissionBreakdown');
                const icon = document.getElementById('toggleIcon');
                const text = document.getElementById('toggleText');
                
                if (breakdown.style.display === 'none') {
                    // Show the table
                    breakdown.style.display = 'block';
                    icon.className = 'bi bi-chevron-up me-1';
                    text.textContent = 'Hide Commission Breakdown';
                } else {
                    // Hide the table
                    breakdown.style.display = 'none';
                    icon.className = 'bi bi-chevron-down me-1';
                    text.textContent = 'View Commission Breakdown';
                }
            }

            // Show/hide instrument date field based on payment mode
            document.getElementById('payment_mode').addEventListener('change', function() {
                const instrumentDateWrapper = document.getElementById('instrument_date_wrapper');
                const instrumentDateInput = document.getElementById('instrument_date');

                if (this.value === 'cheque' || this.value === 'demand_draft') {
                    instrumentDateWrapper.style.display = 'block';
                    instrumentDateInput.required = true;
                } else {
                    instrumentDateWrapper.style.display = 'none';
                    instrumentDateInput.required = false;
                    instrumentDateInput.value = '';
                }
            });

            // Copy to clipboard function
            function copyToClipboard(text, label) {
                navigator.clipboard.writeText(text).then(function() {
                    // Show toast/alert
                    const toast = document.createElement('div');
                    toast.className = 'position-fixed bottom-0 end-0 p-3';
                    toast.style.zIndex = '9999';
                    toast.innerHTML = `
                <div class="toast show" role="alert">
                    <div class="toast-header bg-success text-white">
                        <i class="bi bi-check-circle me-2"></i>
                        <strong class="me-auto">Copied!</strong>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                    </div>
                    <div class="toast-body">
                        ${label} copied to clipboard
                    </div>
                </div>
            `;
                    document.body.appendChild(toast);

                    setTimeout(() => {
                        toast.remove();
                    }, 3000);
                }).catch(function(err) {
                    showAlert('Failed to copy: ' + err, 'danger');
                });
            }
            
            // Bootstrap Alert Helper Function
            function showAlert(message, type = 'info') {
                const alertContainer = document.getElementById('alertContainer');
                if (!alertContainer) return;
                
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

            // Form validation
            document.getElementById('paymentForm').addEventListener('submit', function(e) {
                const paidAmount = parseFloat(document.getElementById('paid_amount').value);
                const netPayable = {{ $netPayable }};

                if (paidAmount < netPayable) {
                    if (!confirm(
                            `The paid amount (₹${paidAmount.toFixed(2)}) is less than the net payable amount (₹${netPayable.toFixed(2)}). Are you sure you want to continue?`
                            )) {
                        e.preventDefault();
                    }
                }
            });
        </script>
    @endpush
@endsection
