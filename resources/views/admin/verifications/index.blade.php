@extends('admin.layouts.app')

@section('title', 'Verifications Management')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0">Verifications Management</h1>
                <p class="text-muted mb-0">Manage trader document and bank detail verifications</p>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Filters -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.verifications.index') }}">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="">All Status</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending
                                </option>
                                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved
                                </option>
                                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected
                                </option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Type</label>
                            <select name="type" class="form-select">
                                <option value="">All Types</option>
                                <option value="bank_details" {{ request('type') == 'bank_details' ? 'selected' : '' }}>Bank
                                    Details</option>
                                <option value="documents" {{ request('type') == 'documents' ? 'selected' : '' }}>Documents
                                </option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Search</label>
                            <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                                placeholder="Trader name, ID...">
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="fas fa-search me-1"></i> Filter
                            </button>
                            <a href="{{ route('admin.verifications.index') }}" class="btn btn-secondary">
                                <i class="fas fa-redo me-1"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Verifications Table -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    Verifications List ({{ $verifications->count() ?? count($verifications) }})
                </h5>
            </div>
            <div class="card-body p-0">
                @if ($verifications && count($verifications) > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Trader Name</th>
                                    <th>Verification Type</th>
                                    <th>Status</th>
                                    <th>Submitted At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($verifications as $verification)
                                    <tr>
                                        <td>
                                            <strong class="text-primary">#{{ $verification['id'] }}</strong>
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $verification['trader_name'] }}</strong>
                                            </div>
                                        </td>
                                        <td>
                                            <span
                                                class="badge
                                                @if ($verification['type'] == 'Bank Details') bg-info
                                                @elseif($verification['type'] == 'Documents') bg-primary
                                                @else bg-secondary @endif">
                                                {{ $verification['type'] }}
                                            </span>
                                        </td>
                                        <td>
                                            @if ($verification['status'] == 'approved')
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check-circle me-1"></i> Approved
                                                </span>
                                            @elseif($verification['status'] == 'rejected')
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-times-circle me-1"></i> Rejected
                                                </span>
                                            @elseif($verification['status'] == 'pending')
                                                <span class="badge bg-warning text-dark">
                                                    <i class="fas fa-clock me-1"></i> Pending
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">{{ $verification['status'] }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="small">
                                                {{ \Carbon\Carbon::parse($verification['submitted_at'])->format('d M Y') }}
                                                <br><span
                                                    class="text-muted">{{ \Carbon\Carbon::parse($verification['submitted_at'])->diffForHumans() }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-sm btn-outline-success"
                                                    onclick="approveVerification({{ $verification['id'] }})"
                                                    title="Approve">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger"
                                                    onclick="rejectVerification({{ $verification['id'] }})" title="Reject">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-file-signature text-muted" style="font-size: 3rem;"></i>
                        <h5 class="text-muted mt-3">No Verifications Found</h5>
                        <p class="text-muted">
                            @if (request()->hasAny(['status', 'type', 'search']))
                                No verifications match your filter criteria. Try adjusting your filters.
                            @else
                                No verification requests have been submitted yet.
                            @endif
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Approve Verification Modal -->
    <div class="modal fade" id="approveModal" tabindex="-1" aria-labelledby="approveModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="approveModalLabel">Approve Verification</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="approveForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <p>Are you sure you want to approve this verification?</p>
                        <div class="mb-3">
                            <label for="approve_notes" class="form-label">Notes (Optional)</label>
                            <textarea class="form-control" id="approve_notes" name="notes" rows="3"
                                placeholder="Add any approval notes..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Approve</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Reject Verification Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="rejectModalLabel">Reject Verification</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="rejectForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <p>Are you sure you want to reject this verification?</p>
                        <div class="mb-3">
                            <label for="reject_reason" class="form-label">Reason for Rejection <span
                                    class="text-danger">*</span></label>
                            <textarea class="form-control" id="reject_reason" name="reason" rows="3"
                                placeholder="Please provide a reason for rejection..." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Reject</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function approveVerification(id) {
                const form = document.getElementById('approveForm');
                form.action = `{{ url('admin/verifications') }}/${id}/approve`;
                new bootstrap.Modal(document.getElementById('approveModal')).show();
            }

            function rejectVerification(id) {
                const form = document.getElementById('rejectForm');
                form.action = `{{ url('admin/verifications') }}/${id}/reject`;
                new bootstrap.Modal(document.getElementById('rejectModal')).show();
            }
        </script>
    @endpush
@endsection
