@extends('admin.layouts.app')

@section('title', 'Sales Analytics Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Sales Analytics Dashboard</h1>
            <p class="text-muted mb-0">Monitor overall business performance at a glance</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <select id="period-selector" class="form-control form-control-sm" style="width: auto;">
                <option value="month" {{ $period == 'month' ? 'selected' : '' }}>This Month</option>
                <option value="quarter" {{ $period == 'quarter' ? 'selected' : '' }}>This Quarter</option>
                <option value="year" {{ $period == 'year' ? 'selected' : '' }}>This Year</option>
            </select>
            @include('admin.reports.partials.export-buttons', ['exportRoute' => url('admin/reports/sales-analytics/export/{format}')])
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Revenue</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">₹{{ number_format($stats['total_revenue'], 2) }}</div>
                            <small class="{{ $stats['growth_rate'] >= 0 ? 'text-success' : 'text-danger' }}">
                                <i class="fas fa-{{ $stats['growth_rate'] >= 0 ? 'arrow-up' : 'arrow-down' }}"></i>
                                {{ abs($stats['growth_rate']) }}% vs previous period
                            </small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-rupee-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Orders</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['total_orders']) }}</div>
                            <small class="text-muted">Paid orders</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Avg Order Value</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">₹{{ number_format($stats['avg_order_value'], 2) }}</div>
                            <small class="text-muted">Per transaction</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Previous Period</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">₹{{ number_format($stats['previous_revenue'], 2) }}</div>
                            <small class="text-muted">For comparison</small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-history fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sales Trend Chart -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Sales Trend (Last 12 Months)</h6>
        </div>
        <div class="card-body">
            <div style="height: 320px;">
                <canvas id="salesTrendChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Top Products and Category Distribution -->
    <div class="row mb-4">
        <!-- Top Products -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Top 10 Products</h6>
                </div>
                <div class="card-body">
                    <div style="height: 320px;">
                        <canvas id="topProductsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Category Distribution -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Sales by Category</h6>
                </div>
                <div class="card-body">
                    <div style="height: 320px;">
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Products Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Top Selling Products</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 80px;">Rank</th>
                            <th>Product</th>
                            <th>Quantity Sold</th>
                            <th>Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topProducts as $index => $product)
                        <tr>
                            <td class="text-center">
                                <span class="badge badge-{{ $index < 3 ? 'warning' : 'secondary' }}" style="font-size: 16px; padding: 10px 15px; min-width: 40px; display: inline-block;">
                                    {{ $index + 1 }}
                                </span>
                            </td>
                            <td class="font-weight-bold">{{ $product->product_name }}</td>
                            <td>{{ number_format($product->total_quantity) }} units</td>
                            <td class="font-weight-bold">₹{{ number_format($product->total_revenue, 2) }}</td>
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
    
    /* Enhanced rank badge visibility */
    .badge-warning {
        background-color: #f6c23e !important;
        color: #1f2937 !important;
        font-weight: 700 !important;
    }
    
    .badge-secondary {
        background-color: #858796 !important;
        color: #ffffff !important;
        font-weight: 600 !important;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="{{ asset('js/charts.js') }}"></script>
<script src="{{ asset('js/reports.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Sales Trend Chart
    const trendData = @json($trendData);
    const trendCtx = document.getElementById('salesTrendChart').getContext('2d');
    
    createLineChart(trendCtx, {
        labels: trendData.map(d => d.month),
        datasets: [{
            label: 'Revenue',
            data: trendData.map(d => d.revenue),
            borderColor: '#3B82F6',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            tension: 0.4,
            fill: true
        }]
    }, {
        showLegend: false,
        tooltipPrefix: '₹',
        yAxisPrefix: '₹'
    });

    // Top Products Chart
    const productsData = @json($topProducts);
    const productsCtx = document.getElementById('topProductsChart').getContext('2d');
    
    createBarChart(productsCtx, {
        labels: productsData.map(p => p.product_name.substring(0, 20) + (p.product_name.length > 20 ? '...' : '')),
        datasets: [{
            label: 'Revenue',
            data: productsData.map(p => p.total_revenue),
            backgroundColor: '#10B981',
            borderColor: '#059669',
            borderWidth: 1
        }]
    }, {
        indexAxis: 'y',
        showLegend: false,
        tooltipPrefix: '₹',
        xAxisPrefix: '₹'
    });

    // Category Distribution Chart
    const categoryData = @json($categoryData);
    const categoryCtx = document.getElementById('categoryChart').getContext('2d');
    
    createPieChart(categoryCtx, {
        labels: categoryData.map(c => c.category_name),
        datasets: [{
            data: categoryData.map(c => c.total_revenue),
            backgroundColor: [
                '#3B82F6', '#10B981', '#F59E0B', '#EF4444', 
                '#8B5CF6', '#EC4899', '#06B6D4', '#84CC16'
            ],
            borderColor: '#ffffff',
            borderWidth: 2
        }]
    }, {
        legendPosition: 'right',
        tooltipPrefix: '₹'
    });

    // Period selector
    document.getElementById('period-selector').addEventListener('change', function() {
        window.location.href = '{{ route("admin.reports.sales-analytics") }}?period=' + this.value;
    });
});
</script>
@endpush
@endsection
