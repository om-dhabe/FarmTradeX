@extends('admin.layouts.app')

@section('title', 'Reports & Analytics Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Reports & Analytics Dashboard</h1>
            <p class="text-muted mb-0">Comprehensive business intelligence and performance insights</p>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="row mb-4">
        <!-- Total Revenue -->
        <div class="col-md-3 mb-3">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Revenue</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">₹{{ number_format($kpiStats['total_revenue'], 2) }}</div>
                            <small class="{{ $kpiStats['revenue_change'] >= 0 ? 'text-success' : 'text-danger' }}">
                                <i class="fas fa-{{ $kpiStats['revenue_change'] >= 0 ? 'arrow-up' : 'arrow-down' }}"></i>
                                {{ abs($kpiStats['revenue_change']) }}% vs last month
                            </small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-rupee-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Orders -->
        <div class="col-md-3 mb-3">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Orders</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($kpiStats['total_orders']) }}</div>
                            <small class="{{ $kpiStats['orders_change'] >= 0 ? 'text-success' : 'text-danger' }}">
                                <i class="fas fa-{{ $kpiStats['orders_change'] >= 0 ? 'arrow-up' : 'arrow-down' }}"></i>
                                {{ abs($kpiStats['orders_change']) }}% vs last month
                            </small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Customers -->
        <div class="col-md-3 mb-3">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Active Customers</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($kpiStats['active_customers']) }}</div>
                            <small class="{{ $kpiStats['customers_change'] >= 0 ? 'text-success' : 'text-danger' }}">
                                <i class="fas fa-{{ $kpiStats['customers_change'] >= 0 ? 'arrow-up' : 'arrow-down' }}"></i>
                                {{ abs($kpiStats['customers_change']) }}% vs last month
                            </small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Sold -->
        <div class="col-md-3 mb-3">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Products Sold</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($kpiStats['products_sold']) }}</div>
                            <small class="{{ $kpiStats['products_change'] >= 0 ? 'text-success' : 'text-danger' }}">
                                <i class="fas fa-{{ $kpiStats['products_change'] >= 0 ? 'arrow-up' : 'arrow-down' }}"></i>
                                {{ abs($kpiStats['products_change']) }}% vs last month
                            </small>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-box fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Access Links -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Quick Access to Reports</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <!-- Shipment Reports -->
                <div class="col-md-3 mb-3">
                    <a href="{{ route('admin.reports.shipments') }}" class="text-decoration-none">
                        <div class="card border-left-primary h-100 shadow-sm hover-shadow">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="mr-3">
                                        <i class="fas fa-shipping-fast fa-2x text-primary"></i>
                                    </div>
                                    <div>
                                        <h6 class="font-weight-bold text-dark mb-0">Shipment Reports</h6>
                                        <small class="text-muted">Track deliveries</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Customer Analytics -->
                <div class="col-md-3 mb-3">
                    <a href="{{ route('admin.reports.customers') }}" class="text-decoration-none">
                        <div class="card border-left-info h-100 shadow-sm hover-shadow">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="mr-3">
                                        <i class="fas fa-user-friends fa-2x text-info"></i>
                                    </div>
                                    <div>
                                        <h6 class="font-weight-bold text-dark mb-0">Customer Analytics</h6>
                                        <small class="text-muted">Repeat customers</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Sales Analytics -->
                <div class="col-md-3 mb-3">
                    <a href="{{ route('admin.reports.sales-analytics') }}" class="text-decoration-none">
                        <div class="card border-left-success h-100 shadow-sm hover-shadow">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="mr-3">
                                        <i class="fas fa-chart-line fa-2x text-success"></i>
                                    </div>
                                    <div>
                                        <h6 class="font-weight-bold text-dark mb-0">Sales Analytics</h6>
                                        <small class="text-muted">Revenue trends</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Seller Performance -->
                <div class="col-md-3 mb-3">
                    <a href="{{ route('admin.reports.sellers') }}" class="text-decoration-none">
                        <div class="card border-left-warning h-100 shadow-sm hover-shadow">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="mr-3">
                                        <i class="fas fa-store fa-2x text-warning"></i>
                                    </div>
                                    <div>
                                        <h6 class="font-weight-bold text-dark mb-0">Seller Performance</h6>
                                        <small class="text-muted">Seller metrics</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Buyer Activity -->
                <div class="col-md-3 mb-3">
                    <a href="{{ route('admin.reports.buyers') }}" class="text-decoration-none">
                        <div class="card border-left-info h-100 shadow-sm hover-shadow">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="mr-3">
                                        <i class="fas fa-shopping-bag fa-2x text-info"></i>
                                    </div>
                                    <div>
                                        <h6 class="font-weight-bold text-dark mb-0">Buyer Activity</h6>
                                        <small class="text-muted">Purchase behavior</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Product Performance -->
                <div class="col-md-3 mb-3">
                    <a href="{{ route('admin.reports.products') }}" class="text-decoration-none">
                        <div class="card border-left-warning h-100 shadow-sm hover-shadow">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="mr-3">
                                        <i class="fas fa-box-open fa-2x text-warning"></i>
                                    </div>
                                    <div>
                                        <h6 class="font-weight-bold text-dark mb-0">Product Performance</h6>
                                        <small class="text-muted">Best sellers</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Financial Reports -->
                <div class="col-md-3 mb-3">
                    <a href="{{ route('admin.reports.financial') }}" class="text-decoration-none">
                        <div class="card border-left-danger h-100 shadow-sm hover-shadow">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="mr-3">
                                        <i class="fas fa-file-invoice-dollar fa-2x text-danger"></i>
                                    </div>
                                    <div>
                                        <h6 class="font-weight-bold text-dark mb-0">Financial Reports</h6>
                                        <small class="text-muted">Revenue & profit</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Approval Analytics -->
                <div class="col-md-3 mb-3">
                    <a href="{{ route('admin.reports.approvals') }}" class="text-decoration-none">
                        <div class="card border-left-primary h-100 shadow-sm hover-shadow">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="mr-3">
                                        <i class="fas fa-check-circle fa-2x text-primary"></i>
                                    </div>
                                    <div>
                                        <h6 class="font-weight-bold text-dark mb-0">Approval Analytics</h6>
                                        <small class="text-muted">Workflow efficiency</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Custom Report Builder -->
                <div class="col-md-3 mb-3">
                    <a href="{{ route('admin.reports.custom-builder') }}" class="text-decoration-none">
                        <div class="card border-left-success h-100 shadow-sm hover-shadow bg-light">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="mr-3">
                                        <i class="fas fa-tools fa-2x text-success"></i>
                                    </div>
                                    <div>
                                        <h6 class="font-weight-bold text-dark mb-0">Custom Report Builder</h6>
                                        <small class="text-muted">Build your own reports</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Charts -->
    <div class="row mb-4">
        <!-- Sales Trend -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Sales Trend (Last 12 Months)</h6>
                </div>
                <div class="card-body">
                    <div style="height: 320px;">
                        <canvas id="dashboardSalesTrendChart"></canvas>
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
                        <canvas id="dashboardCategoryChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Products -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Top 10 Products</h6>
        </div>
        <div class="card-body">
            <div style="height: 400px;">
                <canvas id="dashboardTopProductsChart"></canvas>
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
    .hover-shadow {
        transition: all 0.3s ease;
    }
    .hover-shadow:hover {
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
        transform: translateY(-2px);
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="{{ asset('js/charts.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Sales Trend Chart
    const trendData = @json($salesTrendData);
    const trendCtx = document.getElementById('dashboardSalesTrendChart').getContext('2d');
    
    window.dashboardCharts = window.dashboardCharts || {};
    window.dashboardCharts.salesTrend = createLineChart(trendCtx, {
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
        title: 'Monthly Revenue',
        yAxisLabel: 'Revenue (₹)',
        tooltipPrefix: '₹'
    });

    // Category Distribution Chart
    const categoryData = @json($categoryData);
    const categoryCtx = document.getElementById('dashboardCategoryChart').getContext('2d');
    
    window.dashboardCharts.category = createPieChart(categoryCtx, {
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
        title: 'Sales Distribution',
        tooltipPrefix: '₹'
    });

    // Top Products Chart
    const productsData = @json($topProductsData);
    const productsCtx = document.getElementById('dashboardTopProductsChart').getContext('2d');
    
    window.dashboardCharts.topProducts = createBarChart(productsCtx, {
        labels: productsData.map(p => p.product_name.substring(0, 30) + (p.product_name.length > 30 ? '...' : '')),
        datasets: [{
            label: 'Revenue',
            data: productsData.map(p => p.total_revenue),
            backgroundColor: '#10B981',
            borderColor: '#059669',
            borderWidth: 1
        }]
    }, {
        title: 'Top Products by Revenue',
        indexAxis: 'y',
        yAxisLabel: 'Products',
        xAxisLabel: 'Revenue (₹)',
        tooltipPrefix: '₹'
    });
});
</script>
@endpush
@endsection
