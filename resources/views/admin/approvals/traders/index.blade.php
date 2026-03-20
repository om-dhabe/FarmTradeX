@extends('admin.layouts.app')

@section('title', 'Pending Trader Approvals')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Pending Trader Approvals</h1>
            <p class="text-muted mb-0">Review and approve/reject trader registration applications</p>
        </div>
        <div>
            <span class="badge bg-warning text-dark fs-6">
                <i class="bi bi-clock-history me-1"></i>
                {{ $counts['pending'] }} Pending
            </span>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Pending Review</h6>
                            <h3 class="mb-0">{{ $counts['pending'] }}</h3>
                        </div>
                        <div class="text-warning">
                            <i class="bi bi-hourglass-split" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Approved</h6>
                            <h3 class="mb-0">{{ $counts['approved'] }}</h3>
                        </div>
                        <div class="text-success">
                            <i class="bi bi-check-circle" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-danger">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Rejected</h6>
                            <h3 class="mb-0">{{ $counts['rejected'] }}</h3>
                        </div>
                        <div class="text-danger">
                            <i class="bi bi-x-circle" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.approvals.traders.index') }}">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="search" class="form-label">Search</label>
                        <input type="text" class="form-control" id="search" name="search"
                            value="{{ request('search') }}" placeholder="Name, Email, ID, Mobile...">
                    </div>
                    <div class="col-md-3">
                        <label for="user_type" class="form-label">User Type</label>
                        <select class="form-select" id="user_type" name="user_type">
                            <option value="">All Types</option>
                            @foreach(\App\Models\Trader::getUserTypes() as $value => $label)
                            <option value="{{ $value }}" {{ request('user_type')==$value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="date_from" class="form-label">Date From</label>
                        <input type="date" class="form-control" id="date_from" name="date_from"
                            value="{{ request('date_from') }}">
                    </div>
                    <div class="col-md-2">
                        <label for="date_to" class="form-label">Date To</label>
                        <input type="date" class="form-control" id="date_to" name="date_to"
                            value="{{ request('date_to') }}">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="bi bi-search me-1"></i> Filter
                        </button>
                        <a href="{{ route('admin.approvals.traders.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Pending Traders Table -->
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Pending Traders ({{ $pendingTraders->total() }})</h5>
                <div>
                    <a href="{{ route('admin.approvals.traders.approved') }}" class="btn btn-sm btn-outline-success">
                        <i class="bi bi-check-circle me-1"></i> View Approved
                    </a>
                    <a href="{{ route('admin.approvals.traders.rejected') }}" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-x-circle me-1"></i> View Rejected
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            @if($pendingTraders->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;">
                                <input type="checkbox" id="selectAll" class="form-check-input">
                            </th>
                            <th>Trader ID</th>
                            <th>Trader Details</th>
                            <th>User Type</th>
                            <th>Contact</th>
                            <th>Location</th>
                            <th>Documents</th>
                            <th>Registered</th>
                            <th style="width: 200px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendingTraders as $trader)
                        <tr>
                            <td>
                                <input type="checkbox" name="trader_ids[]" value="{{ $trader->id }}"
                                    class="form-check-input trader-checkbox">
                            </td>
                            <td>
                                <strong class="text-primary">{{ $trader->trader_id }}</strong>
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
                                    <i class="bi bi-phone me-1"></i> {{ $trader->mobile }}
                                </div>
                            </td>
                            <td>
                                <div class="small">
                                    {{ $trader->city->city_name ?? 'N/A' }},
                                    {{ $trader->state->state_name ?? 'N/A' }}
                                </div>
                            </td>
                            <td>
                                @php
                                $verifiedDocs = $trader->documents->where('verification_status', 1)->count();
                                $totalDocs = $trader->documents->count();
                                $percentage = $totalDocs > 0 ? ($verifiedDocs / $totalDocs) * 100 : 0;
                                @endphp
                                <div class="d-flex align-items-center">
                                    <div class="progress flex-grow-1 me-2" style="height: 20px;">
                                        <div class="progress-bar bg-success" role="progressbar"
                                            style="width: {{ $percentage }}%;" aria-valuenow="{{ $verifiedDocs }}"
                                            aria-valuemin="0" aria-valuemax="{{ $totalDocs }}">
                                            {{ $verifiedDocs }}/{{ $totalDocs }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <small class="text-muted">
                                    {{ $trader->created_at->diffForHumans() }}
                                </small>
                            </td>
                            <td>
                                <a href="{{ route('admin.approvals.traders.show', $trader) }}"
                                    class="btn btn-sm btn-primary">
                                    <i class="bi bi-eye me-1"></i> Review
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="p-3">
                {{ $pendingTraders->links() }}
            </div>
            @else
            <div class="text-center py-5">
                <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                <h5 class="text-muted mt-3">No Pending Approvals</h5>
                <p class="text-muted">All trader applications have been processed.</p>
            </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Select all checkboxes
    document.getElementById('selectAll')?.addEventListener('change', function () {
        const checkboxes = document.querySelectorAll('.trader-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
    });
</script>
@endpush
@endsection