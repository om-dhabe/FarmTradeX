@extends('trader.layouts.app')

@section('title', 'Update Profile')

@push('styles')
<style>
    .form-label {
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.5rem;
    }
    
    .form-control:focus {
        border-color: #16a34a;
        box-shadow: 0 0 0 0.2rem rgba(22, 163, 74, 0.25);
    }
    
    .form-select:focus {
        border-color: #16a34a;
        box-shadow: 0 0 0 0.2rem rgba(22, 163, 74, 0.25);
    }
    
    .card-header.bg-light {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%) !important;
        border-bottom: 1px solid #e2e8f0;
    }
    
    /* Ensure proper spacing from sidebar */
    @media (min-width: 768px) {
        .content-wrapper {
            padding-left: 1rem;
            padding-right: 1rem;
        }
    }
</style>
@endpush

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('trader.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('trader.profile-completion.status') }}">Profile Status</a></li>
    <li class="breadcrumb-item active">Update Profile</li>
@endsection

@section('content')
<!-- Profile Edit Form -->
<div class="row justify-content-center">
    <div class="col-12 col-lg-8 col-xl-6">
        <div class="card shadow-sm">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <i class="bi bi-pencil-square me-3 fs-4"></i>
                    <div>
                        <h4 class="mb-0">Update Your Profile</h4>
                        <p class="mb-0 opacity-75">Please update your profile information and resubmit for approval</p>
                    </div>
                </div>
            </div>
                <div class="card-body">
                    @if($trader->admin_comments)
                        <div class="alert alert-warning border-0 bg-warning bg-opacity-10 mb-4">
                            <div class="d-flex align-items-start">
                                <i class="bi bi-exclamation-triangle text-warning me-3 mt-1"></i>
                                <div>
                                    <strong>Admin Comments:</strong><br>
                                    {{ $trader->admin_comments }}
                                </div>
                            </div>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger border-0 bg-danger bg-opacity-10 mb-4">
                            <div class="d-flex align-items-start">
                                <i class="bi bi-exclamation-triangle text-danger me-3 mt-1"></i>
                                <div>
                                    <strong>Please fix the following errors:</strong>
                                    <ul class="mb-0 mt-2">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('trader.profile-completion.update') }}">
                        @csrf
                        @method('PUT')

                        <!-- Personal Information -->
                        <div class="card mb-4 border-0 shadow-sm">
                            <div class="card-header bg-light border-0">
                                <h5 class="mb-0 text-dark">
                                    <i class="bi bi-person me-2"></i>Personal Information
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="full_name" class="form-label">Full Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="full_name" name="full_name" 
                                                   value="{{ old('full_name', $trader->profile_completion_data['personal_info']['full_name'] ?? $existingData['personal_info']['full_name'] ?? $trader->trader_name) }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="phone" name="phone" 
                                                   value="{{ old('phone', $trader->profile_completion_data['personal_info']['phone'] ?? $existingData['personal_info']['phone'] ?? $trader->mobile_no) }}" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group mb-3">
                                    <label for="address" class="form-label">Address <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="address" name="address" rows="3" required>{{ old('address', $trader->profile_completion_data['personal_info']['address'] ?? $existingData['personal_info']['address'] ?? $trader->address) }}</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Business Information -->
                        <div class="card mb-4 border-0 shadow-sm">
                            <div class="card-header bg-light border-0">
                                <h5 class="mb-0 text-dark">
                                    <i class="bi bi-building me-2"></i>Business Information
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="business_name" class="form-label">Business Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="business_name" name="business_name" 
                                                   value="{{ old('business_name', $trader->profile_completion_data['business_info']['business_name'] ?? $existingData['business_info']['business_name'] ?? $trader->organization_name) }}" required>
                                        </div>
                                    </div>
                            <div class="col-md-6 mb-3">
                                <label for="business_constitution" class="form-label">Business Constitution <span class="text-danger">*</span></label>
                                <select class="form-control" id="business_constitution" name="business_constitution" required>
                                    <option value="">Select Constitution</option>
                                    <option value="1" {{ old('business_constitution', $trader->profile_completion_data['business_info']['business_constitution'] ?? $existingData['business_info']['business_constitution'] ?? '') == '1' ? 'selected' : '' }}>Proprietor</option>
                                    <option value="2" {{ old('business_constitution', $trader->profile_completion_data['business_info']['business_constitution'] ?? $existingData['business_info']['business_constitution'] ?? '') == '2' ? 'selected' : '' }}>Partnership</option>
                                    <option value="3" {{ old('business_constitution', $trader->profile_completion_data['business_info']['business_constitution'] ?? $existingData['business_info']['business_constitution'] ?? '') == '3' ? 'selected' : '' }}>Co-operative</option>
                                    <option value="4" {{ old('business_constitution', $trader->profile_completion_data['business_info']['business_constitution'] ?? $existingData['business_info']['business_constitution'] ?? '') == '4' ? 'selected' : '' }}>Farmer Cluster</option>
                                    <option value="5" {{ old('business_constitution', $trader->profile_completion_data['business_info']['business_constitution'] ?? $existingData['business_info']['business_constitution'] ?? '') == '5' ? 'selected' : '' }}>Private Ltd. Co.</option>
                                    <option value="6" {{ old('business_constitution', $trader->profile_completion_data['business_info']['business_constitution'] ?? $existingData['business_info']['business_constitution'] ?? '') == '6' ? 'selected' : '' }}>Public Ltd. Co.</option>
                                    <option value="7" {{ old('business_constitution', $trader->profile_completion_data['business_info']['business_constitution'] ?? $existingData['business_info']['business_constitution'] ?? '') == '7' ? 'selected' : '' }}>Limited Liability Company (LLC)</option>
                                    <option value="8" {{ old('business_constitution', $trader->profile_completion_data['business_info']['business_constitution'] ?? $existingData['business_info']['business_constitution'] ?? '') == '8' ? 'selected' : '' }}>Single Person Company</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="nature_of_business" class="form-label">Nature of Business <span class="text-danger">*</span></label>
                                <select class="form-control" id="nature_of_business" name="nature_of_business" required>
                                    <option value="">Select Nature</option>
                                    <option value="1" {{ old('nature_of_business', $trader->profile_completion_data['business_info']['nature_of_business'] ?? $existingData['business_info']['nature_of_business'] ?? '') == '1' ? 'selected' : '' }}>Wholesale Trader</option>
                                    <option value="2" {{ old('nature_of_business', $trader->profile_completion_data['business_info']['nature_of_business'] ?? $existingData['business_info']['nature_of_business'] ?? '') == '2' ? 'selected' : '' }}>Commodity Broker</option>
                                    <option value="3" {{ old('nature_of_business', $trader->profile_completion_data['business_info']['nature_of_business'] ?? $existingData['business_info']['nature_of_business'] ?? '') == '3' ? 'selected' : '' }}>Mandi Broker</option>
                                    <option value="4" {{ old('nature_of_business', $trader->profile_completion_data['business_info']['nature_of_business'] ?? $existingData['business_info']['nature_of_business'] ?? '') == '4' ? 'selected' : '' }}>Distributor</option>
                                    <option value="5" {{ old('nature_of_business', $trader->profile_completion_data['business_info']['nature_of_business'] ?? $existingData['business_info']['nature_of_business'] ?? '') == '5' ? 'selected' : '' }}>Agency</option>
                                    <option value="6" {{ old('nature_of_business', $trader->profile_completion_data['business_info']['nature_of_business'] ?? $existingData['business_info']['nature_of_business'] ?? '') == '6' ? 'selected' : '' }}>Exporter</option>
                                    <option value="7" {{ old('nature_of_business', $trader->profile_completion_data['business_info']['nature_of_business'] ?? $existingData['business_info']['nature_of_business'] ?? '') == '7' ? 'selected' : '' }}>Importer</option>
                                    <option value="8" {{ old('nature_of_business', $trader->profile_completion_data['business_info']['nature_of_business'] ?? $existingData['business_info']['nature_of_business'] ?? '') == '8' ? 'selected' : '' }}>Manufacturer</option>
                                    <option value="9" {{ old('nature_of_business', $trader->profile_completion_data['business_info']['nature_of_business'] ?? $existingData['business_info']['nature_of_business'] ?? '') == '9' ? 'selected' : '' }}>Mill Owner</option>
                                    <option value="10" {{ old('nature_of_business', $trader->profile_completion_data['business_info']['nature_of_business'] ?? $existingData['business_info']['nature_of_business'] ?? '') == '10' ? 'selected' : '' }}>Processor</option>
                                    <option value="11" {{ old('nature_of_business', $trader->profile_completion_data['business_info']['nature_of_business'] ?? $existingData['business_info']['nature_of_business'] ?? '') == '11' ? 'selected' : '' }}>Representative</option>
                                    <option value="12" {{ old('nature_of_business', $trader->profile_completion_data['business_info']['nature_of_business'] ?? $existingData['business_info']['nature_of_business'] ?? '') == '12' ? 'selected' : '' }}>Farmer Cluster</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="pan_number" class="form-label">PAN Number <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="pan_number" name="pan_number" 
                                                   value="{{ old('pan_number', $trader->profile_completion_data['business_info']['pan_number'] ?? $existingData['business_info']['pan_number'] ?? '') }}" 
                                                   placeholder="ABCDE1234F" maxlength="10" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="gst_number" class="form-label">GST Number</label>
                                            <input type="text" class="form-control" id="gst_number" name="gst_number" 
                                                   value="{{ old('gst_number', $trader->profile_completion_data['business_info']['gst_number'] ?? $existingData['business_info']['gst_number'] ?? $trader->gst_number ?? '') }}" 
                                                   placeholder="22AAAAA0000A1Z5" maxlength="15">
                                            <small class="form-text text-muted">Leave blank if not GST registered</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="registration_number" class="form-label">Registration Number</label>
                                            <input type="text" class="form-control" id="registration_number" name="registration_number" 
                                                   value="{{ old('registration_number', $trader->profile_completion_data['business_info']['registration_number'] ?? '') }}">
                                            <small class="form-text text-muted">Company registration number, if applicable</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Bank Details -->
                        <div class="card mb-4 border-0 shadow-sm">
                            <div class="card-header bg-light border-0">
                                <h5 class="mb-0 text-dark">
                                    <i class="bi bi-bank me-2"></i>Bank Details
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="account_number" class="form-label">Account Number <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="account_number" name="account_number" 
                                                   value="{{ old('account_number', $trader->profile_completion_data['bank_details']['account_number'] ?? '') }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="bank_name" class="form-label">Bank Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="bank_name" name="bank_name" 
                                                   value="{{ old('bank_name', $trader->profile_completion_data['bank_details']['bank_name'] ?? '') }}" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="ifsc_code" class="form-label">IFSC Code <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="ifsc_code" name="ifsc_code" 
                                                   value="{{ old('ifsc_code', $trader->profile_completion_data['bank_details']['ifsc_code'] ?? '') }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="branch_name" class="form-label">Branch Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="branch_name" name="branch_name" 
                                                   value="{{ old('branch_name', $trader->profile_completion_data['bank_details']['branch_name'] ?? 'Main Branch') }}" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                            <a href="{{ route('trader.profile-completion.status') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Back to Status
                            </a>
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-check-circle me-2"></i>Resubmit for Approval
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection