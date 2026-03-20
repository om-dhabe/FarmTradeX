@extends('admin.layouts.app')

@section('title', 'Custom Report Builder')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Custom Report Builder</h1>
            <p class="text-muted mb-0">Create custom reports with selected metrics and filters</p>
        </div>
        <div>
            <button id="save-report-btn" class="btn btn-primary">
                <i class="fas fa-save me-2"></i>Save Configuration
            </button>
        </div>
    </div>

    <div class="row">
        <!-- Configuration Panel -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Report Configuration</h6>
                </div>
                <div class="card-body">
                    <!-- Saved Reports -->
                    @if($savedReports->count() > 0)
                    <div class="mb-4">
                        <label class="form-label font-weight-bold">Saved Reports</label>
                        <div style="max-height: 250px; overflow-y: auto;">
                            @foreach($savedReports as $report)
                            <div class="d-flex justify-content-between align-items-center p-2 bg-light rounded mb-2">
                                <div class="flex-grow-1" style="min-width: 0;">
                                    <button class="load-saved-report btn btn-link text-start p-0 text-decoration-none text-truncate d-block w-100" data-report-id="{{ $report['id'] }}">
                                        {{ $report['name'] }}
                                    </button>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($report['created_at'])->format('M d, Y') }}</small>
                                </div>
                                <button class="delete-saved-report btn btn-link text-danger p-0 ms-2" data-report-id="{{ $report['id'] }}" title="Delete report">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <hr>
                    @endif

                    <!-- Metrics Selection -->
                    <div class="mb-4">
                        <label class="form-label font-weight-bold">Select Metrics <span class="text-danger">*</span></label>
                        <div class="form-check">
                            <input type="checkbox" name="metrics[]" value="revenue" class="form-check-input" id="metric-revenue">
                            <label class="form-check-label" for="metric-revenue">Revenue</label>
                        </div>
                        <div class="form-check">
                            <input type="checkbox" name="metrics[]" value="orders" class="form-check-input" id="metric-orders">
                            <label class="form-check-label" for="metric-orders">Orders Count</label>
                        </div>
                        <div class="form-check">
                            <input type="checkbox" name="metrics[]" value="products_sold" class="form-check-input" id="metric-products">
                            <label class="form-check-label" for="metric-products">Products Sold</label>
                        </div>
                        <div class="form-check">
                            <input type="checkbox" name="metrics[]" value="buyers" class="form-check-input" id="metric-buyers">
                            <label class="form-check-label" for="metric-buyers">Buyers Count</label>
                        </div>
                        <div class="form-check">
                            <input type="checkbox" name="metrics[]" value="sellers" class="form-check-input" id="metric-sellers">
                            <label class="form-check-label" for="metric-sellers">Sellers Count</label>
                        </div>
                        <div class="form-check">
                            <input type="checkbox" name="metrics[]" value="commissions" class="form-check-input" id="metric-commissions">
                            <label class="form-check-label" for="metric-commissions">Commissions</label>
                        </div>
                        <div class="form-check">
                            <input type="checkbox" name="metrics[]" value="avg_order_value" class="form-check-input" id="metric-avg">
                            <label class="form-check-label" for="metric-avg">Avg Order Value</label>
                        </div>
                        <div class="form-check">
                            <input type="checkbox" name="metrics[]" value="total_quantity" class="form-check-input" id="metric-quantity">
                            <label class="form-check-label" for="metric-quantity">Total Quantity</label>
                        </div>
                    </div>

                    <!-- Grouping Options -->
                    <div class="mb-4">
                        <label class="form-label font-weight-bold">Group By</label>
                        <select name="group_by" id="group-by-select" class="form-select">
                            <option value="">No Grouping (Total Only)</option>
                            <optgroup label="Time Period">
                                <option value="day">By Day</option>
                                <option value="week">By Week</option>
                                <option value="month">By Month</option>
                                <option value="quarter">By Quarter</option>
                                <option value="year">By Year</option>
                            </optgroup>
                            <optgroup label="Product">
                                <option value="category">By Category</option>
                                <option value="subcategory">By Subcategory</option>
                            </optgroup>
                            <optgroup label="Trader">
                                <option value="trader">By Trader</option>
                                <option value="trader_type">By Trader Type</option>
                            </optgroup>
                            <optgroup label="Other">
                                <option value="status">By Status</option>
                            </optgroup>
                        </select>
                    </div>

                    <!-- Filters -->
                    <div class="mb-4">
                        <h6 class="font-weight-bold mb-3">Filters</h6>
                        
                        <!-- Date Range -->
                        <div class="mb-3">
                            <label class="form-label small">Date Range</label>
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="date" name="from_date" id="from-date" class="form-control form-control-sm">
                                </div>
                                <div class="col-6">
                                    <input type="date" name="to_date" id="to-date" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>

                        <!-- Category -->
                        <div class="mb-3">
                            <label class="form-label small">Category</label>
                            <select name="category_id" id="category-filter" class="form-select form-select-sm">
                                <option value="">All Categories</option>
                                @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Trader -->
                        <div class="mb-3">
                            <label class="form-label small">Trader</label>
                            <select name="trader_id" id="trader-filter" class="form-select form-select-sm">
                                <option value="">All Traders</option>
                                @foreach($traders as $trader)
                                <option value="{{ $trader->id }}">{{ $trader->business_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Status -->
                        <div class="mb-3">
                            <label class="form-label small">Order Status</label>
                            <select name="status" id="status-filter" class="form-select form-select-sm">
                                <option value="">All Statuses</option>
                                <option value="pending">Pending</option>
                                <option value="processing">Processing</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>

                        <!-- Amount Range -->
                        <div class="mb-3">
                            <label class="form-label small">Amount Range</label>
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="number" name="min_amount" id="min-amount" placeholder="Min" class="form-control form-control-sm">
                                </div>
                                <div class="col-6">
                                    <input type="number" name="max_amount" id="max-amount" placeholder="Max" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-grid gap-2">
                        <button id="generate-report-btn" class="btn btn-success">
                            <i class="fas fa-chart-bar me-2"></i>Generate Report
                        </button>
                        <button id="export-report-btn" class="btn btn-primary" disabled>
                            <i class="fas fa-download me-2"></i>Export Report
                        </button>
                        <button id="reset-form-btn" class="btn btn-secondary">
                            <i class="fas fa-redo me-2"></i>Reset
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Results Panel -->
        <div class="col-lg-8">
            <!-- Summary Section -->
            <div id="summary-section" class="card shadow mb-4" style="display: none;">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Summary</h6>
                </div>
                <div class="card-body">
                    <div id="summary-content" class="text-muted">
                        <!-- Summary will be populated here -->
                    </div>
                </div>
            </div>

            <!-- Results Table -->
            <div id="results-section" class="card shadow" style="display: none;">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Report Results</h6>
                    <span id="results-count" class="badge bg-secondary"></span>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="results-table" class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr id="results-header">
                                    <!-- Headers will be populated dynamically -->
                                </tr>
                            </thead>
                            <tbody id="results-body">
                                <!-- Results will be populated here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div id="empty-state" class="card shadow text-center py-5">
                <div class="card-body">
                    <i class="fas fa-chart-line text-muted" style="font-size: 4rem;"></i>
                    <h5 class="mt-3 mb-2">No Report Generated</h5>
                    <p class="text-muted">Select metrics and filters, then click "Generate Report" to view results</p>
                </div>
            </div>

            <!-- Loading State -->
            <div id="loading-state" class="card shadow text-center py-5" style="display: none;">
                <div class="card-body">
                    <div class="spinner-border text-primary mb-3" role="status" style="width: 4rem; height: 4rem;">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <h5 class="mb-2">Generating Report...</h5>
                    <p class="text-muted">Please wait while we process your request</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Save Report Modal -->
<div class="modal fade" id="save-report-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Save Report Configuration</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="report-name-input" class="form-label">Report Name</label>
                    <input type="text" id="report-name-input" class="form-control" placeholder="Enter report name">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="confirm-save-btn" class="btn btn-primary">Save</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let currentReportData = null;
    const saveModal = new bootstrap.Modal(document.getElementById('save-report-modal'));

    // Generate Report
    document.getElementById('generate-report-btn').addEventListener('click', function() {
        const metrics = Array.from(document.querySelectorAll('input[name="metrics[]"]:checked')).map(cb => cb.value);
        
        if (metrics.length === 0) {
            alert('Please select at least one metric');
            return;
        }

        const formData = {
            metrics: metrics,
            group_by: document.getElementById('group-by-select').value,
            from_date: document.getElementById('from-date').value,
            to_date: document.getElementById('to-date').value,
            category_id: document.getElementById('category-filter').value,
            trader_id: document.getElementById('trader-filter').value,
            status: document.getElementById('status-filter').value,
            min_amount: document.getElementById('min-amount').value,
            max_amount: document.getElementById('max-amount').value,
        };

        // Show loading state
        document.getElementById('empty-state').style.display = 'none';
        document.getElementById('results-section').style.display = 'none';
        document.getElementById('summary-section').style.display = 'none';
        document.getElementById('loading-state').style.display = 'block';

        // Make AJAX request
        fetch('{{ route("admin.reports.custom-builder.generate") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(formData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                currentReportData = data;
                displayResults(data);
                document.getElementById('export-report-btn').disabled = false;
            } else {
                alert('Error generating report: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error generating report. Please try again.');
        })
        .finally(() => {
            document.getElementById('loading-state').style.display = 'none';
        });
    });

    // Display Results
    function displayResults(data) {
        // Show summary
        document.getElementById('summary-content').innerHTML = data.summary;
        document.getElementById('summary-section').style.display = 'block';

        // Show results table
        const resultsSection = document.getElementById('results-section');
        resultsSection.style.display = 'block';

        // Update count
        document.getElementById('results-count').textContent = `${data.data.length} row(s)`;

        // Build table headers
        const headerRow = document.getElementById('results-header');
        headerRow.innerHTML = '';
        
        if (data.data.length > 0) {
            const firstRow = data.data[0];
            Object.keys(firstRow).forEach(key => {
                if (!key.endsWith('_raw')) {
                    const th = document.createElement('th');
                    th.textContent = key.replace(/_/g, ' ').toUpperCase();
                    headerRow.appendChild(th);
                }
            });
        }

        // Build table body
        const tbody = document.getElementById('results-body');
        tbody.innerHTML = '';
        
        data.data.forEach(row => {
            const tr = document.createElement('tr');
            Object.keys(row).forEach(key => {
                if (!key.endsWith('_raw')) {
                    const td = document.createElement('td');
                    td.textContent = row[key];
                    tr.appendChild(td);
                }
            });
            tbody.appendChild(tr);
        });
    }

    // Export Report
    document.getElementById('export-report-btn').addEventListener('click', function() {
        if (!currentReportData) {
            alert('Please generate a report first');
            return;
        }

        const metrics = Array.from(document.querySelectorAll('input[name="metrics[]"]:checked')).map(cb => cb.value);
        const params = new URLSearchParams({
            metrics: metrics,
            group_by: document.getElementById('group-by-select').value,
            from_date: document.getElementById('from-date').value,
            to_date: document.getElementById('to-date').value,
            category_id: document.getElementById('category-filter').value,
            trader_id: document.getElementById('trader-filter').value,
            status: document.getElementById('status-filter').value,
            min_amount: document.getElementById('min-amount').value,
            max_amount: document.getElementById('max-amount').value,
            format: 'csv'
        });

        window.location.href = '{{ route("admin.reports.custom-builder.export") }}?' + params.toString();
    });

    // Save Report
    document.getElementById('save-report-btn').addEventListener('click', function() {
        const metrics = Array.from(document.querySelectorAll('input[name="metrics[]"]:checked')).map(cb => cb.value);
        
        if (metrics.length === 0) {
            alert('Please select at least one metric before saving');
            return;
        }

        saveModal.show();
    });

    document.getElementById('confirm-save-btn').addEventListener('click', function() {
        const reportName = document.getElementById('report-name-input').value.trim();
        
        if (!reportName) {
            alert('Please enter a report name');
            return;
        }

        const metrics = Array.from(document.querySelectorAll('input[name="metrics[]"]:checked')).map(cb => cb.value);
        const formData = {
            report_name: reportName,
            metrics: metrics,
            group_by: document.getElementById('group-by-select').value,
            from_date: document.getElementById('from-date').value,
            to_date: document.getElementById('to-date').value,
            category_id: document.getElementById('category-filter').value,
            trader_id: document.getElementById('trader-filter').value,
            status: document.getElementById('status-filter').value,
            min_amount: document.getElementById('min-amount').value,
            max_amount: document.getElementById('max-amount').value,
        };

        fetch('{{ route("admin.reports.custom-builder.save") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(formData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Report configuration saved successfully!');
                saveModal.hide();
                document.getElementById('report-name-input').value = '';
                location.reload(); // Reload to show new saved report
            } else {
                alert('Error saving report: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error saving report. Please try again.');
        });
    });

    // Load Report
    document.querySelectorAll('.load-saved-report').forEach(button => {
        button.addEventListener('click', function() {
            const reportId = this.getAttribute('data-report-id');
            
            if (!reportId) {
                alert('Invalid report ID');
                return;
            }

            fetch(`{{ url('admin/reports/custom-builder/load') }}/${reportId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const config = data.report.configuration;
                        
                        // Clear all checkboxes first
                        document.querySelectorAll('input[name="metrics[]"]').forEach(cb => cb.checked = false);
                        
                        // Load metrics
                        config.metrics.forEach(metric => {
                            const checkbox = document.querySelector(`input[name="metrics[]"][value="${metric}"]`);
                            if (checkbox) checkbox.checked = true;
                        });
                        
                        // Load filters
                        document.getElementById('group-by-select').value = config.group_by || '';
                        document.getElementById('from-date').value = config.filters.from_date || '';
                        document.getElementById('to-date').value = config.filters.to_date || '';
                        document.getElementById('category-filter').value = config.filters.category_id || '';
                        document.getElementById('trader-filter').value = config.filters.trader_id || '';
                        document.getElementById('status-filter').value = config.filters.status || '';
                        document.getElementById('min-amount').value = config.filters.min_amount || '';
                        document.getElementById('max-amount').value = config.filters.max_amount || '';
                        
                        alert('Report configuration loaded successfully!');
                    } else {
                        alert('Error loading report: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error loading report. Please try again.');
                });
        });
    });

    // Delete Report
    document.querySelectorAll('.delete-saved-report').forEach(button => {
        button.addEventListener('click', function(e) {
            e.stopPropagation();
            
            const reportId = this.getAttribute('data-report-id');
            
            if (!confirm('Are you sure you want to delete this saved report?')) {
                return;
            }

            fetch(`{{ url('admin/reports/custom-builder/delete') }}/${reportId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Report deleted successfully!');
                    location.reload();
                } else {
                    alert('Error deleting report: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error deleting report. Please try again.');
            });
        });
    });

    // Reset Form
    document.getElementById('reset-form-btn').addEventListener('click', function() {
        document.querySelectorAll('input[name="metrics[]"]').forEach(cb => cb.checked = false);
        document.getElementById('group-by-select').value = '';
        document.getElementById('from-date').value = '';
        document.getElementById('to-date').value = '';
        document.getElementById('category-filter').value = '';
        document.getElementById('trader-filter').value = '';
        document.getElementById('status-filter').value = '';
        document.getElementById('min-amount').value = '';
        document.getElementById('max-amount').value = '';
        
        document.getElementById('empty-state').style.display = 'block';
        document.getElementById('results-section').style.display = 'none';
        document.getElementById('summary-section').style.display = 'none';
        document.getElementById('export-report-btn').disabled = true;
        currentReportData = null;
    });
});
</script>
@endpush

