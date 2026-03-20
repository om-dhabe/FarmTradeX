@extends('layouts.app')

@section('title', 'Register - FarmTradeX')
@section('description', 'Create your FarmTradeX account to start trading agricultural commodities with verified
traders.')

@push('styles')
<style>
    .register-container {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        padding: 2rem 0;
    }

    .register-card {
        background: white;
        border-radius: 1rem;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        max-width: 1200px;
        width: 100%;
    }

    .register-header {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        color: white;
        padding: 2rem;
        text-align: center;
    }

    .register-content {
        padding: 3rem;
    }

    .step-indicator {
        display: flex;
        justify-content: center;
        margin-bottom: 2rem;
    }

    .step {
        display: flex;
        align-items: center;
        margin: 0 1rem;
    }

    .step-number {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #e5e7eb;
        color: #6b7280;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        margin-right: 0.5rem;
    }

    .step.active .step-number {
        background: var(--primary-color);
        color: white;
    }

    .step.completed .step-number {
        background: var(--success-color);
        color: white;
    }

    .step-connector {
        width: 60px;
        height: 2px;
        background: #e5e7eb;
        margin: 0 1rem;
    }

    .step.completed+.step .step-connector {
        background: var(--success-color);
    }

    .form-section {
        display: none;
    }

    .form-section.active {
        display: block;
    }

    .section-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 1.5rem;
        text-align: center;
    }

    .form-control {
        border: 2px solid #e5e7eb;
        border-radius: 0.5rem;
        padding: 0.75rem 1rem;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(34, 197, 94, 0.25);
    }

    .form-label {
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.5rem;
    }

    .required::after {
        content: " *";
        color: #ef4444;
    }

    .btn-next,
    .btn-prev {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        border: none;
        border-radius: 0.5rem;
        padding: 0.75rem 2rem;
        font-weight: 600;
        transition: all 0.3s ease;
        color: white;
    }

    .btn-prev {
        background: #6b7280;
    }

    .btn-next:hover,
    .btn-prev:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    }

    .user-type-card {
        border: 2px solid #e5e7eb;
        border-radius: 0.75rem;
        padding: 1.5rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        height: 100%;
    }

    .user-type-card:hover {
        border-color: var(--primary-color);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(34, 197, 94, 0.2);
    }

    .user-type-card.selected {
        border-color: var(--primary-color);
        background: rgba(34, 197, 94, 0.05);
    }

    .user-type-icon {
        width: 60px;
        height: 60px;
        background: var(--primary-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 1.5rem;
        color: white;
    }

    .verification-notice {
        background: #fef3c7;
        border: 1px solid #f59e0b;
        border-radius: 0.5rem;
        padding: 1rem;
        margin-bottom: 1.5rem;
    }

    .upload-area {
        border: 2px dashed #d1d5db;
        border-radius: 0.5rem;
        padding: 2rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .upload-area:hover {
        border-color: var(--primary-color);
        background: rgba(34, 197, 94, 0.05);
    }

    .preview-image {
        max-width: 150px;
        max-height: 150px;
        border-radius: 0.5rem;
        border: 2px solid #e5e7eb;
    }

    @media (max-width: 768px) {
        .register-content {
            padding: 2rem 1rem;
        }

        .step-indicator {
            flex-wrap: wrap;
        }

        .step-connector {
            display: none;
        }
    }
</style>
@endpush

@section('content')
<div class="register-container">
    <div class="container">
        <div class="register-card mx-auto">
            <!-- Header -->
            <div class="register-header">
                <h2 class="mb-3">Join FarmTradeX</h2>
                <p class="mb-0">Start your journey in agricultural commodity trading</p>
            </div>

            <!-- Content -->
            <div class="register-content">
                <!-- Step Indicator -->
                <div class="step-indicator">
                    <div class="step active" id="step-1">
                        <div class="step-number">1</div>
                        <span>Account Type</span>
                    </div>
                    <div class="step-connector"></div>
                    <div class="step" id="step-2">
                        <div class="step-number">2</div>
                        <span>Basic Info</span>
                    </div>
                    <div class="step-connector"></div>
                    <div class="step" id="step-3">
                        <div class="step-number">3</div>
                        <span>Contact Details</span>
                    </div>
                    <div class="step-connector"></div>
                    <div class="step" id="step-4">
                        <div class="step-number">4</div>
                        <span>Business Info</span>
                    </div>
                    <div class="step-connector"></div>
                    <div class="step" id="step-5">
                        <div class="step-number">5</div>
                        <span>Verification</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('register') }}" id="registrationForm"
                    enctype="multipart/form-data">
                    @csrf

                    <!-- Step 1: Account Type -->
                    <div class="form-section active" id="section-1">
                        <h3 class="section-title">Choose Your Account Type</h3>

                        <div class="row">
                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="user-type-card" data-type="buyer">
                                    <div class="user-type-icon">
                                        <i class="bi bi-person-check"></i>
                                    </div>
                                    <h5 class="fw-bold">Trade Buyer</h5>
                                    <p class="text-muted mb-3">Purchase agricultural commodities with minimal
                                        formalities. Mobile & WhatsApp verification required.</p>
                                    <div class="d-flex justify-content-center gap-2">
                                        <span class="badge bg-success">Quick Setup</span>
                                        <span class="badge bg-info">Mobile Verification</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="user-type-card" data-type="supplier">
                                    <div class="user-type-icon">
                                        <i class="bi bi-shop"></i>
                                    </div>
                                    <h5 class="fw-bold">Supplier</h5>
                                    <p class="text-muted mb-3">Sell agricultural products. Basic verification and
                                        business documents required.</p>
                                    <div class="d-flex justify-content-center gap-2">
                                        <span class="badge bg-warning">Standard Setup</span>
                                        <span class="badge bg-primary">Document Verification</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="user-type-card" data-type="trader">
                                    <div class="user-type-icon">
                                        <i class="bi bi-arrow-left-right"></i>
                                    </div>
                                    <h5 class="fw-bold">Registered Trader</h5>
                                    <p class="text-muted mb-3">Full trading access with GST & PAN compliance. Complete
                                        business verification required.</p>
                                    <div class="d-flex justify-content-center gap-2">
                                        <span class="badge bg-danger">Complete Setup</span>
                                        <span class="badge bg-secondary">GST Required</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <input type="hidden" name="user_type" id="user_type" value="">

                        <div class="text-center mt-4">
                            <button type="button" class="btn btn-next" onclick="nextStep()" disabled id="next-btn-1">
                                Continue <i class="bi bi-arrow-right ms-2"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Step 2: Basic Information -->
                    <div class="form-section" id="section-2">
                        <h3 class="section-title">Basic Information</h3>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="first_name" class="form-label required">First Name</label>
                                <input type="text" class="form-control @error('first_name') is-invalid @enderror"
                                    id="first_name" name="first_name" value="{{ old('first_name') }}"
                                    placeholder="Enter your first name" required>
                                @error('first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="middle_name" class="form-label">Middle Name</label>
                                <input type="text" class="form-control @error('middle_name') is-invalid @enderror"
                                    id="middle_name" name="middle_name" value="{{ old('middle_name') }}"
                                    placeholder="Enter your middle name">
                                @error('middle_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="last_name" class="form-label required">Last Name</label>
                                <input type="text" class="form-control @error('last_name') is-invalid @enderror"
                                    id="last_name" name="last_name" value="{{ old('last_name') }}"
                                    placeholder="Enter your last name" required>
                                @error('last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label required">Email Address</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                                    name="email" value="{{ old('email') }}" placeholder="Enter your email address"
                                    required>
                                @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">This email will be used for account verification</small>
                            </div>


                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label required">Password</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                    id="password" name="password" placeholder="Create a strong password" required>
                                @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">At least 8 characters with letters, numbers, and
                                    symbols</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="password_confirmation" class="form-label required">Confirm Password</label>
                                <input type="password" class="form-control" id="password_confirmation"
                                    name="password_confirmation" placeholder="Confirm your password" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <button type="button" class="btn btn-prev" onclick="prevStep()">
                                <i class="bi bi-arrow-left me-2"></i> Back
                            </button>
                            <button type="button" class="btn btn-next" onclick="nextStep()">
                                Continue <i class="bi bi-arrow-right ms-2"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Step 3: Contact Details -->
                    <div class="form-section" id="section-3">
                        <h3 class="section-title">Contact Details</h3>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="mobile_no" class="form-label required">Mobile Number</label>
                                <div class="input-group">
                                    <select class="form-select" name="mobile_no_cc" id="mobile_no_cc"
                                        style="max-width: 120px;">
                                        <option value="+91">+91 (India)</option>
                                        <option value="+1">+1 (USA)</option>
                                        <option value="+44">+44 (UK)</option>
                                        <option value="+971">+971 (UAE)</option>
                                    </select>
                                    <input type="tel" class="form-control @error('mobile_no') is-invalid @enderror"
                                        id="mobile_no" name="mobile_no" value="{{ old('mobile_no') }}"
                                        placeholder="Enter 10-digit mobile number" required>
                                </div>
                                @error('mobile_no')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="whatsapp_no" class="form-label required">WhatsApp Number</label>
                                <div class="input-group">
                                    <select class="form-select" name="whatsapp_no_cc" id="whatsapp_no_cc"
                                        style="max-width: 120px;">
                                        <option value="+91">+91 (India)</option>
                                        <option value="+1">+1 (USA)</option>
                                        <option value="+44">+44 (UK)</option>
                                        <option value="+971">+971 (UAE)</option>
                                    </select>
                                    <input type="tel" class="form-control @error('whatsapp_no') is-invalid @enderror"
                                        id="whatsapp_no" name="whatsapp_no" value="{{ old('whatsapp_no') }}"
                                        placeholder="Enter WhatsApp number" required>
                                </div>
                                @error('whatsapp_no')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" id="same_as_mobile"
                                        onchange="copyMobileToWhatsApp()">
                                    <label class="form-check-label" for="same_as_mobile">
                                        Same as mobile number
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="address_line_1" class="form-label required">Address Line 1</label>
                                <textarea class="form-control @error('address_line_1') is-invalid @enderror"
                                    id="address_line_1" name="address_line_1" rows="2"
                                    placeholder="Enter your address">{{ old('address_line_1') }}</textarea>
                                @error('address_line_1')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="address_line_2" class="form-label">Address Line 2</label>
                                <textarea class="form-control @error('address_line_2') is-invalid @enderror"
                                    id="address_line_2" name="address_line_2" rows="2"
                                    placeholder="Additional address details">{{ old('address_line_2') }}</textarea>
                                @error('address_line_2')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label for="zip_code" class="form-label required">PIN Code</label>
                                <input type="text" class="form-control @error('zip_code') is-invalid @enderror"
                                    id="zip_code" name="zip_code" value="{{ old('zip_code') }}"
                                    placeholder="6-digit PIN" maxlength="6" required>
                                @error('zip_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3 mb-3">
                                <label for="city" class="form-label required">City</label>
                                <input type="text" class="form-control @error('city') is-invalid @enderror" id="city"
                                    name="city" value="{{ old('city') }}" placeholder="Enter city" required>
                                @error('city')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3 mb-3">
                                <label for="state" class="form-label required">State</label>
                                <select class="form-control @error('state') is-invalid @enderror" id="state"
                                    name="state" required>
                                    <option value="">Select State</option>
                                    <option value="Maharashtra">Maharashtra</option>
                                    <option value="Karnataka">Karnataka</option>
                                    <option value="Tamil Nadu">Tamil Nadu</option>
                                    <option value="Gujarat">Gujarat</option>
                                    <option value="Rajasthan">Rajasthan</option>
                                    <option value="Uttar Pradesh">Uttar Pradesh</option>
                                    <option value="West Bengal">West Bengal</option>
                                    <!-- Add more states as needed -->
                                </select>
                                @error('state')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3 mb-3">
                                <label for="country" class="form-label required">Country</label>
                                <select class="form-control @error('country') is-invalid @enderror" id="country"
                                    name="country" required>
                                    <option value="India" selected>India</option>
                                    <option value="USA">USA</option>
                                    <option value="UK">UK</option>
                                    <option value="UAE">UAE</option>
                                </select>
                                @error('country')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <button type="button" class="btn btn-prev" onclick="prevStep()">
                                <i class="bi bi-arrow-left me-2"></i> Back
                            </button>
                            <button type="button" class="btn btn-next" onclick="nextStep()">
                                Continue <i class="bi bi-arrow-right ms-2"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Step 4: Business Information -->
                    <div class="form-section" id="section-4">
                        <h3 class="section-title">Business Information</h3>
                        <div id="business-fields-buyer" style="display: none;">
                            <div class="verification-notice">
                                <i class="bi bi-info-circle me-2"></i>
                                <strong>Buyer Account:</strong> Minimal business information required. You can upgrade
                                to trader account later.
                            </div>
                        </div>

                        <div id="business-fields-supplier">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="firm_name" class="form-label">Firm/Business Name</label>
                                    <input type="text" class="form-control @error('firm_name') is-invalid @enderror"
                                        id="firm_name" name="firm_name" value="{{ old('firm_name') }}"
                                        placeholder="Enter business name">
                                    @error('firm_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="business_constitution" class="form-label">Business Constitution</label>
                                    <select class="form-control @error('business_constitution') is-invalid @enderror"
                                        id="business_constitution" name="business_constitution">
                                        <option value="">Select Constitution</option>
                                        <option value="1" {{ old('business_constitution') == '1' ? 'selected' : '' }}>Proprietor</option>
                                        <option value="2" {{ old('business_constitution') == '2' ? 'selected' : '' }}>Partnership</option>
                                        <option value="3" {{ old('business_constitution') == '3' ? 'selected' : '' }}>Co-operative</option>
                                        <option value="4" {{ old('business_constitution') == '4' ? 'selected' : '' }}>Farmer Cluster</option>
                                        <option value="5" {{ old('business_constitution') == '5' ? 'selected' : '' }}>Private Ltd. Co.</option>
                                        <option value="6" {{ old('business_constitution') == '6' ? 'selected' : '' }}>Public Ltd. Co.</option>
                                        <option value="7" {{ old('business_constitution') == '7' ? 'selected' : '' }}>Limited Liability Company (LLC)</option>
                                        <option value="8" {{ old('business_constitution') == '8' ? 'selected' : '' }}>Single Person Company</option>
                                    </select>
                                    @error('business_constitution')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nature_of_business" class="form-label">Nature of Business</label>
                                    <select class="form-control @error('nature_of_business') is-invalid @enderror"
                                        id="nature_of_business" name="nature_of_business">
                                        <option value="">Select Nature</option>
                                        <option value="1" {{ old('nature_of_business') == '1' ? 'selected' : '' }}>Wholesale Trader</option>
                                        <option value="2" {{ old('nature_of_business') == '2' ? 'selected' : '' }}>Commodity Broker</option>
                                        <option value="3" {{ old('nature_of_business') == '3' ? 'selected' : '' }}>Mandi Broker</option>
                                        <option value="4" {{ old('nature_of_business') == '4' ? 'selected' : '' }}>Distributor</option>
                                        <option value="5" {{ old('nature_of_business') == '5' ? 'selected' : '' }}>Agency</option>
                                        <option value="6" {{ old('nature_of_business') == '6' ? 'selected' : '' }}>Exporter</option>
                                        <option value="7" {{ old('nature_of_business') == '7' ? 'selected' : '' }}>Importer</option>
                                        <option value="8" {{ old('nature_of_business') == '8' ? 'selected' : '' }}>Manufacturer</option>
                                        <option value="9" {{ old('nature_of_business') == '9' ? 'selected' : '' }}>Mill Owner</option>
                                        <option value="10" {{ old('nature_of_business') == '10' ? 'selected' : '' }}>Processor</option>
                                        <option value="11" {{ old('nature_of_business') == '11' ? 'selected' : '' }}>Representative</option>
                                        <option value="12" {{ old('nature_of_business') == '12' ? 'selected' : '' }}>Farmer Cluster</option>
                                    </select>
                                    @error('nature_of_business')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="pan_no" class="form-label">PAN Number</label>
                                    <input type="text" class="form-control @error('pan_no') is-invalid @enderror"
                                        id="pan_no" name="pan_no" value="{{ old('pan_no') }}"
                                        placeholder="Enter PAN number" maxlength="10"
                                        style="text-transform: uppercase;">
                                    @error('pan_no')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div id="gst-fields" class="row" style="display: none;">
                                <div class="col-md-12 mb-3">
                                    <label for="gst_no" class="form-label required">GST Number</label>
                                    <input type="text" class="form-control @error('gst_no') is-invalid @enderror"
                                        id="gst_no" name="gst_no" value="{{ old('gst_no') }}"
                                        placeholder="Enter 15-digit GST number" maxlength="15"
                                        style="text-transform: uppercase;">
                                    @error('gst_no')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <button type="button" class="btn btn-prev" onclick="prevStep()">
                                <i class="bi bi-arrow-left me-2"></i> Back
                            </button>
                            <button type="button" class="btn btn-next" onclick="nextStep()">
                                Continue <i class="bi bi-arrow-right ms-2"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Step 5: Document Upload & Verification -->
                    <div class="form-section" id="section-5">
                        <h3 class="section-title">Document Upload & Verification</h3>

                        <div class="verification-notice">
                            <i class="bi bi-shield-check me-2"></i>
                            <strong>Document Verification:</strong> Upload clear, readable documents for faster
                            approval.
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label required">Profile Picture</label>
                                <div class="upload-area" onclick="document.getElementById('profile_image').click()">
                                    <i class="bi bi-person-circle display-4 text-muted"></i>
                                    <p class="mt-2 mb-0">Click to upload profile picture</p>
                                    <small class="text-muted">JPG, PNG up to 2MB</small>
                                </div>
                                <input type="file" id="profile_image" name="profile_image" accept="image/*"
                                    style="display: none;" onchange="previewImage(this, 'profile-preview')">
                                <div id="profile-preview" class="mt-2"></div>
                                @error('profile_image')
                                <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-4" id="pan-upload" style="display: none;">
                                <label class="form-label required">PAN Card</label>
                                <div class="upload-area" onclick="document.getElementById('pan_attachment').click()">
                                    <i class="bi bi-credit-card display-4 text-muted"></i>
                                    <p class="mt-2 mb-0">Click to upload PAN card</p>
                                    <small class="text-muted">PDF, JPG, PNG up to 5MB</small>
                                </div>
                                <input type="file" id="pan_attachment" name="pan_attachment" accept="image/*,.pdf"
                                    style="display: none;" onchange="previewImage(this, 'pan-preview')">
                                <div id="pan-preview" class="mt-2"></div>
                                @error('pan_attachment')
                                <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row" id="gst-upload" style="display: none;">
                            <div class="col-md-6 mb-4">
                                <label class="form-label required">GST Certificate</label>
                                <div class="upload-area" onclick="document.getElementById('gst_attachment').click()">
                                    <i class="bi bi-file-earmark-text display-4 text-muted"></i>
                                    <p class="mt-2 mb-0">Click to upload GST certificate</p>
                                    <small class="text-muted">PDF, JPG, PNG up to 5MB</small>
                                </div>
                                <input type="file" id="gst_attachment" name="gst_attachment" accept="image/*,.pdf"
                                    style="display: none;" onchange="previewImage(this, 'gst-preview')">
                                <div id="gst-preview" class="mt-2"></div>
                                @error('gst_attachment')
                                <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="terms_accepted"
                                    name="terms_accepted" required>
                                <label class="form-check-label" for="terms_accepted">
                                    I agree to the <a href="#" target="_blank">Terms & Conditions</a> and
                                    <a href="#" target="_blank">Privacy Policy</a>
                                </label>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <button type="button" class="btn btn-prev" onclick="prevStep()">
                                <i class="bi bi-arrow-left me-2"></i> Back
                            </button>
                            <button type="submit" class="btn btn-next">
                                <i class="bi bi-check-circle me-2"></i> Create Account
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Already have account -->
                <div class="text-center mt-4">
                    <p class="mb-0">Already have an account?
                        <a href="{{ route('login') }}" class="text-decoration-none fw-semibold text-primary">
                            Sign In
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let currentStep = 1;
    const totalSteps = 5;
    let selectedUserType = '';

    // User type selection
    document.querySelectorAll('.user-type-card').forEach(card => {
        card.addEventListener('click', function () {
            // Remove selected class from all cards
            document.querySelectorAll('.user-type-card').forEach(c => c.classList.remove('selected'));

            // Add selected class to clicked card
            this.classList.add('selected');

            // Set user type
            selectedUserType = this.dataset.type;
            document.getElementById('user_type').value = selectedUserType;

            // Enable next button
            document.getElementById('next-btn-1').disabled = false;
        });
    });

    function nextStep() {
        if (validateCurrentStep()) {
            if (currentStep < totalSteps) {
                // Hide current section
                document.getElementById(`section-${currentStep}`).classList.remove('active');
                document.getElementById(`step-${currentStep}`).classList.remove('active');
                document.getElementById(`step-${currentStep}`).classList.add('completed');

                // Show next section
                currentStep++;
                document.getElementById(`section-${currentStep}`).classList.add('active');
                document.getElementById(`step-${currentStep}`).classList.add('active');

                // Update fields based on user type
                updateFieldsBasedOnUserType();
            }
        }
    }

    function prevStep() {
        if (currentStep > 1) {
            // Hide current section
            document.getElementById(`section-${currentStep}`).classList.remove('active');
            document.getElementById(`step-${currentStep}`).classList.remove('active');

            // Show previous section
            currentStep--;
            document.getElementById(`section-${currentStep}`).classList.add('active');
            document.getElementById(`step-${currentStep}`).classList.add('active');
            document.getElementById(`step-${currentStep}`).classList.remove('completed');
        }
    }

    function validateCurrentStep() {
        const currentSection = document.getElementById(`section-${currentStep}`);
        const requiredFields = currentSection.querySelectorAll('[required]');
        let isValid = true;

        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.classList.add('is-invalid');
                isValid = false;
            } else {
                field.classList.remove('is-invalid');
            }
        });

        return isValid;
    }

    function updateFieldsBasedOnUserType() {
        const businessFieldsBuyer = document.getElementById('business-fields-buyer');
        const businessFieldsSupplier = document.getElementById('business-fields-supplier');
        const gstFields = document.getElementById('gst-fields');
        const panUpload = document.getElementById('pan-upload');
        const gstUpload = document.getElementById('gst-upload');

        if (selectedUserType === 'buyer') {
            businessFieldsBuyer.style.display = 'block';
            businessFieldsSupplier.style.display = 'none';
            gstFields.style.display = 'none';
            panUpload.style.display = 'none';
            gstUpload.style.display = 'none';
        } else if (selectedUserType === 'supplier') {
            businessFieldsBuyer.style.display = 'none';
            businessFieldsSupplier.style.display = 'block';
            gstFields.style.display = 'none';
            panUpload.style.display = 'block';
            gstUpload.style.display = 'none';
        } else if (selectedUserType === 'trader') {
            businessFieldsBuyer.style.display = 'none';
            businessFieldsSupplier.style.display = 'block';
            gstFields.style.display = 'block';
            panUpload.style.display = 'block';
            gstUpload.style.display = 'block';

            // Make GST fields required for trader
            document.getElementById('gst_no').required = true;
            document.getElementById('gst_attachment').required = true;
        }
    }

    function copyMobileToWhatsApp() {
        const sameAsMobile = document.getElementById('same_as_mobile').checked;
        if (sameAsMobile) {
            document.getElementById('whatsapp_no').value = document.getElementById('mobile_no').value;
            document.getElementById('whatsapp_no_cc').value = document.getElementById('mobile_no_cc').value;
        }
    }

    function previewImage(input, previewId) {
        const file = input.files[0];
        const preview = document.getElementById(previewId);

        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                preview.innerHTML = `<img src="${e.target.result}" class="preview-image" alt="Preview">`;
            };
            reader.readAsDataURL(file);
        }
    }

    // Password strength validation
    document.getElementById('password').addEventListener('input', function () {
        const password = this.value;
        const confirmPassword = document.getElementById('password_confirmation');

        // Basic strength check
        if (password.length < 8) {
            this.setCustomValidity('Password must be at least 8 characters long');
        } else {
            this.setCustomValidity('');
        }

        // Check confirmation match
        if (confirmPassword.value && password !== confirmPassword.value) {
            confirmPassword.setCustomValidity('Passwords do not match');
        } else {
            confirmPassword.setCustomValidity('');
        }
    });

    document.getElementById('password_confirmation').addEventListener('input', function () {
        const password = document.getElementById('password').value;
        if (this.value !== password) {
            this.setCustomValidity('Passwords do not match');
        } else {
            this.setCustomValidity('');
        }
    });

    // Form submission
    document.getElementById('registrationForm').addEventListener('submit', function (e) {
        if (!validateCurrentStep()) {
            e.preventDefault();
            return false;
        }

        // Show loading state
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i> Creating Account...';
        submitBtn.disabled = true;
    });

    // PIN code validation
    document.getElementById('zip_code').addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 6);
    });

    // Mobile number validation
    document.getElementById('mobile_no').addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 10);
    });

    document.getElementById('whatsapp_no').addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 10);
    });

    // PAN validation
    document.getElementById('pan_no').addEventListener('input', function () {
        this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '').slice(0, 10);
    });

    // GST validation
    document.getElementById('gst_no').addEventListener('input', function () {
        this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '').slice(0, 15);
    });
</script>
@endpush