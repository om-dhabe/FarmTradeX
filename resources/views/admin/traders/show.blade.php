@extends('admin.layouts.app')

@section('title', 'Trader Details - ' . $trader->trader_name)

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0">Trader Details</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.traders.index') }}">Traders</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $trader->trader_id }}</li>
                    </ol>
                </nav>
            </div>
            <div>
                <a href="{{ route('admin.traders.edit', $trader) }}" class="btn btn-primary">
                    <i class="fas fa-edit me-1"></i> Edit
                </a>
                <a href="{{ route('admin.traders.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>

        <div class="row">
            <!-- Left Column -->
            <div class="col-lg-8">
                <!-- Trader Information -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-user me-2"></i>Trader Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Trader ID:</strong>
                                <p class="text-primary">{{ $trader->trader_id }}</p>
                            </div>
                            <div class="col-md-6">
                                <strong>User Type:</strong>
                                <p>
                                    <span
                                        class="badge
                                    @if ($trader->user_type == 2) bg-success
                                    @elseif($trader->user_type == 3) bg-primary
                                    @elseif($trader->user_type == 4) bg-warning text-dark
                                    @else bg-info @endif">
                                        {{ $trader->user_type_name }}
                                    </span>
                                </p>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Trader Name:</strong>
                                <p>{{ $trader->trader_name }}</p>
                            </div>
                            <div class="col-md-6">
                                <strong>Organization Name:</strong>
                                <p>{{ $trader->organization_name ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Person Name:</strong>
                                <p>{{ $trader->person_name ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-6">
                                <strong>GST Number:</strong>
                                <p>{{ $trader->gst_number ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Email:</strong>
                                <p><i class="fas fa-envelope me-1"></i> {{ $trader->email }}</p>
                            </div>
                            <div class="col-md-6">
                                <strong>Mobile:</strong>
                                <p><i class="fas fa-phone me-1"></i> {{ $trader->mobile_no }}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <strong>Address:</strong>
                                <p>{{ $trader->address }}</p>
                                <p>
                                    {{ $trader->city->city_name ?? 'N/A' }}, {{ $trader->state->state_name ?? 'N/A' }} -
                                    {{ $trader->pincode }}<br>
                                    {{ $trader->country->country_name ?? 'N/A' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bank Details -->
                @if ($trader->bankDetails)
                    <div class="card mb-4">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="fas fa-university me-2"></i>Bank Details</h5>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Account Holder Name:</strong>
                                    <p>{{ $trader->bankDetails->account_holder_name }}</p>
                                </div>
                                <div class="col-md-6">
                                    <strong>Account Number:</strong>
                                    <p>{{ $trader->bankDetails->account_number }}</p>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Bank Name:</strong>
                                    <p>{{ $trader->bankDetails->bank_name }}</p>
                                </div>
                                <div class="col-md-6">
                                    <strong>Branch:</strong>
                                    <p>{{ $trader->bankDetails->branch }}</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>IFSC Code:</strong>
                                    <p>{{ $trader->bankDetails->ifsc_code }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Statutory Details -->
                @if ($trader->statutoryDetails)
                    <div class="card mb-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0"><i class="fas fa-file-alt me-2"></i>Statutory Details</h5>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>PAN:</strong>
                                    <p>{{ $trader->statutoryDetails->pan ?? 'N/A' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <strong>Aadhaar:</strong>
                                    <p>{{ $trader->statutoryDetails->aadhaar ? '****-****-' . substr($trader->statutoryDetails->aadhaar, -4) : 'N/A' }}
                                    </p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>GST Number:</strong>
                                    <p>{{ $trader->statutoryDetails->gst_number ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Right Column -->
            <div class="col-lg-4">
                <!-- Status Card -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Status</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <strong>Profile Status:</strong>
                            <p>
                                @if ($trader->is_approved)
                                    <span class="badge bg-success">
                                        <i class="fas fa-check-circle me-1"></i> Approved
                                    </span>
                                @else
                                    <span class="badge bg-warning text-dark">
                                        <i class="fas fa-clock me-1"></i> Pending Approval
                                    </span>
                                @endif
                            </p>
                        </div>
                        <div class="mb-3">
                            <strong>Account Status:</strong>
                            <p>
                                @if ($trader->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Suspended</span>
                                @endif
                            </p>
                        </div>
                        @if ($trader->approved_by)
                            <div class="mb-3">
                                <strong>Approved By:</strong>
                                <p>{{ $trader->approvedBy->name ?? 'N/A' }}</p>
                            </div>
                        @endif
                        @if ($trader->approved_at)
                            <div class="mb-3">
                                <strong>Approved On:</strong>
                                <p>{{ $trader->approved_at->format('d M Y, h:i A') }}</p>
                            </div>
                        @endif
                        <div class="mb-3">
                            <strong>Registered:</strong>
                            <p>{{ $trader->created_at->format('d M Y, h:i A') }}</p>
                        </div>
                        <div>
                            <strong>Last Updated:</strong>
                            <p>{{ $trader->updated_at->format('d M Y, h:i A') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Profile Image -->
                @if ($trader->profile_image && !empty($trader->profile_image))
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Profile Image</h5>
                        </div>
                        <div class="card-body text-center">
                            <img src="{{ Storage::url($trader->profile_image) }}" alt="{{ $trader->trader_name }}"
                                class="img-fluid rounded" style="max-width: 200px;">
                        </div>
                    </div>
                @endif

                <!-- Actions -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            @if (!$trader->is_approved)
                                <a href="{{ route('admin.approvals.traders.show', $trader) }}" class="btn btn-warning">
                                    <i class="fas fa-clipboard-check me-1"></i> Review Application
                                </a>
                            @endif

                            @if ($trader->is_approved)
                                @if ($trader->is_active)
                                    <form method="POST" action="{{ route('admin.traders.suspend', $trader) }}"
                                        onsubmit="return confirm('Are you sure you want to suspend this trader?')">
                                        @csrf
                                        <button type="submit" class="btn btn-warning w-100">
                                            <i class="fas fa-pause me-1"></i> Suspend Trader
                                        </button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.traders.activate', $trader) }}"
                                        onsubmit="return confirm('Are you sure you want to activate this trader?')">
                                        @csrf
                                        <button type="submit" class="btn btn-success w-100">
                                            <i class="fas fa-play me-1"></i> Activate Trader
                                        </button>
                                    </form>
                                @endif
                            @endif

                            <form method="POST" action="{{ route('admin.traders.delete', $trader) }}"
                                onsubmit="return confirm('Are you sure you want to delete this trader? This action cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100">
                                    <i class="fas fa-trash me-1"></i> Delete Trader
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
