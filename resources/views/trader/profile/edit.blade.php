@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="bi bi-person-circle me-2"></i>Edit Profile</h2>
                    <a href="{{ route('trader.profile.show') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-eye me-1"></i>View Profile
                    </a>
                </div>

                <!-- Alert Container -->
                <div id="alertContainer"></div>

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <h6 class="alert-heading"><i class="bi bi-exclamation-triangle me-2"></i>Validation Errors</h6>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Profile Status Warning -->
                @if (!Auth::user()->is_approved)
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Notice:</strong> Your profile is currently
                        {{ Auth::user()->getProfileStatusNameAttribute() }}.
                        Changes to critical information may require re-approval.
                    </div>
                @endif

                <form action="{{ route('trader.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    <!-- Personal Information -->
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="bi bi-person me-2"></i>Personal Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="first_name" class="form-label">First Name <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('first_name') is-invalid @enderror"
                                        id="first_name" name="first_name"
                                        value="{{ old('first_name', $trader->first_name) }}" required>
                                    @error('first_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="middle_name" class="form-label">Middle Name</label>
                                    <input type="text" class="form-control @error('middle_name') is-invalid @enderror"
                                        id="middle_name" name="middle_name"
                                        value="{{ old('middle_name', $trader->middle_name) }}">
                                    @error('middle_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="last_name" class="form-label">Last Name <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('last_name') is-invalid @enderror"
                                        id="last_name" name="last_name" value="{{ old('last_name', $trader->last_name) }}"
                                        required>
                                    @error('last_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email <span
                                            class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                        id="email" name="email" value="{{ old('email', $trader->email) }}" required>
                                    <small class="text-muted">Changing email requires re-approval</small>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="mobile_no" class="form-label">Mobile Number <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('mobile_no') is-invalid @enderror"
                                        id="mobile_no" name="mobile_no" value="{{ old('mobile_no', $trader->mobile_no) }}"
                                        required>
                                    <small class="text-muted">Changing mobile requires re-approval</small>
                                    @error('mobile_no')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="whatsapp_no" class="form-label">WhatsApp Number</label>
                                    <input type="text" class="form-control @error('whatsapp_no') is-invalid @enderror"
                                        id="whatsapp_no" name="whatsapp_no"
                                        value="{{ old('whatsapp_no', $trader->whatsapp_no) }}">
                                    @error('whatsapp_no')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="profile_image" class="form-label">Profile Image</label>
                                    <input type="file"
                                        class="form-control @error('profile_image') is-invalid @enderror"
                                        id="profile_image" name="profile_image" accept="image/jpeg,image/png,image/jpg">
                                    @if ($trader->profile_image)
                                        <small class="text-muted">Current image will be replaced</small>
                                    @endif
                                    @error('profile_image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Organization Information -->
                    <div class="card mb-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0"><i class="bi bi-building me-2"></i>Organization Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="organization_name" class="form-label">Organization Name</label>
                                    <input type="text"
                                        class="form-control @error('organization_name') is-invalid @enderror"
                                        id="organization_name" name="organization_name"
                                        value="{{ old('organization_name', $trader->organization_name) }}">
                                    <small class="text-muted">Changing organization name requires re-approval</small>
                                    @error('organization_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="gst_number" class="form-label">GST Number</label>
                                    <input type="text" class="form-control @error('gst_number') is-invalid @enderror"
                                        id="gst_number" name="gst_number"
                                        value="{{ old('gst_number', $trader->gst_number) }}" maxlength="15">
                                    <small class="text-muted">Changing GST requires re-approval</small>
                                    @error('gst_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Address Information -->
                    <div class="card mb-4">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="bi bi-geo-alt me-2"></i>Address Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="address" class="form-label">Address <span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="3"
                                    required>{{ old('address', $trader->address) }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="country_id" class="form-label">Country <span
                                            class="text-danger">*</span></label>
                                    <select class="form-select @error('country_id') is-invalid @enderror" id="country_id"
                                        name="country_id" required>
                                        <option value="">Select Country</option>
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->id }}"
                                                {{ old('country_id', $trader->country_id) == $country->id ? 'selected' : '' }}>
                                                {{ $country->country_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('country_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="state_id" class="form-label">State <span
                                            class="text-danger">*</span></label>
                                    <select class="form-select @error('state_id') is-invalid @enderror" id="state_id"
                                        name="state_id" required>
                                        <option value="">Select State</option>
                                        @foreach ($states as $state)
                                            <option value="{{ $state->id }}"
                                                {{ old('state_id', $trader->state_id) == $state->id ? 'selected' : '' }}>
                                                {{ $state->state_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('state_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="city" class="form-label">City <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('city') is-invalid @enderror"
                                        id="city" name="city" value="{{ old('city', $trader->city) }}"
                                        placeholder="Enter city name" required>
                                    @error('city')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="pincode" class="form-label">Pincode <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('pincode') is-invalid @enderror"
                                        id="pincode" name="pincode" value="{{ old('pincode', $trader->pincode) }}"
                                        required>
                                    @error('pincode')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <!-- Save Address for Checkout -->
                            <div class="alert alert-info">
                                <h6 class="alert-heading"><i class="bi bi-info-circle me-2"></i>Save for Checkout</h6>
                                <p class="mb-2 small">Save this address to use during checkout (like Flipkart)</p>
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="saveAddressForCheckout('billing')">
                                        <i class="bi bi-bookmark-plus me-1"></i>Save as Billing Address
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-success" onclick="saveAddressForCheckout('shipping')">
                                        <i class="bi bi-truck me-1"></i>Save as Shipping Address
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>Update Profile
                        </button>
                    </div>
                </form>

                <!-- Change Password Section -->
                <div class="card mt-4">
                    <div class="card-header bg-warning">
                        <h5 class="mb-0"><i class="bi bi-shield-lock me-2"></i>Change Password</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('trader.profile.password') }}" method="POST">
                            @csrf
                            @method('PATCH')

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="current_password" class="form-label">Current Password</label>
                                    <input type="password"
                                        class="form-control @error('current_password') is-invalid @enderror"
                                        id="current_password" name="current_password" required>
                                    @error('current_password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="password" class="form-label">New Password</label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                                        id="password" name="password" required>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                                    <input type="password" class="form-control" id="password_confirmation"
                                        name="password_confirmation" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-key me-1"></i>Update Password
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Cascade dropdown for Country -> State
            $('#country_id').on('change', function() {
                const countryId = $(this).val();
                $('#state_id').html('<option value="">Loading...</option>');

                if (countryId) {
                    $.get(`/api/states/${countryId}`, function(states) {
                        let options = '<option value="">Select State</option>';
                        states.forEach(state => {
                            options += `<option value="${state.id}">${state.state_name}</option>`;
                        });
                        $('#state_id').html(options);
                    });
                }
            });
            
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
            
            // Save address for checkout
            function saveAddressForCheckout(type) {
                // Get form values
                const address = $('#address').val();
                const countryId = $('#country_id').val();
                const stateId = $('#state_id').val();
                const city = $('#city').val();
                const pincode = $('#pincode').val();
                
                // Validate
                if (!address || !countryId || !stateId || !city || !pincode) {
                    showAlert('Please fill in all address fields before saving', 'warning');
                    return;
                }
                
                // Get country and state names
                const countryName = $('#country_id option:selected').text();
                const stateName = $('#state_id option:selected').text();
                const traderName = '{{ $trader->trader_name }}';
                const mobile = '{{ $trader->mobile_no }}';
                
                // Prepare data
                const data = {
                    _token: '{{ csrf_token() }}',
                    type: type,
                    label: type === 'billing' ? 'Billing Address' : 'Shipping Address',
                    contact_name: traderName,
                    phone: mobile,
                    address_line_1: address,
                    address_line_2: '',
                    city: city,
                    state: stateName,
                    pincode: pincode,
                    country: countryName,
                    landmark: '',
                    is_default: true
                };
                
                // Send AJAX request
                $.ajax({
                    url: '{{ route("trader.profile.save-address-for-checkout") }}',
                    method: 'POST',
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            showAlert(response.message, 'success');
                        } else {
                            showAlert('Error: ' + response.message, 'danger');
                        }
                    },
                    error: function(xhr) {
                        showAlert('Error saving address. Please try again.', 'danger');
                        console.error(xhr);
                    }
                });
            }
        </script>
    @endpush
@endsection
