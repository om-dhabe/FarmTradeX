@extends('admin.layouts.app')

@section('title', 'Approval Time Analytics')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Approval Time Analytics</h1>
            <p class="text-muted mb-0">Track approval workflow efficiency and pending requests</p>
        </div>
        <div class="d-flex align-items-center">
            @include('admin.reports.partials.export-buttons', ['exportRoute' => url('admin/reports/approvals/export/{format}')])
        </div>
    </div>

    <!-- Date Range and Type Filter -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.approvals') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="from_date" class="form-label">From Date</label>
                    <input type="date" id="from_date" name="from_date" value="{{ $fromDate }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="to_date" class="form-label">To Date</label>
                    <input type="date" id="to_date" name="to_date" value="{{ $toDate }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="approval_type" class="form-label">Approval Type</label>
                    <select id="approval_type" name="approval_type" class="form-select">
                        <option value="all" {{ $approvalType == 'all' ? 'selected' : '' }}>All Types</option>
                        <option value="traders" {{ $approvalType == 'traders' ? 'selected' : '' }}>Traders Only</option>
                        <option value="products" {{ $approvalType == 'products' ? 'selected' : '' }}>Products Only</option>
                        <option value="pos" {{ $approvalType == 'pos' ? 'selected' : '' }}>POs Only</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter me-2"></i>Apply Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Average Approval Time Cards -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card border-start border-primary border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-primary text-uppercase mb-1">Trader Registrations</div>
                            <div class="h5 mb-0 fw-bold">{{ $traderApprovalTime['avg_days'] }} days</div>
                            <small class="text-muted">{{ $traderApprovalTime['avg_hours'] }} hours avg</small><br>
                            <small class="text-muted">{{ $traderApprovalTime['total_approved'] }} approved</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-check fa-2x text-secondary opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card border-start border-success border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">Product Listings</div>
                            <div class="h5 mb-0 fw-bold">{{ $productApprovalTime['avg_days'] }} days</div>
                            <small class="text-muted">{{ $productApprovalTime['avg_hours'] }} hours avg</small><br>
                            <small class="text-muted">{{ $productApprovalTime['total_approved'] }} approved</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-box-check fa-2x text-secondary opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card border-start border-warning border-4 shadow h-100 py-2">
                <div class="card-body">
                    <div class="row g-0 align-items-center">
                        <div class="col me-2">
                            <div class="text-xs fw-bold text-warning text-uppercase mb-1">Provisional POs</div>
                            <div class="h5 mb-0 fw-bold">{{ $poApprovalTime['avg_days'] }} days</div>
                            <small class="text-muted">{{ $poApprovalTime['avg_hours'] }} hours avg</small><br>
                            <small class="text-muted">{{ $poApprovalTime['total_approved'] }} approved</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-file-invoice fa-2x text-secondary opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Approval Counts -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card shadow h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 fw-bold text-primary">Trader Approvals</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-sm">Approved</span>
                        <span class="badge bg-success">{{ $approvalCounts['traders']['approved'] }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-sm">Pending</span>
                        <span class="badge bg-warning text-dark">{{ $approvalCounts['traders']['pending'] }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-sm">Rejected</span>
                        <span class="badge bg-danger">{{ $approvalCounts['traders']['rejected'] }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 fw-bold text-success">Product Approvals</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-sm">Approved</span>
                        <span class="badge bg-success">{{ $approvalCounts['products']['approved'] }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-sm">Pending</span>
                        <span class="badge bg-warning text-dark">{{ $approvalCounts['products']['pending'] }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-sm">Rejected</span>
                        <span class="badge bg-danger">{{ $approvalCounts['products']['rejected'] }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 fw-bold text-warning">PO Approvals</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-sm">Approved</span>
                        <span class="badge bg-success">{{ $approvalCounts['pos']['approved'] }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-sm">Pending</span>
                        <span class="badge bg-warning text-dark">{{ $approvalCounts['pos']['pending'] }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-sm">Rejected</span>
                        <span class="badge bg-danger">{{ $approvalCounts['pos']['rejected'] }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="row mb-4">
        <!-- Approval Trends Chart -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 fw-bold text-primary">Approval Trends Over Time</h6>
                </div>
                <div class="card-body">
                    <div style="height: 320px;">
                        <canvas id="approvalTrendsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Average Time Comparison Chart -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 fw-bold text-primary">Average Approval Time Comparison</h6>
                </div>
                <div class="card-body">
                    <div style="height: 320px;">
                        <canvas id="avgTimeComparisonChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Approvals (>48 hours) -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-warning bg-opacity-10">
            <h6 class="m-0 fw-bold text-warning">
                <i class="fas fa-exclamation-triangle me-2"></i>
                Pending Approvals (>48 hours)
            </h6>
        </div>
        <div class="card-body p-0">

            <!-- Pending Traders -->
            @if($pendingTraders->count() > 0)
            <div class="p-4 border-bottom">
                <h6 class="fw-bold mb-3">Trader Registrations ({{ $pendingTraders->count() }})</h6>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Trader ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Type</th>
                                <th>Submitted</th>
                                <th>Pending Time</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pendingTraders as $trader)
                            <tr>
                                <td class="fw-bold">{{ $trader->trader_id }}</td>
                                <td>{{ $trader->trader_name }}</td>
                                <td>{{ $trader->email }}</td>
                                <td>{{ $trader->user_type_name }}</td>
                                <td>{{ $trader->created_at->format('d M Y') }}</td>
                                <td>
                                    <span class="badge bg-danger">
                                        {{ round($trader->pending_hours / 24, 1) }} days
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.approvals.traders.show', $trader->id) }}" 
                                       class="btn btn-sm btn-primary">
                                        Review
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            <!-- Pending Products -->
            @if($pendingProducts->count() > 0)
            <div class="p-4 border-bottom">
                <h6 class="fw-bold mb-3">Product Listings ({{ $pendingProducts->count() }})</h6>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Product Code</th>
                                <th>Product Name</th>
                                <th>Seller</th>
                                <th>Category</th>
                                <th>Submitted</th>
                                <th>Pending Time</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pendingProducts as $product)
                            <tr>
                                <td class="fw-bold">{{ $product->product_code }}</td>
                                <td>{{ Str::limit($product->product_name, 40) }}</td>
                                <td>{{ $product->trader->trader_name ?? 'N/A' }}</td>
                                <td>{{ $product->category->category_name ?? 'N/A' }}</td>
                                <td>{{ $product->created_at->format('d M Y') }}</td>
                                <td>
                                    <span class="badge bg-danger">
                                        {{ round($product->pending_hours / 24, 1) }} days
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.products.approval-queue') }}" 
                                       class="btn btn-sm btn-primary">
                                        Review
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            <!-- Pending POs -->
            @if($pendingPOs->count() > 0)
            <div class="p-4">
                <h6 class="fw-bold mb-3">Provisional POs ({{ $pendingPOs->count() }})</h6>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>PO Number</th>
                                <th>Buyer</th>
                                <th>Amount</th>
                                <th>Submitted</th>
                                <th>Pending Time</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pendingPOs as $po)
                            <tr>
                                <td class="fw-bold">{{ $po->po_number }}</td>
                                <td>{{ $po->buyer->trader_name ?? 'N/A' }}</td>
                                <td class="fw-bold">₹{{ number_format($po->total_amount, 2) }}</td>
                                <td>{{ $po->created_at->format('d M Y') }}</td>
                                <td>
                                    <span class="badge bg-danger">
                                        {{ round($po->pending_hours / 24, 1) }} days
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.provisional-pos.show', $po->id) }}" 
                                       class="btn btn-sm btn-primary">
                                        Review
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            @if($pendingTraders->count() == 0 && $pendingProducts->count() == 0 && $pendingPOs->count() == 0)
            <div class="p-5 text-center">
                <i class="fas fa-check-circle text-success" style="font-size: 3rem;"></i>
                <p class="h5 mt-3 mb-1">No pending approvals over 48 hours!</p>
                <p class="text-muted">All approval requests are being processed within the target timeframe.</p>
            </div>
            @endif
        </div>
    </div>
</div>



@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const approvalTrends = @json($approvalTrends);
    
    // Approval Trends Chart
    const trendsCtx = document.getElementById('approvalTrendsChart').getContext('2d');
    const datasets = [];
    
    if (approvalTrends.traders) {
        datasets.push({
            label: 'Traders',
            data: approvalTrends.traders.map(d => ({ x: d.period, y: d.count })),
            borderColor: '#3B82F6',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            tension: 0.4
        });
    }
    
    if (approvalTrends.products) {
        datasets.push({
            label: 'Products',
            data: approvalTrends.products.map(d => ({ x: d.period, y: d.count })),
            borderColor: '#10B981',
            backgroundColor: 'rgba(16, 185, 129, 0.1)',
            tension: 0.4
        });
    }
    
    if (approvalTrends.pos) {
        datasets.push({
            label: 'POs',
            data: approvalTrends.pos.map(d => ({ x: d.period, y: d.count })),
            borderColor: '#8B5CF6',
            backgroundColor: 'rgba(139, 92, 246, 0.1)',
            tension: 0.4
        });
    }
    
    new Chart(trendsCtx, {
        type: 'line',
        data: { datasets },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top'
                },
                tooltip: {
                    mode: 'index',
                    intersect: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
    
    // Average Time Comparison Chart
    const avgTimeCtx = document.getElementById('avgTimeComparisonChart').getContext('2d');
    new Chart(avgTimeCtx, {
        type: 'bar',
        data: {
            labels: ['Trader Registrations', 'Product Listings', 'Provisional POs'],
            datasets: [{
                label: 'Average Approval Time (hours)',
                data: [
                    {{ $traderApprovalTime['avg_hours'] }},
                    {{ $productApprovalTime['avg_hours'] }},
                    {{ $poApprovalTime['avg_hours'] }}
                ],
                backgroundColor: ['#3B82F6', '#10B981', '#8B5CF6'],
                borderColor: ['#2563EB', '#059669', '#7C3AED'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const hours = context.parsed.y;
                            const days = (hours / 24).toFixed(1);
                            return hours.toFixed(2) + ' hours (' + days + ' days)';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return value + ' hrs';
                        }
                    }
                }
            }
        }
    });
});
</script>
@endpush
@endsection
