@extends('admin.layouts.app')

@section('title', 'Approved Traders')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Approved Traders</h1>
            <p class="text-muted mb-0">List of all approved trader registrations</p>
        </div>
        <div>
            <a href="{{ route('admin.approvals.traders.index') }}" class="btn btn-primary">
                Back to Pending
            </a>
        </div>
    </div>

    <!-- Search -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.approvals.traders.approved') }}">
                <div class="row g-3">
                    <div class="col-md-10">
                        <input type="text" class="form-control" name="search" value="{{ request('search') }}"
                            placeholder="Search by name, email, ID, mobile...">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            Search
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Approved Traders Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                Approved Traders ({{ $approvedTraders->total() }})
            </h5>
            <a href="{{ route('admin.approvals.traders.rejected') }}" class="btn btn-sm btn-outline-danger">
                View Rejected
            </a>
        </div>
        <div class="card-body p-0">
            @if($approvedTraders->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Trader ID</th>
                            <th>Trader Details</th>
                            <th>User Type</th>
                            <th>Contact</th>
                            <th>Location</th>
                            <th>Approved By</th>
                            <th>Approved On</th>
                            <th>Rating</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($approvedTraders as $trader)
                        <tr>
                            <td>
                                <strong class="text-success">{{ $trader->trader_id }}</strong>
                            </td>
                            <td>
                                <div>
                                    <strong>{{ $trader->trader_name }}</strong>
                                    @if($trader->organization_name)
                                    <br><small class="text-muted">{{ $trader->organization_name }}</small>
                                    @endif
                                    @if($trader->gst_number)
                                    <br><small class="badge bg-info">GST: {{ $trader->gst_number }}</small>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span
                                    class="badge @if($trader->user_type == 2) bg-success @elseif($trader->user_type == 3) bg-primary @elseif($trader->user_type == 4) bg-warning text-dark @else bg-info @endif">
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
                                @if($trader->rating > 0)
                                <div class="text-warning">
                                    <i class="bi bi-star-fill"></i> {{ number_format($trader->rating, 1) }}
                                </div>
                                @else
                                <span class="text-muted">New</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.approvals.traders.show', $trader) }}"
                                    class="btn btn-sm btn-outline-primary">
                                    View
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-3">
                {{ $approvedTraders->links() }}
            </div>
            @else
            <div class="text-center py-5">
                <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                <h5 class="text-muted mt-3">No Approved Traders</h5>
                <p class="text-muted">No traders have been approved yet.</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection