@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="bi bi-person-circle me-2"></i>My Profile</h2>
                    <a href="{{ route('trader.profile.edit') }}" class="btn btn-primary">
                        <i class="bi bi-pencil me-1"></i>Edit Profile
                    </a>
                </div>

                <!-- Profile Status -->
                <div
                    class="alert alert-{{ $trader->is_approved ? 'success' : ($trader->profile_status == App\Models\Trader::PROFILE_REJECTED ? 'danger' : 'warning') }}">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-{{ $trader->is_approved ? 'check-circle' : 'hourglass-split' }} fs-4 me-3"></i>
                        <div>
                            <strong>Profile Status:</strong> {{ $trader->getProfileStatusNameAttribute() }}
                            @if ($trader->status_remark)
                                <br><small>{{ $trader->status_remark }}</small>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Personal Information -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-person me-2"></i>Personal Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-3">
                                @if ($trader->profile_image)
                                    <img src="{{ Storage::url($trader->profile_image) }}" alt="Profile"
                                        class="img-fluid rounded">
                                @else
                                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded"
                                        style="height: 150px;">
                                        <i class="bi bi-person-circle" style="font-size: 5rem;"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-9">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="200">Trader ID:</th>
                                        <td>{{ $trader->trader_id }}</td>
                                    </tr>
                                    <tr>
                                        <th>Full Name:</th>
                                        <td>{{ $trader->trader_name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Email:</th>
                                        <td>
                                            {{ $trader->email }}
                                            @if ($trader->email_verified)
                                                <span class="badge bg-success ms-2">Verified</span>
                                            @else
                                                <span class="badge bg-warning ms-2">Not Verified</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Mobile:</th>
                                        <td>
                                            +{{ $trader->mobile_no_cc }} {{ $trader->mobile_no }}
                                            @if ($trader->mobile_no_verified)
                                                <span class="badge bg-success ms-2">Verified</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @if ($trader->whatsapp_no)
                                        <tr>
                                            <th>WhatsApp:</th>
                                            <td>+{{ $trader->whatsapp_no_cc }} {{ $trader->whatsapp_no }}</td>
                                        </tr>
                                    @endif
                                    <tr>
                                        <th>User Type:</th>
                                        <td><span class="badge bg-info">{{ $trader->user_type_name }}</span></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Organization Information -->
                @if ($trader->organization_name || $trader->gst_number)
                    <div class="card mb-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0"><i class="bi bi-building me-2"></i>Organization Information</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-borderless">
                                @if ($trader->organization_name)
                                    <tr>
                                        <th width="200">Organization Name:</th>
                                        <td>{{ $trader->organization_name }}</td>
                                    </tr>
                                @endif
                                @if ($trader->gst_number)
                                    <tr>
                                        <th>GST Number:</th>
                                        <td>{{ $trader->gst_number }}</td>
                                    </tr>
                                @endif
                                @if ($trader->person_name)
                                    <tr>
                                        <th>Contact Person:</th>
                                        <td>{{ $trader->person_name }}</td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                    </div>
                @endif

                <!-- Address Information -->
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="bi bi-geo-alt me-2"></i>Address Information</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <th width="200">Address:</th>
                                <td>{{ $trader->address }}</td>
                            </tr>
                            <tr>
                                <th>City:</th>
                                <td>{{ $trader->city ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>State:</th>
                                <td>{{ $trader->state->state_name ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Country:</th>
                                <td>{{ $trader->country->country_name ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Pincode:</th>
                                <td>{{ $trader->pincode }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Bank Details -->
                @if ($trader->bankDetails)
                    <div class="card mb-4">
                        <div class="card-header bg-warning">
                            <h5 class="mb-0"><i class="bi bi-bank me-2"></i>Bank Details</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="200">Bank Name:</th>
                                    <td>{{ $trader->bankDetails->bank_name }}</td>
                                </tr>
                                <tr>
                                    <th>Account Holder:</th>
                                    <td>{{ $trader->bankDetails->account_holder_name }}</td>
                                </tr>
                                <tr>
                                    <th>Account Number:</th>
                                    <td>{{ $trader->bankDetails->getMaskedAccountNumberAttribute() }}</td>
                                </tr>
                                <tr>
                                    <th>IFSC Code:</th>
                                    <td>{{ $trader->bankDetails->ifsc_code }}</td>
                                </tr>
                                <tr>
                                    <th>Verification Status:</th>
                                    <td>
                                        @if ($trader->bankDetails->account_verified)
                                            <span class="badge bg-success">Verified</span>
                                        @else
                                            <span class="badge bg-warning">Pending Verification</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                @endif

                <!-- Documents -->
                @if ($trader->documents->count() > 0)
                    <div class="card mb-4">
                        <div class="card-header bg-dark text-white">
                            <h5 class="mb-0"><i class="bi bi-file-earmark-text me-2"></i>Uploaded Documents</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Document Type</th>
                                            <th>Document Number</th>
                                            <th>Status</th>
                                            <th>Uploaded</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($trader->documents as $document)
                                            <tr>
                                                <td>{{ $document->getDocumentTypeNameAttribute() }}</td>
                                                <td>{{ $document->document_number ?? 'N/A' }}</td>
                                                <td>
                                                    @if ($document->verification_status == App\Models\TraderDocument::STATUS_VERIFIED)
                                                        <span class="badge bg-success">Verified</span>
                                                    @elseif($document->verification_status == App\Models\TraderDocument::STATUS_REJECTED)
                                                        <span class="badge bg-danger">Rejected</span>
                                                    @else
                                                        <span class="badge bg-warning">Pending</span>
                                                    @endif
                                                </td>
                                                <td>{{ $document->created_at->format('d M Y') }}</td>
                                                <td>
                                                    @if ($document->file_path)
                                                        <a href="{{ Storage::url($document->file_path) }}" target="_blank"
                                                            class="btn btn-sm btn-outline-primary">
                                                            <i class="bi bi-eye"></i> View
                                                        </a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="text-center">
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Back to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
