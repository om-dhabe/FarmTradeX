@extends('admin.layouts.app')

@section('title', 'Rejected Traders')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Rejected Traders</h1>
            <p class="text-muted mb-0">List of all rejected trader registrations</p>
        </div>
        <div>
            <a href="{{ route('admin.approvals.traders.index') }}" class="btn btn-primary">
                <i class="bi bi-arrow-left me-1"></i> Back to Pending
            </a>
        </div>
    </div>

    <!-- Search -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.approvals.traders.rejected') }}">
                <div class="row g-3">
                    <div class="col-md-10">
                        <input type="text" class="form-control" name="search" value="{{ request('search') }}"
                            placeholder="Search by name, email, ID, mobile...">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Search</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Rejected Traders Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Rejected Traders ({{ $rejectedTraders->total() }})</h5>
            <a href="{{ route('admin.approvals.traders.approved') }}" class="btn btn-sm btn-outline-success">View
                Approved</a>
        </div>
        <div class="card-body p-0">
            @if($rejectedTraders->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Trader ID</th>
                            <th>Trader Details</th>
                            <th>User Type</th>
                            <th>Contact</th>
                            <th>Location</th>
                            <th>Rejection Reason</th>
                            <th>Rejected By</th>
                            <th>Rejected On</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rejectedTraders as $trader)
                        <tr>
                            <td>
                                <strong class="text-danger">{{ $trader->trader_id }}</strong>
                            </td>
                            <td>
                                <div>
                                    <strong>{{ $trader->trader_name }}</strong>
                                    @if($trader->organization_name)
                                    <br><small class="text-muted">{{ $trader->organization_name
                                        }}</small>
                                    @endif
                                    @if($trader->gst_number)
                                    <br><small class="badge bg-info">GST: {{ $trader->gst_number
                                        }}</small>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="badge
                                        @if($trader->user_type == 2) bg-success
                                        @elseif($trader->user_type == 3) bg-primary
                                        @elseif($trader->user_type == 4) bg-warning text-dark
                                        @else bg-info
                                        @endif">
                                    {{ $trader->user_type_name }}
                                </span>
                            </td>
                            <td>
                                <div class="small">
                                    <i class="bi bi-envelope me-1"></i> {{ $trader->email }}<br>
                                    <i class="bi bi-phone me-1"></i> {{ $trader->mobile_no }}
                                </div>
                            </td>
                            <td>
                                <div class="small">
                                    {{ $trader->city->city_name ?? 'N/A' }},
                                    {{ $trader->state->state_name ?? 'N/A' }}
                                </div>
                            </td>
                            <td>
                                @if($trader->rejection_reason)
                                <div class="small" style="max-width: 250px;">
                                    <span class="text-danger">
                                        <i class="bi bi-exclamation-triangle me-1"></i>
                                        {{ Str::limit($trader->rejection_reason, 80) }}
                                    </span>
                                    @if(strlen($trader->rejection_reason) > 80)
                                    <br>
                                    <a href="#" class="text-primary" data-bs-toggle="modal"
                                        data-bs-target="#reasonModal{{ $trader->id }}">
                                        Read more...
                                    </a>
                                    @endif
                                </div>

                                <!-- Reason Modal -->
                                <div class="modal fade" id="reasonModal{{ $trader->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title">Rejection Reason</h5>
                                                <button type="button" class="btn-close btn-close-white"
                                                    data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p><strong>Trader:</strong> {{ $trader->trader_name
                                                    }} ({{
                                                    $trader->trader_id }})</p>
                                                <hr>
                                                <p class="mb-0">{{ $trader->rejection_reason }}</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @else
                                <span class="text-muted">No reason provided</span>
                                @endif
                            </td>
                            <td>
                                @if($trader->approvedBy)
                                <div class="small">
                                    <strong>{{ $trader->approvedBy->name }}</strong>
                                    <br><span class="text-muted">Admin</span>
                                </div>
                                @else
                                <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td>
                                @if($trader->approved_at)
                                <div class="small">
                                    {{ $trader->approved_at->format('d M Y') }}
                                    <br><span class="text-muted">{{ $trader->approved_at->diffForHumans() }}</span>
                                </div>
                                @else
                                <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.approvals.traders.show', $trader) }}"
                                    class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye me-1"></i> View
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="p-3">
                {{ $rejectedTraders->links() }}
            </div>
            @else
            <div class="text-center py-5">
                <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                <h5 class="text-muted mt-3">No Rejected Traders</h5>
                <p class="text-muted">No trader applications have been rejected.</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection