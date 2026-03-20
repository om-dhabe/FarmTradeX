<div class="card shadow mb-4">
    <div class="card-body">
        <form method="GET" action="{{ $action }}">
            <div class="row">
                <!-- Date Range -->
                <div class="col-md-3 mb-3">
                    <label for="from_date" class="form-label">From Date</label>
                    <input type="date" 
                           name="from_date" 
                           id="from_date" 
                           value="{{ request('from_date') }}"
                           class="form-control">
                </div>

                <div class="col-md-3 mb-3">
                    <label for="to_date" class="form-label">To Date</label>
                    <input type="date" 
                           name="to_date" 
                           id="to_date" 
                           value="{{ request('to_date') }}"
                           class="form-control">
                </div>

                <!-- Status Filter (if provided) -->
                @if(isset($statuses))
                <div class="col-md-3 mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" 
                            id="status"
                            class="form-control">
                        <option value="">All Statuses</option>
                        @foreach($statuses as $value => $label)
                            <option value="{{ $value }}" {{ request('status') == $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @endif

                <!-- Additional Filters (if provided) -->
                @if(isset($additionalFilters))
                    {!! $additionalFilters !!}
                @endif

                <!-- Search -->
                <div class="col-md-3 mb-3">
                    <label for="search" class="form-label">Search</label>
                    <input type="text" 
                           name="search" 
                           id="search" 
                           value="{{ request('search') }}"
                           placeholder="{{ $searchPlaceholder ?? 'Search...' }}"
                           class="form-control">
                </div>

                <!-- Action Buttons -->
                <div class="col-md-3 mb-3 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter mr-1"></i>Apply Filters
                    </button>
                    <a href="{{ $action }}" class="btn btn-secondary">
                        <i class="fas fa-redo mr-1"></i>Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
