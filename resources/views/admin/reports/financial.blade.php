@extends('admin.layouts.app')

@section('title', 'Financial Summary Report')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Financial Summary Report</h1>
            <p class="text-muted mb-0">Track revenue, expenses, and profitability</p>
        </div>
        <div>
            @include('admin.reports.partials.export-buttons', ['exportRoute' => url('admin/reports/financial/export/{format}')])
        </div>
    </div>

    <!-- Date Range Filter -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.financial') }}" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label for="from_date" class="form-label">From Date</label>
                    <input type="date" id="from_date" name="from_date" value="{{ $fromDate }}" class="form-control">
                </div>
                <div class="col-md-5">
                    <label for="to_date" class="form-label">To Date</label>
                    <input type="date" id="to_date" name="to_date" value="{{ $toDate }}" class="form-control">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter me-2"></i>Apply Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="row mb-4">
        <div class="col-xl mb-3">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Revenue</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">₹{{ number_format($stats['total_revenue'], 2) }}</div>
                            <small class="text-muted">From paid orders</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-rupee-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl mb-3">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Commission Earned</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">₹{{ number_format($stats['total_commission'], 2) }}</div>
                            <small class="text-muted">Platform fees</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-percentage fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl mb-3">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Net Profit</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">₹{{ number_format($stats['net_profit'], 2) }}</div>
                            <small class="text-muted">After payables</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl mb-3">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Outstanding Receivables</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">₹{{ number_format($stats['outstanding_receivables'], 2) }}</div>
                            <small class="text-muted">Pending payments</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl mb-3">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Outstanding Payables</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">₹{{ number_format($stats['outstanding_payables'], 2) }}</div>
                            <small class="text-muted">Due to sellers</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-hand-holding-usd fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Accounting Export Section -->
    <div class="card shadow mb-4 border-left-info">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-info">
                <i class="fas fa-file-invoice me-2"></i>
                Accounting Data Export
            </h6>
        </div>
        <div class="card-body">
            <p class="text-muted mb-3">Export transaction data in accounting-friendly format for integration with accounting software</p>
            
            <form method="POST" action="{{ route('admin.reports.financial.export-accounting') }}">
                @csrf
                <div class="row mb-3">
                    <div class="col-md-4 mb-3">
                        <label for="acc_from_date" class="form-label">From Date <span class="text-danger">*</span></label>
                        <input type="date" id="acc_from_date" name="from_date" required
                            value="{{ now()->startOfMonth()->format('Y-m-d') }}"
                            class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="acc_to_date" class="form-label">To Date <span class="text-danger">*</span></label>
                        <input type="date" id="acc_to_date" name="to_date" required
                            value="{{ now()->endOfMonth()->format('Y-m-d') }}"
                            class="form-control">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="transaction_type" class="form-label">Transaction Type</label>
                        <select id="transaction_type" name="transaction_type" class="form-select">
                            <option value="">All Transactions</option>
                            <option value="payment_received">Payment Received</option>
                            <option value="payment_made">Payment Made</option>
                            <option value="refund">Refund</option>
                        </select>
                    </div>
                </div>
                
                <div class="d-flex gap-2 mb-3">
                    <button type="submit" name="format" value="xlsx" class="btn btn-info">
                        <i class="fas fa-file-excel me-2"></i>Export as Excel
                    </button>
                    <button type="submit" name="format" value="csv" class="btn btn-secondary">
                        <i class="fas fa-file-csv me-2"></i>Export as CSV
                    </button>
                </div>
                
                <div class="alert alert-info mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Export includes:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Transaction date, ID, and order number</li>
                        <li>Buyer and seller details</li>
                        <li>Debit/Credit columns for accounting software</li>
                        <li>Amount, commission, tax, and net amount</li>
                        <li>Payment status and reference numbers</li>
                        <li>Summary row with totals</li>
                    </ul>
                </div>
            </form>
        </div>
    </div>

    <!-- Charts -->
    <div class="row mb-4">
        <!-- Monthly Revenue Comparison -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Monthly Revenue Comparison ({{ now()->year }})</h6>
                </div>
                <div class="card-body">
                    <div style="height: 320px;">
                        <canvas id="monthlyComparisonChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Status Breakdown -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Payment Status Breakdown</h6>
                </div>
                <div class="card-body">
                    <div style="height: 320px;">
                        <canvas id="paymentStatusChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Revenue vs Profit Trend -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Revenue vs Profit Trend ({{ now()->year }})</h6>
        </div>
        <div class="card-body">
            <div style="height: 320px;">
                <canvas id="revenueProfitChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Payment Status Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Payment Status Details</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Status</th>
                            <th>Order Count</th>
                            <th>Total Amount</th>
                            <th>Percentage</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $totalAmount = collect($paymentBreakdown)->sum('amount');
                        @endphp
                        @foreach($paymentBreakdown as $payment)
                        <tr>
                            <td>
                                <span class="badge bg-{{ $payment['status'] == 'Paid' ? 'success' : ($payment['status'] == 'Pending' ? 'warning' : ($payment['status'] == 'Partial' ? 'primary' : 'danger')) }}">
                                    {{ $payment['status'] }}
                                </span>
                            </td>
                            <td>{{ number_format($payment['count']) }}</td>
                            <td class="font-weight-bold">₹{{ number_format($payment['amount'], 2) }}</td>
                            <td>{{ $totalAmount > 0 ? number_format(($payment['amount'] / $totalAmount) * 100, 1) : 0 }}%</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .border-left-primary {
        border-left: 0.25rem solid #4e73df !important;
    }
    .border-left-success {
        border-left: 0.25rem solid #1cc88a !important;
    }
    .border-left-info {
        border-left: 0.25rem solid #36b9cc !important;
    }
    .border-left-warning {
        border-left: 0.25rem solid #f6c23e !important;
    }
    .border-left-danger {
        border-left: 0.25rem solid #e74a3b !important;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Monthly Comparison Chart
    const monthlyData = @json($monthlyComparison);
    const monthlyCtx = document.getElementById('monthlyComparisonChart').getContext('2d');
    new Chart(monthlyCtx, {
        type: 'bar',
        data: {
            labels: monthlyData.map(d => d.month),
            datasets: [{
                label: 'Revenue',
                data: monthlyData.map(d => d.revenue),
                backgroundColor: '#3B82F6',
                borderColor: '#2563EB',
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
                            return '₹' + context.parsed.y.toLocaleString('en-IN', {minimumFractionDigits: 2});
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '₹' + value.toLocaleString('en-IN');
                        }
                    }
                }
            }
        }
    });

    // Payment Status Chart
    const paymentData = @json($paymentBreakdown);
    const paymentCtx = document.getElementById('paymentStatusChart').getContext('2d');
    new Chart(paymentCtx, {
        type: 'pie',
        data: {
            labels: paymentData.map(p => p.status),
            datasets: [{
                data: paymentData.map(p => p.amount),
                backgroundColor: [
                    '#10B981', // Paid - Green
                    '#F59E0B', // Pending - Yellow
                    '#3B82F6', // Partial - Blue
                    '#EF4444'  // Failed - Red
                ],
                borderColor: '#ffffff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = ((context.parsed / total) * 100).toFixed(1);
                            return context.label + ': ₹' + context.parsed.toLocaleString('en-IN', {minimumFractionDigits: 2}) + ' (' + percentage + '%)';
                        }
                    }
                }
            }
        }
    });

    // Revenue vs Profit Chart
    const revenueProfitCtx = document.getElementById('revenueProfitChart').getContext('2d');
    new Chart(revenueProfitCtx, {
        type: 'line',
        data: {
            labels: monthlyData.map(d => d.month),
            datasets: [
                {
                    label: 'Revenue',
                    data: monthlyData.map(d => d.revenue),
                    borderColor: '#3B82F6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4,
                    fill: false
                },
                {
                    label: 'Commission',
                    data: monthlyData.map(d => d.commission),
                    borderColor: '#10B981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    tension: 0.4,
                    fill: false
                },
                {
                    label: 'Net Profit',
                    data: monthlyData.map(d => d.profit),
                    borderColor: '#8B5CF6',
                    backgroundColor: 'rgba(139, 92, 246, 0.1)',
                    tension: 0.4,
                    fill: false
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': ₹' + context.parsed.y.toLocaleString('en-IN', {minimumFractionDigits: 2});
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '₹' + value.toLocaleString('en-IN');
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
