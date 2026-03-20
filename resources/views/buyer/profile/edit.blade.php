@extends('buyer.layouts.app')

@section('title', 'Profile Management')

@section('content')
    <div class="container-fluid">
        <h2 class="mb-4"><i class="fas fa-user-edit"></i> Profile Management</h2>

        <!-- Alert Container -->
        <div id="alertContainer"></div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            <!-- Personal Information -->
            <div class="col-md-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="m-0">Personal Information</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('buyer.profile.update') }}">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name"
                                        class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name', $buyer->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Business Name</label>
                                    <input type="text" name="business_name" class="form-control"
                                        value="{{ old('business_name', $buyer->business_name) }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email', $buyer->email) }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">GST Number</label>
                                    <input type="text" name="gst_number" class="form-control"
                                        value="{{ old('gst_number', $buyer->gst_number) }}">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Phone</label>
                                    <input type="text" name="phone" class="form-control"
                                        value="{{ old('phone', $buyer->phone) }}">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Mobile</label>
                                    <input type="text" name="mobile" class="form-control"
                                        value="{{ old('mobile', $buyer->mobile) }}">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">WhatsApp</label>
                                    <input type="text" name="whatsapp" class="form-control"
                                        value="{{ old('whatsapp', $buyer->whatsapp) }}">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Save Changes
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Addresses -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                        <h5 class="m-0">Addresses</h5>
                        <button class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#addAddressModal">
                            <i class="fas fa-plus"></i> Add Address
                        </button>
                    </div>
                    <div class="card-body">
                        @forelse ($addresses as $address)
                            <div class="border p-3 mb-2 rounded {{ $address->is_default ? 'bg-light' : '' }}">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <strong>{{ $address->label ?? ucfirst($address->type) }}</strong>
                                        @if ($address->is_default)
                                            <span class="badge bg-primary ms-2">Default</span>
                                        @endif
                                        <p class="mb-0 mt-2 text-muted small">
                                            {{ $address->fullAddress }}
                                        </p>
                                        <p class="mb-0 text-muted small">
                                            Contact: {{ $address->contact_name }} - {{ $address->phone }}
                                        </p>
                                    </div>
                                    <div>
                                        @if (!$address->is_default)
                                            <button type="button" class="btn btn-sm btn-outline-primary me-1" 
                                                    onclick="setAsDefault({{ $address->id }})">
                                                <i class="fas fa-star"></i> Set Default
                                            </button>
                                        @endif
                                        <form method="POST"
                                            action="{{ route('buyer.profile.addresses.delete', $address->id) }}"
                                            class="d-inline" onsubmit="return confirm('Delete this address?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted text-center py-3">No addresses added yet</p>
                        @endforelse
                    </div>
                </div>

                <!-- Bank Details -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                        <h5 class="m-0">Bank Details</h5>
                        <button class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#addBankModal">
                            <i class="fas fa-plus"></i> Add Bank Account
                        </button>
                    </div>
                    <div class="card-body">
                        @forelse ($bankDetails as $bank)
                            <div class="border p-3 mb-2 rounded {{ $bank->is_default ? 'bg-light' : '' }}">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <strong>{{ $bank->bank_name }}</strong>
                                        @if ($bank->is_default)
                                            <span class="badge bg-primary ms-2">Default</span>
                                        @endif
                                        <p class="mb-0 mt-2 text-muted small">
                                            Account: {{ $bank->maskedAccountNumber }}<br>
                                            IFSC: {{ $bank->ifsc_code }}<br>
                                            Holder: {{ $bank->account_holder_name }}
                                        </p>
                                    </div>
                                    <div>
                                        <form method="POST"
                                            action="{{ route('buyer.profile.bank-details.delete', $bank->id) }}"
                                            class="d-inline" onsubmit="return confirm('Delete this bank account?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted text-center py-3">No bank details added yet</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-md-4">
                <!-- Profile Picture -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body text-center">
                        <img src="{{ $buyer->profileImageUrl }}" alt="Profile" class="rounded-circle mb-3"
                            style="width: 150px; height: 150px; object-fit: cover;">
                        <form method="POST" action="{{ route('buyer.profile.avatar') }}" enctype="multipart/form-data">
                            @csrf
                            <input type="file" name="avatar" class="form-control form-control-sm mb-2"
                                accept="image/*" required>
                            <button type="submit" class="btn btn-sm btn-primary">
                                <i class="fas fa-upload"></i> Upload Picture
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Change Password -->
                <div class="card shadow-sm">
                    <div class="card-header bg-warning">
                        <h6 class="m-0">Change Password</h6>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('buyer.profile.password') }}">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label class="form-label small">Current Password</label>
                                <input type="password" name="current_password" class="form-control form-control-sm"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">New Password</label>
                                <input type="password" name="password" class="form-control form-control-sm" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">Confirm Password</label>
                                <input type="password" name="password_confirmation" class="form-control form-control-sm"
                                    required>
                            </div>
                            <button type="submit" class="btn btn-warning btn-sm w-100">
                                <i class="fas fa-key"></i> Update Password
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Address Modal -->
    <div class="modal fade" id="addAddressModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST" action="{{ route('buyer.profile.addresses.add') }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Address</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Address Type</label>
                                <select name="type" class="form-select" required>
                                    <option value="shipping">Shipping</option>
                                    <option value="billing">Billing</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Label</label>
                                <input type="text" name="label" class="form-control"
                                    placeholder="e.g., Home, Office">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Contact Name</label>
                                <input type="text" name="contact_name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" name="phone" class="form-control" required>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Address Line 1</label>
                                <textarea name="address_line_1" class="form-control" rows="2" required></textarea>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Address Line 2</label>
                                <textarea name="address_line_2" class="form-control" rows="2"></textarea>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">City</label>
                                <input type="text" name="city" class="form-control" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">State</label>
                                <input type="text" name="state" class="form-control" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Pincode</label>
                                <input type="text" name="pincode" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Country</label>
                                <input type="text" name="country" class="form-control" value="India" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Landmark</label>
                                <input type="text" name="landmark" class="form-control">
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input type="checkbox" name="is_default" value="1" class="form-check-input"
                                        id="addressDefault">
                                    <label class="form-check-label" for="addressDefault">Set as default</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Add Address</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Add Bank Modal -->
    <div class="modal fade" id="addBankModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('buyer.profile.bank-details.add') }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Add Bank Account</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Bank Name</label>
                            <input type="text" name="bank_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Account Holder Name</label>
                            <input type="text" name="account_holder_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Account Number</label>
                            <input type="text" name="account_number" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">IFSC Code</label>
                            <input type="text" name="ifsc_code" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Branch Name</label>
                            <input type="text" name="branch_name" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Account Type</label>
                            <select name="account_type" class="form-select">
                                <option value="">Select Type</option>
                                <option value="Savings">Savings</option>
                                <option value="Current">Current</option>
                            </select>
                        </div>
                        <div class="form-check">
                            <input type="checkbox" name="is_default" value="1" class="form-check-input"
                                id="bankDefault">
                            <label class="form-check-label" for="bankDefault">Set as default</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-info">Add Bank Account</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection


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

function setAsDefault(addressId) {
    if (!confirm('Set this as your default address?')) {
        return;
    }
    
    fetch(`/buyer/profile/addresses/${addressId}/set-default`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('Default address updated successfully!', 'success');
            setTimeout(() => window.location.reload(), 1500);
        } else {
            showAlert('Failed to update default address', 'danger');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('An error occurred while updating the default address', 'danger');
    });
}
</script>
@endpush
