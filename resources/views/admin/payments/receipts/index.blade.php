@extends('admin.layouts.app')

@section('title', 'Payment Receipts - Admin Panel')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0 text-gray-800">Payment Receipts</h1>
                <p class="text-muted mb-0">Manage buyer payment receipts for verification</p>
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
                <ul class="nav nav-tabs card-header-tabs" id="receiptTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link {{ !$status || $status == 'pending' ? 'active' : '' }}"
                            href="{{ route('admin.payments.receipts.index', ['status' => 'pending']) }}">
                            <i class="fas fa-clock"></i> Pending Verification
                            <span class="badge bg-warning ms-1">{{ $statusCounts['pending'] ?? 0 }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $status == 'verified' ? 'active' : '' }}"
                            href="{{ route('admin.payments.receipts.index', ['status' => 'verified']) }}">
                            <i class="fas fa-check"></i> Verified
                            <span class="badge bg-success ms-1">{{ $statusCounts['verified'] ?? 0 }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $status == 'rejected' ? 'active' : '' }}"
                            href="{{ route('admin.payments.receipts.index', ['status' => 'rejected']) }}">
                            <i class="fas fa-times"></i> Rejected
                            <span class="badge bg-danger ms-1">{{ $statusCounts['rejected'] ?? 0 }}</span>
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
                                    placeholder="Search by receipt #, PO #, or buyer..." value="{{ request('search') }}">
                            </div>
                            <button type="submit" class="btn btn-primary mr-2">
                                <i class="fas fa-search"></i> Search
                            </button>
                            @if (request('search'))
                                <a href="{{ route('admin.payments.receipts.index', ['status' => $status]) }}"
                                    class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Clear
                                </a>
                            @endif
                        </form>
                    </div>
                    <div class="col-md-4 text-right">
                        <span class="text-muted">Total: {{ $receipts->total() }} receipts</span>
                    </div>
                </div>

                <!-- Receipts Table -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th>Receipt #</th>
                                <th>Receipt Date</th>
                                <th>Buyer</th>
                                <th>PO #</th>
                                <th>Amount</th>
                                <th>Payment Mode</th>
                                <th>Status</th>
                                <th>Submitted</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($receipts as $receipt)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.payments.receipts.show', $receipt->id) }}"
                                            class="text-primary font-weight-bold">
                                            {{ $receipt->receipt_number }}
                                        </a>
                                    </td>
                                    <td>{{ $receipt->receipt_date ? $receipt->receipt_date->format('d M Y') : 'N/A' }}</td>
                                    <td>
                                        <div>
                                            <strong>{{ $receipt->buyer->name ?? 'N/A' }}</strong><br>
                                            <small class="text-muted">{{ $receipt->buyer->email ?? '' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.provisional-pos.show', $receipt->provisionalPo->id) }}"
                                            target="_blank">
                                            {{ $receipt->provisionalPo->po_number ?? 'N/A' }}
                                        </a>
                                    </td>
                                    <td>₹{{ number_format($receipt->received_amount, 2) }}</td>
                                    <td>{{ ucwords(str_replace('_', ' ', $receipt->payment_mode)) }}</td>
                                    <td>
                                        <span class="badge bg-{{ $receipt->status_badge }}">
                                            {{ $receipt->status_label }}
                                        </span>
                                    </td>
                                    <td>{{ $receipt->submitted_at ? $receipt->submitted_at->format('d M Y') : 'N/A' }}</td>
                                    <td>
                                        <a href="{{ route('admin.payments.receipts.show', $receipt->id) }}"
                                            class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        @if ($receipt->attachment_path)
                                            <a href="{{ route('admin.payments.receipts.download-proof', $receipt->id) }}"
                                                class="btn btn-sm btn-info ml-1" target="_blank">
                                                <i class="fas fa-download"></i>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">No payment receipts found</h5>
                                        <p class="text-muted">
                                            @if (request('search'))
                                                No receipts match your search criteria.
                                            @else
                                                There are currently no {{ $status ?: 'pending' }} payment receipts.
                                            @endif
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if ($receipts->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $receipts->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
