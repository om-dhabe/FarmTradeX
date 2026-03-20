@extends('trader.layouts.app')

@section('title', 'Complete Your Profile')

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
    
    .form-label.fw-bold {
        color: #374151;
        margin-bottom: 0.5rem;
    }
</style>
@endpush



@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Complete Your Profile</h4>
                <p class="text-muted mb-0">Please complete your profile to access all dashboard features</p>
            </div>
            <div class="card-body">
                <!-- Progress Indicator -->
                <div class="mb-4">
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: 33%" aria-valuenow="33" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                        <small class="text-success fw-bold">Personal Info</small>
                        <small class="text-muted">Business Info</small>
                        <small class="text-muted">Bank Details</small>
                    </div>
                </div>
                
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <h5 class="alert-heading"><i class="bi bi-exclamation-triangle"></i> Please fix the following errors:</h5>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('trader.profile-completion.store') }}">
                    @csrf

                    <!-- Personal Information Section -->
                    <div class="mb-5">
                        <h5 class="border-bottom pb-2 mb-4">
                            <i class="bi bi-person me-2"></i>Personal Information
                        </h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="full_name" class="form-label fw-bold">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="full_name" name="full_name" 
                                           value="{{ old('full_name', $trader->profile_completion_data['personal_info']['full_name'] ?? $existingData['personal_info']['full_name']) }}" required>
                                    @error('full_name')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="phone" class="form-label fw-bold">Phone Number <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="phone" name="phone" 
                                           value="{{ old('phone', $trader->profile_completion_data['personal_info']['phone'] ?? $existingData['personal_info']['phone']) }}" required>
                                    @error('phone')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="address" class="form-label fw-bold">Address <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="address" name="address" rows="3" required>{{ old('address', $trader->profile_completion_data['personal_info']['address'] ?? $existingData['personal_info']['address']) }}</textarea>
                                    @error('address')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Business Information Section -->
                    <div class="mb-5">
                        <h5 class="border-bottom pb-2 mb-4">
                            <i class="bi bi-building me-2"></i>Business Information
                        </h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="business_name" class="form-label fw-bold">Business Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="business_name" name="business_name" 
                                           value="{{ old('business_name', $trader->profile_completion_data['business_info']['business_name'] ?? $existingData['business_info']['business_name']) }}" required>
                                    @error('business_name')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="business_constitution" class="form-label fw-bold">Business Constitution <span class="text-danger">*</span></label>
                                <select class="form-select @error('business_constitution') is-invalid @enderror" id="business_constitution" name="business_constitution" required>
                                    <option value="">-- Select Constitution --</option>
                                    <option value="1" {{ old('business_constitution', $trader->profile_completion_data['business_info']['business_constitution'] ?? $existingData['business_info']['business_constitution'] ?? '') == '1' ? 'selected' : '' }}>Proprietor</option>
                                    <option value="2" {{ old('business_constitution', $trader->profile_completion_data['business_info']['business_constitution'] ?? $existingData['business_info']['business_constitution'] ?? '') == '2' ? 'selected' : '' }}>Partnership</option>
                                    <option value="3" {{ old('business_constitution', $trader->profile_completion_data['business_info']['business_constitution'] ?? $existingData['business_info']['business_constitution'] ?? '') == '3' ? 'selected' : '' }}>Co-operative</option>
                                    <option value="4" {{ old('business_constitution', $trader->profile_completion_data['business_info']['business_constitution'] ?? $existingData['business_info']['business_constitution'] ?? '') == '4' ? 'selected' : '' }}>Farmer Cluster</option>
                                    <option value="5" {{ old('business_constitution', $trader->profile_completion_data['business_info']['business_constitution'] ?? $existingData['business_info']['business_constitution'] ?? '') == '5' ? 'selected' : '' }}>Private Ltd. Co.</option>
                                    <option value="6" {{ old('business_constitution', $trader->profile_completion_data['business_info']['business_constitution'] ?? $existingData['business_info']['business_constitution'] ?? '') == '6' ? 'selected' : '' }}>Public Ltd. Co.</option>
                                    <option value="7" {{ old('business_constitution', $trader->profile_completion_data['business_info']['business_constitution'] ?? $existingData['business_info']['business_constitution'] ?? '') == '7' ? 'selected' : '' }}>Limited Liability Company (LLC)</option>
                                    <option value="8" {{ old('business_constitution', $trader->profile_completion_data['business_info']['business_constitution'] ?? $existingData['business_info']['business_constitution'] ?? '') == '8' ? 'selected' : '' }}>Single Person Company</option>
                                </select>
                                @error('business_constitution')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="nature_of_business" class="form-label fw-bold">Nature of Business <span class="text-danger">*</span></label>
                                <select class="form-select @error('nature_of_business') is-invalid @enderror" id="nature_of_business" name="nature_of_business" required>
                                    <option value="">-- Select Nature --</option>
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
                                @error('nature_of_business')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="pan_number" class="form-label fw-bold">PAN Number <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="pan_number" name="pan_number" 
                                           value="{{ old('pan_number', $trader->profile_completion_data['business_info']['pan_number'] ?? $existingData['business_info']['pan_number']) }}" 
                                           placeholder="ABCDE1234F" maxlength="10" required>
                                    @error('pan_number')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="gst_number" class="form-label fw-bold">GST Number</label>
                                    <input type="text" class="form-control" id="gst_number" name="gst_number" 
                                           value="{{ old('gst_number', $trader->profile_completion_data['business_info']['gst_number'] ?? $existingData['business_info']['gst_number'] ?? $trader->gst_number) }}" 
                                           placeholder="22AAAAA0000A1Z5" maxlength="15">
                                    <small class="text-muted">{{ $trader->gst_number ? 'GST number from registration will be used' : 'Leave blank if not GST registered' }}</small>
                                    @error('gst_number')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="registration_number" class="form-label fw-bold">Registration Number</label>
                                    <input type="text" class="form-control" id="registration_number" name="registration_number" 
                                           value="{{ old('registration_number', $trader->profile_completion_data['business_info']['registration_number'] ?? '') }}">
                                    <small class="text-muted">Company registration number, if applicable</small>
                                    @error('registration_number')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bank Details Section -->
                    <div class="mb-5">
                        <h5 class="border-bottom pb-2 mb-4">
                            <i class="bi bi-bank me-2"></i>Bank Details
                        </h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="account_number" class="form-label fw-bold">Account Number <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="account_number" name="account_number" 
                                           value="{{ old('account_number', $trader->profile_completion_data['bank_details']['account_number'] ?? '') }}" required>
                                    @error('account_number')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="bank_name" class="form-label fw-bold">Bank Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="bank_name" name="bank_name" 
                                           value="{{ old('bank_name', $trader->profile_completion_data['bank_details']['bank_name'] ?? '') }}" required>
                                    @error('bank_name')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="ifsc_code" class="form-label fw-bold">IFSC Code <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="ifsc_code" name="ifsc_code" 
                                           value="{{ old('ifsc_code', $trader->profile_completion_data['bank_details']['ifsc_code'] ?? '') }}" required>
                                    @error('ifsc_code')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="branch_name" class="form-label fw-bold">Branch Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="branch_name" name="branch_name" 
                                           value="{{ old('branch_name', $trader->profile_completion_data['bank_details']['branch_name'] ?? 'Main Branch') }}" required>
                                    @error('branch_name')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Section -->
                    <div class="d-flex justify-content-between align-items-center pt-4 border-top mt-4">
                        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-secondary">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </button>
                        </form>
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-check-circle me-2"></i>Submit for Approval
                        </button>
                    </div>
                </form>
            </div>
            </div>
        </div>
    </div>
</div>
@endsection