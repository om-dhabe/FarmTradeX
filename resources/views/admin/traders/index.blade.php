@extends('admin.layouts.app')

@section('title', 'Traders Management')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0">Traders Management</h1>
                <p class="text-muted mb-0">Manage all registered traders</p>
            </div>
            <div>
                <a href="{{ route('admin.traders.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>
                    Add New Trader
                </a>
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
                <form method="GET" action="{{ route('admin.traders.index') }}">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="">All Status</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending
                                </option>
                                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved
                                </option>
                                <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended
                                </option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Country</label>
                            <select name="country_id" id="country_id" class="form-select">
                                <option value="">All Countries</option>
                                @foreach ($countries as $country)
                                    <option value="{{ $country->id }}"
                                        {{ request('country_id') == $country->id ? 'selected' : '' }}>
                                        {{ $country->country_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">State</label>
                            <select name="state_id" id="state_id" class="form-select">
                                <option value="">All States</option>
                                @foreach ($states as $state)
                                    <option value="{{ $state->id }}"
                                        {{ request('state_id') == $state->id ? 'selected' : '' }}>
                                        {{ $state->state_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Search</label>
                            <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                                placeholder="Name, Email, ID...">
                        </div>
                        <div class="col-md-12 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="fas fa-search me-1"></i> Filter
                            </button>
                            <a href="{{ route('admin.traders.index') }}" class="btn btn-secondary">
                                <i class="fas fa-redo me-1"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Traders Table -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    Traders List ({{ $traders->total() }})
                </h5>
            </div>
            <div class="card-body p-0">
                @if ($traders->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Trader ID</th>
                                    <th>Name / Organization</th>
                                    <th>User Type</th>
                                    <th>Contact</th>
                                    <th>Location</th>
                                    <th>Status</th>
                                    <th>Registered</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($traders as $trader)
                                    <tr>
                                        <td>
                                            <strong class="text-primary">{{ $trader->trader_id }}</strong>
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $trader->trader_name }}</strong>
                                                @if ($trader->organization_name)
                                                    <br><small class="text-muted">{{ $trader->organization_name }}</small>
                                                @endif
                                                @if ($trader->gst_number)
                                                    <br><small class="badge bg-info">GST: {{ $trader->gst_number }}</small>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <span
                                                class="badge
                                    @if ($trader->user_type == 2) bg-success
                                    @elseif($trader->user_type == 3) bg-primary
                                    @elseif($trader->user_type == 4) bg-warning text-dark
                                    @else bg-info @endif">
                                                {{ $trader->user_type_name }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="small">
                                                <i class="fas fa-envelope me-1"></i> {{ $trader->email }}
                                                <br><i class="fas fa-phone me-1"></i> {{ $trader->mobile_no }}
                                            </div>
                                        </td>
                                        <td>
                                            <div class="small">
                                                {{ $trader->city->city_name ?? 'N/A' }},
                                                {{ $trader->state->state_name ?? 'N/A' }}
                                                <br>{{ $trader->country->country_name ?? 'N/A' }}
                                            </div>
                                        </td>
                                        <td>
                                            @if ($trader->status == 'approved')
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check-circle me-1"></i> Approved
                                                </span>
                                                @if ($trader->is_active)
                                                    <br><span class="badge bg-success mt-1">Active</span>
                                                @else
                                                    <br><span class="badge bg-danger mt-1">Suspended</span>
                                                @endif
                                            @elseif($trader->status == 'rejected')
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-times-circle me-1"></i> Rejected
                                                </span>
                                            @elseif($trader->status == 'pending')
                                                <span class="badge bg-warning text-dark">
                                                    <i class="fas fa-clock me-1"></i> Pending
                                                </span>
                                            @elseif($trader->status == 'suspended')
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-pause-circle me-1"></i> Suspended
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">{{ $trader->status_label }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="small">
                                                {{ $trader->created_at->format('d M Y') }}
                                                <br><span
                                                    class="text-muted">{{ $trader->created_at->diffForHumans() }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.traders.show', $trader) }}"
                                                    class="btn btn-sm btn-outline-primary" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.traders.edit', $trader) }}"
                                                    class="btn btn-sm btn-outline-secondary" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                @if ($trader->profile_status == \App\Models\Trader::PROFILE_APPROVED)
                                                    @if ($trader->is_active)
                                                        <form method="POST"
                                                            action="{{ route('admin.traders.suspend', $trader) }}"
                                                            class="d-inline"
                                                            onsubmit="return confirm('Suspend this trader?')">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-outline-warning"
                                                                title="Suspend">
                                                                <i class="fas fa-pause"></i>
                                                            </button>
                                                        </form>
                                                    @else
                                                        <form method="POST"
                                                            action="{{ route('admin.traders.activate', $trader) }}"
                                                            class="d-inline"
                                                            onsubmit="return confirm('Activate this trader?')">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-outline-success"
                                                                title="Activate">
                                                                <i class="fas fa-play"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="p-3">
                        {{ $traders->links() }}
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-users text-muted" style="font-size: 3rem;"></i>
                        <h5 class="text-muted mt-3">No Traders Found</h5>
                        <p class="text-muted">
                            @if (request()->hasAny(['status', 'search', 'country_id', 'state_id']))
                                No traders match your filter criteria. Try adjusting your filters.
                            @else
                                No traders have been registered yet.
                            @endif
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Load states when country changes
            document.getElementById('country_id').addEventListener('change', function() {
                const countryId = this.value;
                const stateSelect = document.getElementById('state_id');

                if (!countryId) {
                    stateSelect.innerHTML = '<option value="">All States</option>';
                    return;
                }

                fetch(`{{ url('admin/countries') }}/${countryId}/states`)
                    .then(response => response.json())
                    .then(states => {
                        stateSelect.innerHTML = '<option value="">All States</option>';
                        states.forEach(state => {
                            const option = document.createElement('option');
                            option.value = state.id;
                            option.textContent = state.state_name;
                            stateSelect.appendChild(option);
                        });
                    })
                    .catch(error => console.error('Error loading states:', error));
            });
        </script>
    @endpush
@endsection
