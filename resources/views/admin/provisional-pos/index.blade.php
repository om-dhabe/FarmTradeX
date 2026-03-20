@extends('admin.layouts.app')

@section('title', 'Provisional POs - Admin Panel')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0 text-gray-800">Provisional Purchase Orders</h1>
                <p class="text-muted mb-0">Manage buyer provisional POs for approval and verification</p>
            </div>
            <div>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <!-- Status Tabs -->
        <div class="card shadow mb-4">
            <div class="card-header">
                <ul class="nav nav-tabs card-header-tabs" id="poTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link {{ !$status || $status == 'pending' ? 'active' : '' }}"
                            href="{{ route('admin.provisional-pos.index', ['status' => 'pending']) }}">
                            <i class="fas fa-clock"></i> Pending Approval
                            <span class="badge badge-warning ml-1">{{ $statusCounts['pending'] ?? 0 }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $status == 'approved' ? 'active' : '' }}"
                            href="{{ route('admin.provisional-pos.index', ['status' => 'approved']) }}">
                            <i class="fas fa-check"></i> Approved
                            <span class="badge badge-info ml-1">{{ $statusCounts['approved'] ?? 0 }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $status == 'payment_submitted' ? 'active' : '' }}"
                            href="{{ route('admin.provisional-pos.index', ['status' => 'payment_submitted']) }}">
                            <i class="fas fa-credit-card"></i> Payment Submitted
                            <span class="badge badge-primary ml-1">{{ $statusCounts['payment_submitted'] ?? 0 }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $status == 'rejected' ? 'active' : '' }}"
                            href="{{ route('admin.provisional-pos.index', ['status' => 'rejected']) }}">
                            <i class="fas fa-times"></i> Rejected
                            <span class="badge badge-danger ml-1">{{ $statusCounts['rejected'] ?? 0 }}</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="card-body">
                <!-- Search and Filters -->
                <div class="row mb-3">
                    <div class="col-md-8">
                        <form method="GET" class="form-inline">
                            <div class="form-group mr-2">
                                <input type="text" name="search" class="form-control"
                                    placeholder="Search by PO # or buyer name..." value="{{ request('search') }}">
                            </div>
                            <button type="submit" class="btn btn-primary mr-2">
                                <i class="fas fa-search"></i> Search
                            </button>
                            @if (request('search'))
                                <a href="{{ route('admin.provisional-pos.index', ['status' => $status]) }}"
                                    class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Clear
                                </a>
                            @endif
                        </form>
                    </div>
                    <div class="col-md-4 text-right">
                        <span class="text-muted">Total: {{ $provisionalPOs->total() }} POs</span>
                    </div>
                </div>

                <!-- POs Table -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th>PO #</th>
                                <th>PO Date</th>
                                <th>Buyer</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Expires</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($provisionalPOs as $po)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.provisional-pos.show', $po->id) }}"
                                            class="font-weight-bold">
                                            {{ $po->po_number }}
                                        </a>
                                    </td>
                                    <td>{{ $po->po_date ? $po->po_date->format('d M Y') : 'N/A' }}</td>
                                    <td>
                                        <div>
                                            <strong>{{ $po->buyer->name ?? 'N/A' }}</strong><br>
                                            <small class="text-muted">{{ $po->buyer->email ?? '' }}</small>
                                        </div>
                                    </td>
                                    <td>₹{{ number_format((float) $po->total_amount, 2) }}</td>
                                    <td>
                                        <span class="badge badge-{{ $po->status_badge }} px-3 py-2" style="font-size: 0.875rem; font-weight: 600;">
                                            <i class="fas fa-circle mr-1" style="font-size: 0.5rem;"></i>{{ $po->status_label }}
                                        </span>
                                    </td>
                                    <td>
                                        @if ($po->expires_at)
                                            @if ($po->isExpired())
                                                <span class="text-danger">{{ $po->expires_at->format('d M Y') }}</span>
                                            @else
                                                {{ $po->expires_at->format('d M Y') }}
                                            @endif
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.provisional-pos.show', $po->id) }}"
                                            class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        @if ($po->pdf_path)
                                            <a href="{{ route('admin.provisional-pos.download-pdf', $po->id) }}"
                                                class="btn btn-sm btn-info ml-1" target="_blank">
                                                <i class="fas fa-download"></i> PDF
                                            </a>
                                        @endif
                                        @if ($po->isPendingApproval())
                                            <form method="POST"
                                                action="{{ route('admin.provisional-pos.approve', $po->id) }}"
                                                style="display: inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success ml-1"
                                                    title="Approve PO">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                            <button type="button" class="btn btn-sm btn-danger ml-1" title="Reject PO"
                                                onclick="rejectPO({{ $po->id }}, '{{ $po->po_number }}')">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        @elseif($po->isPaymentSubmitted())
                                            <a href="{{ route('admin.payments.receipts.show', $po->buyerPaymentReceipt->id ?? 0) }}"
                                                class="btn btn-sm btn-warning ml-1" title="Review Payment">
                                                <i class="fas fa-credit-card"></i>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">No provisional POs found</h5>
                                        <p class="text-muted">
                                            @if (request('search'))
                                                No POs match your search criteria.
                                            @else
                                                There are currently no {{ $status ?: 'pending' }} provisional POs.
                                            @endif
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if ($provisionalPOs->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $provisionalPOs->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Reject PO Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reject Provisional PO</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <form id="rejectForm" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>Rejection Reason <span class="text-danger">*</span></label>
                            <textarea name="rejection_reason" class="form-control" rows="4" required
                                placeholder="Please provide a detailed reason for rejecting this PO..."></textarea>
                        </div>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            Rejecting this PO will prevent the buyer from proceeding with this purchase order.
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" form="rejectForm" class="btn btn-danger">Reject PO</button>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
        <style>
            /* Enhanced Status Badge Styles */
            .badge {
                border-radius: 6px;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            }
            
            .badge-warning {
                background-color: #ffc107 !important;
                color: #000 !important;
            }
            
            .badge-info {
                background-color: #17a2b8 !important;
                color: #fff !important;
            }
            
            .badge-primary {
                background-color: #007bff !important;
                color: #fff !important;
            }
            
            .badge-success {
                background-color: #28a745 !important;
                color: #fff !important;
            }
            
            .badge-danger {
                background-color: #dc3545 !important;
                color: #fff !important;
            }
            
            .badge-secondary {
                background-color: #6c757d !important;
                color: #fff !important;
            }
            
            /* Table hover effect */
            .table-hover tbody tr:hover {
                background-color: #f8f9fa;
            }
            
            /* Status column specific styling */
            td .badge {
                display: inline-block;
                min-width: 150px;
                text-align: center;
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            function rejectPO(poId, poNumber) {
                // Set the form action
                document.getElementById('rejectForm').action = `/admin/provisional-pos/${poId}/reject`;

                // Update modal title
                document.querySelector('#rejectModal .modal-title').textContent = `Reject PO ${poNumber}`;

                // Show modal
                $('#rejectModal').modal('show');
            }
        </script>
    @endpush
@endsection
