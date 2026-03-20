@extends('admin.layouts.app')

@section('title', 'Edit Trader - ' . $trader->trader_name)

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0">Edit Trader</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.traders.index') }}">Traders</a></li>
                        <li class="breadcrumb-item"><a
                                href="{{ route('admin.traders.show', $trader) }}">{{ $trader->trader_id }}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
            <div>
                <a href="{{ route('admin.traders.show', $trader) }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.traders.update', $trader) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-lg-8">
                    <!-- Basic Information -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Basic Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="trader_name" class="form-label">Trader Name <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('trader_name') is-invalid @enderror"
                                        id="trader_name" name="trader_name"
                                        value="{{ old('trader_name', $trader->trader_name) }}" required>
                                    @error('trader_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="organization_name" class="form-label">Organization Name</label>
                                    <input type="text"
                                        class="form-control @error('organization_name') is-invalid @enderror"
                                        id="organization_name" name="organization_name"
                                        value="{{ old('organization_name', $trader->organization_name) }}">
                                    @error('organization_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="person_name" class="form-label">Contact Person Name</label>
                                    <input type="text" class="form-control @error('person_name') is-invalid @enderror"
                                        id="person_name" name="person_name"
                                        value="{{ old('person_name', $trader->person_name) }}">
                                    @error('person_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="gst_number" class="form-label">GST Number</label>
                                    <input type="text" class="form-control @error('gst_number') is-invalid @enderror"
                                        id="gst_number" name="gst_number"
                                        value="{{ old('gst_number', $trader->gst_number) }}">
                                    @error('gst_number')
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
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="mobile" class="form-label">Mobile <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('mobile') is-invalid @enderror"
                                        id="mobile" name="mobile" value="{{ old('mobile', $trader->mobile_no) }}"
                                        required>
                                    @error('mobile')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="password" class="form-label">New Password</label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                                        id="password" name="password">
                                    <small class="form-text text-muted">Leave blank to keep current password</small>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="password_confirmation" class="form-label">Confirm New Password</label>
                                    <input type="password" class="form-control" id="password_confirmation"
                                        name="password_confirmation">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="rating" class="form-label">Rating (0-5)</label>
                                    <input type="number" class="form-control @error('rating') is-invalid @enderror"
                                        id="rating" name="rating" min="0" max="5" step="0.1"
                                        value="{{ old('rating', $trader->rating) }}">
                                    @error('rating')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="profile_image" class="form-label">Profile Image</label>
                                    <input type="file"
                                        class="form-control @error('profile_image') is-invalid @enderror"
                                        id="profile_image" name="profile_image" accept="image/*">
                                    @if ($trader->profile_image)
                                        <small class="form-text text-muted">Current image will be replaced if you upload a
                                            new
                                            one</small>
                                    @endif
                                    @error('profile_image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            @if ($trader->profile_image)
                                <div class="row">
                                    <div class="col-md-12">
                                        <label class="form-label">Current Profile Image:</label>
                                        <div>
                                            <img src="{{ Storage::url($trader->profile_image) }}"
                                                alt="{{ $trader->trader_name }}" class="img-thumbnail"
                                                style="max-width: 200px;">
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Address Information -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Address Information</h5>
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
                                <div class="col-md-6">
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
                                <div class="col-md-6">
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
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="city_id" class="form-label">City <span
                                            class="text-danger">*</span></label>
                                    <select class="form-select @error('city_id') is-invalid @enderror" id="city_id"
                                        name="city_id" required>
                                        <option value="">Select City</option>
                                        @foreach ($cities as $city)
                                            <option value="{{ $city->id }}"
                                                {{ old('city_id', $trader->city_id) == $city->id ? 'selected' : '' }}>
                                                {{ $city->city_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('city_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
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
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <!-- Status Settings -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Status Settings</h5>
                        </div>
                        <div class="card-body">
                            <div class="form-check form-switch mb-3">
                                <input type="hidden" name="is_approved" value="0">
                                <input class="form-check-input" type="checkbox" id="is_approved" name="is_approved"
                                    value="1" {{ old('is_approved', $trader->is_approved) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_approved">
                                    Approved
                                </label>
                                <small class="form-text text-muted d-block">
                                    Approved traders can access the platform
                                </small>
                            </div>

                            <div class="form-check form-switch">
                                <input type="hidden" name="is_active" value="0">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active"
                                    value="1" {{ old('is_active', $trader->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    Active
                                </label>
                                <small class="form-text text-muted d-block">
                                    Active traders can log in and trade
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- Trader Info -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Trader Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-2">
                                <strong>Trader ID:</strong>
                                <p class="text-muted">{{ $trader->trader_id }}</p>
                            </div>
                            <div class="mb-2">
                                <strong>Registered:</strong>
                                <p class="text-muted">{{ $trader->created_at->format('d M Y') }}</p>
                            </div>
                            @if ($trader->approved_at)
                                <div class="mb-2">
                                    <strong>Approved On:</strong>
                                    <p class="text-muted">{{ $trader->approved_at->format('d M Y') }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="card">
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i> Update Trader
                                </button>
                                <a href="{{ route('admin.traders.show', $trader) }}" class="btn btn-secondary">
                                    <i class="fas fa-times me-1"></i> Cancel
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    @push('scripts')
        <script>
            // Store original options for fallback
            let originalStateOptions = [];
            let originalCityOptions = [];

            // Function to load states for a country
            function loadStates(countryId, selectedStateId = null) {
                const stateSelect = document.getElementById('state_id');
                const citySelect = document.getElementById('city_id');

                // Store original options if not already stored
                if (originalStateOptions.length === 0) {
                    originalStateOptions = Array.from(stateSelect.options);
                }
                if (originalCityOptions.length === 0) {
                    originalCityOptions = Array.from(citySelect.options);
                }

                // Clear and set loading state
                stateSelect.innerHTML = '<option value="">Loading states...</option>';
                citySelect.innerHTML = '<option value="">Select City</option>';

                if (!countryId) {
                    // Restore original options if no country selected
                    restoreOriginalOptions();
                    return;
                }

                fetch(`{{ url('admin/countries') }}/${countryId}/states`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(states => {
                        stateSelect.innerHTML = '<option value="">Select State</option>';
                        states.forEach(state => {
                            const option = document.createElement('option');
                            option.value = state.id;
                            option.textContent = state.state_name;
                            if (selectedStateId && state.id == selectedStateId) {
                                option.selected = true;
                            }
                            stateSelect.appendChild(option);
                        });
                    })
                    .catch(error => {
                        console.error('Error loading states:', error);
                        // Restore original options on error
                        restoreOriginalOptions();
                    });
            }

            // Function to load cities for a state
            function loadCities(stateId, selectedCityId = null) {
                const citySelect = document.getElementById('city_id');

                // Store original options if not already stored
                if (originalCityOptions.length === 0) {
                    originalCityOptions = Array.from(citySelect.options);
                }

                // Clear and set loading state
                citySelect.innerHTML = '<option value="">Loading cities...</option>';

                if (!stateId) {
                    // Restore original city options if no state selected
                    if (originalCityOptions.length > 0) {
                        citySelect.innerHTML = '';
                        originalCityOptions.forEach(option => {
                            citySelect.appendChild(option.cloneNode(true));
                        });
                    } else {
                        citySelect.innerHTML = '<option value="">Select City</option>';
                    }
                    return;
                }

                fetch(`{{ url('admin/states') }}/${stateId}/cities`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(cities => {
                        citySelect.innerHTML = '<option value="">Select City</option>';
                        cities.forEach(city => {
                            const option = document.createElement('option');
                            option.value = city.id;
                            option.textContent = city.city_name;
                            if (selectedCityId && city.id == selectedCityId) {
                                option.selected = true;
                            }
                            citySelect.appendChild(option);
                        });
                    })
                    .catch(error => {
                        console.error('Error loading cities:', error);
                        // Restore original city options on error
                        if (originalCityOptions.length > 0) {
                            citySelect.innerHTML = '';
                            originalCityOptions.forEach(option => {
                                citySelect.appendChild(option.cloneNode(true));
                            });
                        } else {
                            citySelect.innerHTML = '<option value="">Select City</option>';
                        }
                    });
            }

            // Function to restore original options
            function restoreOriginalOptions() {
                const stateSelect = document.getElementById('state_id');
                const citySelect = document.getElementById('city_id');

                if (originalStateOptions.length > 0) {
                    stateSelect.innerHTML = '';
                    originalStateOptions.forEach(option => {
                        stateSelect.appendChild(option.cloneNode(true));
                    });
                }

                if (originalCityOptions.length > 0) {
                    citySelect.innerHTML = '';
                    originalCityOptions.forEach(option => {
                        citySelect.appendChild(option.cloneNode(true));
                    });
                }
            }

            // Load states and cities on page load if values are already selected
            document.addEventListener('DOMContentLoaded', function() {
                const countrySelect = document.getElementById('country_id');
                const stateSelect = document.getElementById('state_id');
                const citySelect = document.getElementById('city_id');

                // Store original options on page load
                originalStateOptions = Array.from(stateSelect.options);
                originalCityOptions = Array.from(citySelect.options);

                const selectedCountryId = countrySelect.value;
                const selectedStateId = stateSelect.querySelector('option[selected]')?.value ||
                    '{{ $trader->state_id }}';
                const selectedCityId = citySelect.querySelector('option[selected]')?.value ||
                    '{{ $trader->city_id }}';

                // Only load dynamically if we have a selected country and it's different from default
                // This prevents unnecessary AJAX calls on page load
                if (selectedCountryId && selectedCountryId !== '') {
                    // Check if current states are already loaded for this country
                    const currentStateCount = stateSelect.querySelectorAll('option').length;
                    if (currentStateCount <= 1) { // Only has "Select State" option
                        loadStates(selectedCountryId, selectedStateId);
                    }
                }

                if (selectedStateId && selectedStateId !== '') {
                    // Check if current cities are already loaded for this state
                    const currentCityCount = citySelect.querySelectorAll('option').length;
                    if (currentCityCount <= 1) { // Only has "Select City" option
                        loadCities(selectedStateId, selectedCityId);
                    }
                }
            });

            // Load states when country changes
            document.getElementById('country_id').addEventListener('change', function() {
                const countryId = this.value;
                loadStates(countryId);
            });

            // Load cities when state changes
            document.getElementById('state_id').addEventListener('change', function() {
                const stateId = this.value;
                loadCities(stateId);
            });
        </script>
    @endpush
@endsection
