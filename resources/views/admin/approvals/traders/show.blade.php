@extends('admin.layouts.app')

@section('title', 'Review Trader - ' . $trader->trader_name)

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0">Review Trader Application</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.approvals.traders.index') }}">Pending
                                Approvals</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $trader->trader_id }}</li>
                    </ol>
                </nav>
            </div>
            <div>
                <span class="badge bg-warning text-dark fs-6">
                    <i class="bi bi-hourglass-split me-1"></i>
                    {{ $trader->profile_status_name }}
                </span>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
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
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form id="approvalForm" method="POST" action="{{ route('admin.approvals.traders.approve', $trader) }}">
            @csrf
            <div class="row">
                <!-- Left Column -->
                <div class="col-lg-8">
                    <!-- Trader Information -->
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="bi bi-person-badge me-2"></i>Trader Information</h5>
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
                                    <strong>Organization:</strong>
                                    <p>{{ $trader->organization_name ?? 'N/A' }}</p>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Email:</strong>
                                    <p><i class="bi bi-envelope me-1"></i>{{ $trader->email }}</p>
                                </div>
                                <div class="col-md-6">
                                    <strong>Mobile:</strong>
                                    <p><i class="bi bi-phone me-1"></i>{{ $trader->mobile_no }}</p>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <strong>Address:</strong>
                                    <p>{{ $trader->address }}, {{ $trader->city->city_name ?? 'N/A' }},
                                        {{ $trader->state->state_name ?? 'N/A' }} - {{ $trader->pincode }}</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>Registered On:</strong>
                                    <p>{{ $trader->created_at->format('d M Y, h:i A') }}</p>
                                </div>
                                <div class="col-md-6">
                                    <strong>Time Since Registration:</strong>
                                    <p>{{ $trader->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bank Details -->
                    @if ($trader->bankDetails)
                        <div class="card mb-4">
                            <div class="card-header bg-success text-white">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0"><i class="bi bi-bank me-2"></i>Bank Details</h5>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="bank_verified"
                                            id="bank_verified" value="1">
                                        <label class="form-check-label text-white" for="bank_verified">Verified</label>
                                    </div>
                                </div>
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
                                        <p>{{ $trader->bankDetails->branch_name }}</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong>IFSC Code:</strong>
                                        <p>{{ $trader->bankDetails->ifsc_code }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Account Type:</strong>
                                        <p>{{ ucfirst($trader->bankDetails->account_type ?? 'N/A') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Statutory Details -->
                    @if ($trader->statutoryDetails)
                        <div class="card mb-4">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0"><i class="bi bi-file-text me-2"></i>Statutory Details</h5>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <strong>PAN Number:</strong>
                                        <p>{{ $trader->statutoryDetails->pan_number ?? 'N/A' }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>GST Number:</strong>
                                        <p>{{ $trader->statutoryDetails->gst_number ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <strong>FSSAI License:</strong>
                                        <p>{{ $trader->statutoryDetails->fssai_license ?? 'N/A' }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>APMC License:</strong>
                                        <p>{{ $trader->statutoryDetails->apmc_license ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Documents Section -->
                    <div class="card mb-4">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0"><i class="bi bi-file-earmark-pdf me-2"></i>Uploaded Documents</h5>
                        </div>
                        <div class="card-body">
                            @if ($documents['pan_card'])
                                <div class="border rounded p-3 mb-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">
                                                <i class="bi bi-file-earmark-text text-primary me-2"></i>
                                                PAN Card <span class="badge bg-danger">Required</span>
                                            </h6>
                                            <p class="text-muted small mb-2">{{ $documents['pan_card']->file_name }}</p>
                                            <span
                                                class="badge
                                            @if ($documents['pan_card']->verification_status == 1) bg-success
                                            @elseif($documents['pan_card']->verification_status == 2) bg-danger
                                            @else bg-warning text-dark @endif">
                                                {{ $documents['pan_card']->verification_status_name }}
                                            </span>
                                        </div>
                                        <div class="text-end">
                                            <div class="form-check form-switch mb-2">
                                                <input class="form-check-input" type="checkbox" name="pan_verified"
                                                    id="pan_verified" value="1">
                                                <label class="form-check-label" for="pan_verified">Verified</label>
                                            </div>
                                            <a href="{{ route('admin.approvals.traders.documents.view', $documents['pan_card']) }}"
                                                target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye me-1"></i> View
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="alert alert-danger">
                                    <i class="bi bi-exclamation-triangle me-2"></i>PAN Card document not uploaded
                                    (Required)
                                </div>
                            @endif

                            @if ($trader->requiresGstVerification())
                                @if ($documents['gst_certificate'])
                                    <div class="border rounded p-3 mb-3">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1">
                                                    <i class="bi bi-file-earmark-text text-success me-2"></i>
                                                    GST Certificate <span class="badge bg-danger">Required</span>
                                                </h6>
                                                <p class="text-muted small mb-2">
                                                    {{ $documents['gst_certificate']->file_name }}</p>
                                                <span
                                                    class="badge
                                                @if ($documents['gst_certificate']->verification_status == 1) bg-success
                                                @elseif($documents['gst_certificate']->verification_status == 2) bg-danger
                                                @else bg-warning text-dark @endif">
                                                    {{ $documents['gst_certificate']->verification_status_name }}
                                                </span>
                                            </div>
                                            <div class="text-end">
                                                <div class="form-check form-switch mb-2">
                                                    <input class="form-check-input" type="checkbox" name="gst_verified"
                                                        id="gst_verified" value="1">
                                                    <label class="form-check-label" for="gst_verified">Verified</label>
                                                </div>
                                                <a href="{{ route('admin.approvals.traders.documents.view', $documents['gst_certificate']) }}"
                                                    target="_blank" class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-eye me-1"></i> View
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="alert alert-danger">
                                        <i class="bi bi-exclamation-triangle me-2"></i>GST Certificate not uploaded
                                        (Required for
                                        GST registered traders)
                                    </div>
                                @endif
                            @else
                                <div class="alert alert-info">
                                    <i class="bi bi-info-circle me-2"></i>GST Certificate not required for this trader type
                                    (Non-GST Trader)
                                </div>
                            @endif

                            @if ($documents['aadhaar_card'])
                                <div class="border rounded p-3 mb-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">
                                                <i class="bi bi-file-earmark-text text-info me-2"></i>
                                                Aadhaar Card <span class="badge bg-secondary">Optional</span>
                                            </h6>
                                            <p class="text-muted small mb-2">{{ $documents['aadhaar_card']->file_name }}
                                            </p>
                                            <span
                                                class="badge
                                            @if ($documents['aadhaar_card']->verification_status == 1) bg-success
                                            @elseif($documents['aadhaar_card']->verification_status == 2) bg-danger
                                            @else bg-warning text-dark @endif">
                                                {{ $documents['aadhaar_card']->verification_status_name }}
                                            </span>
                                        </div>
                                        <div class="text-end">
                                            <div class="form-check form-switch mb-2">
                                                <input class="form-check-input" type="checkbox" name="aadhaar_verified"
                                                    id="aadhaar_verified" value="1">
                                                <label class="form-check-label" for="aadhaar_verified">Verified</label>
                                            </div>
                                            <a href="{{ route('admin.approvals.traders.documents.view', $documents['aadhaar_card']) }}"
                                                target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye me-1"></i> View
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if ($documents['cancelled_cheque'])
                                <div class="border rounded p-3 mb-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">
                                                <i class="bi bi-file-earmark-text text-secondary me-2"></i>
                                                Cancelled Cheque <span class="badge bg-danger">Required</span>
                                            </h6>
                                            <p class="text-muted small mb-2">
                                                {{ $documents['cancelled_cheque']->file_name }}</p>
                                            <span
                                                class="badge
                                            @if ($documents['cancelled_cheque']->verification_status == 1) bg-success
                                            @elseif($documents['cancelled_cheque']->verification_status == 2) bg-danger
                                            @else bg-warning text-dark @endif">
                                                {{ $documents['cancelled_cheque']->verification_status_name }}
                                            </span>
                                        </div>
                                        <div class="text-end">
                                            <div class="form-check form-switch mb-2">
                                                <input class="form-check-input" type="checkbox" name="cheque_verified"
                                                    id="cheque_verified" value="1">
                                                <label class="form-check-label" for="cheque_verified">Verified</label>
                                            </div>
                                            <a href="{{ route('admin.approvals.traders.documents.view', $documents['cancelled_cheque']) }}"
                                                target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye me-1"></i> View
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="alert alert-danger">
                                    <i class="bi bi-exclamation-triangle me-2"></i>Cancelled Cheque not uploaded (Required)
                                </div>
                            @endif

                            @if ($documents['others']->count() > 0)
                                <h6 class="mt-4 mb-3">Other Documents</h6>
                                @foreach ($documents['others'] as $document)
                                    <div class="border rounded p-3 mb-3">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1">
                                                    <i class="bi bi-file-earmark-text me-2"></i>
                                                    {{ $document->document_type_name }}
                                                </h6>
                                                <p class="text-muted small mb-2">{{ $document->file_name }}</p>
                                                <span
                                                    class="badge
                                                @if ($document->verification_status == 1) bg-success
                                                @elseif($document->verification_status == 2) bg-danger
                                                @else bg-warning text-dark @endif">
                                                    {{ $document->verification_status_name }}
                                                </span>
                                            </div>
                                            <div class="text-end">
                                                <a href="{{ route('admin.approvals.traders.documents.view', $document) }}"
                                                    target="_blank" class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-eye me-1"></i> View
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-lg-4">
                    <!-- Admin Remarks -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-chat-square-text me-2"></i>Admin Remarks</h5>
                        </div>
                        <div class="card-body">
                            <textarea class="form-control" name="admin_remarks" rows="5" placeholder="Add your remarks here..."></textarea>
                            <small class="text-muted">These remarks will be stored for internal reference.</small>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="card">
                        <div class="card-header bg-dark text-white">
                            <h5 class="mb-0"><i class="bi bi-gear me-2"></i>Actions</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                @if ($trader->profile_status === \App\Models\Trader::PROFILE_UNDER_REVIEW)
                                    <button type="submit" class="btn btn-success btn-lg">
                                        <i class="bi bi-check-circle me-2"></i>Approve Trader
                                    </button>
                                    <button type="button" class="btn btn-danger btn-lg" data-bs-toggle="modal"
                                        data-bs-target="#rejectModal">
                                        <i class="bi bi-x-circle me-2"></i>Reject Trader
                                    </button>
                                @elseif($trader->profile_status === \App\Models\Trader::PROFILE_APPROVED)
                                    <form method="POST"
                                        action="{{ route('admin.approvals.traders.disable', $trader) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-warning btn-lg text-dark"
                                            onclick="return confirm('Disable this trader? They will be prevented from accessing trading features until reactivated.');">
                                            <i class="bi bi-slash-circle me-2"></i>Disable Trader
                                        </button>
                                    </form>
                                @elseif(!$trader->is_active)
                                    <form method="POST" action="{{ route('traders.activate', $trader) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-lg"
                                            onclick="return confirm('Reactivate this trader? They will regain access to trading features.');">
                                            <i class="bi bi-check-circle me-2"></i>Reactivate Trader
                                        </button>
                                    </form>
                                @endif
                                <form method="POST"
                                    action="{{ route('admin.approvals.traders.impersonate', $trader) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-primary">
                                        <i class="bi bi-box-arrow-in-right me-2"></i>Login as Trader
                                    </button>
                                </form>
                                @if (session('impersonator_admin_id'))
                                    <form method="POST"
                                        action="{{ route('admin.approvals.traders.stop-impersonation') }}">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-secondary">
                                            <i class="bi bi-box-arrow-left me-2"></i>Return to Admin
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('admin.approvals.traders.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left me-2"></i>Back to List
                                </a>
                            </div>

                            <hr>

                            <div class="alert alert-info small mb-0">
                                <i class="bi bi-info-circle me-2"></i>
                                <strong>Approval Checklist:</strong>
                                <ul class="mb-0 mt-2">
                                    <li>Verify bank account details</li>
                                    <li>Validate PAN card</li>
                                    @if ($trader->requiresGstVerification())
                                        <li>Verify GST certificate</li>
                                    @endif
                                    <li>Check cancelled cheque</li>
                                    <li>Review all documents</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Reject Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.approvals.traders.reject', $trader) }}">
                    @csrf
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title" id="rejectModalLabel">
                            <i class="bi bi-x-circle me-2"></i>Reject Trader Application
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            Are you sure you want to reject this trader application?
                        </div>
                        <div class="mb-3">
                            <label for="rejection_reason" class="form-label">Rejection Reason <span
                                    class="text-danger">*</span></label>
                            <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="4" required
                                placeholder="Please provide a detailed reason for rejection..."></textarea>
                            <small class="text-muted">This reason will be sent to the trader via email.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-x-circle me-2"></i>Confirm Rejection
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Form validation before submission
            document.getElementById('approvalForm')?.addEventListener('submit', function(e) {
                const bankChecked = document.getElementById('bank_verified').checked;
                const panChecked = document.getElementById('pan_verified').checked;
                const chequeChecked = document.getElementById('cheque_verified').checked;
                const gstRequired = @json($trader->requiresGstVerification());
                const gstChecked = document.getElementById('gst_verified')?.checked;

                let errors = [];

                if (!bankChecked) errors.push('Bank details must be verified');
                if (!panChecked) errors.push('PAN card must be verified');
                if (!chequeChecked) errors.push('Cancelled cheque must be verified');
                if (gstRequired && !gstChecked) errors.push('GST certificate must be verified');

                if (errors.length > 0) {
                    e.preventDefault();
                    alert('Please verify all required items:\n\n' + errors.join('\n'));
                    return false;
                }

                return confirm(
                    'Are you sure you want to approve this trader? This action will allow them to start trading on the platform.'
                    );
            });
        </script>
    @endpush
@endsection
