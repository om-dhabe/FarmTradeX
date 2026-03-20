@extends('admin.layouts.app')

@section('title', 'Product Performance Report')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Product Performance Report</h1>
            <p class="text-muted mb-0">Analyze product performance metrics and identify trends</p>
        </div>
        <div>
            @include('admin.reports.partials.export-buttons', ['exportRoute' => url('admin/reports/products/export/{format}')])
        </div>
    </div>

    <!-- Summary Stats -->
    <div class="row mb-4">
        <div class="col-xl-2 col-md-4 mb-3">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Products</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['total_products']) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-box fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-3">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">With Sales</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['products_with_sales']) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-3">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Units Sold</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['total_units_sold']) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-cubes fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-3">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Revenue</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">₹{{ number_format($stats['total_revenue'], 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-rupee-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-3">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Avg Price</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">₹{{ number_format($stats['avg_selling_price'], 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-tag fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 mb-3">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Low Stock</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['low_stock_products']) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top 10 Best-Selling Products -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-warning">
                <i class="fas fa-trophy me-2"></i>Top 10 Best-Selling Products
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Rank</th>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Units Sold</th>
                            <th>Revenue</th>
                            <th>Avg Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topProducts as $index => $product)
                        <tr>
                            <td class="text-center">
                                <span class="badge {{ $index < 3 ? 'bg-warning text-dark' : 'bg-secondary' }}" style="font-size: 14px; padding: 8px 12px;">
                                    {{ $index + 1 }}
                                </span>
                            </td>
                            <td>
                                <div class="font-weight-bold">{{ $product->product_name }}</div>
                                <small class="text-muted">{{ $product->product_code }}</small>
                            </td>
                            <td>{{ $product->category->category_name ?? 'N/A' }}</td>
                            <td class="font-weight-bold">{{ number_format($product->units_sold) }}</td>
                            <td class="font-weight-bold text-success">₹{{ number_format($product->total_revenue, 2) }}</td>
                            <td>₹{{ number_format($product->avg_selling_price, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                                <p class="text-muted">No sales data available for the selected period.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Low-Performing Products -->
    @if($lowPerformingProducts->count() > 0)
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-danger bg-opacity-10">
            <h6 class="m-0 font-weight-bold text-danger">
                <i class="fas fa-exclamation-circle me-2"></i>Low-Performing Products (No Sales in 30 Days)
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Seller</th>
                            <th>Current Stock</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lowPerformingProducts as $product)
                        <tr>
                            <td>
                                <div class="font-weight-bold">{{ $product->product_name }}</div>
                                <small class="text-muted">{{ $product->product_code }}</small>
                            </td>
                            <td>{{ $product->category->category_name ?? 'N/A' }}</td>
                            <td>{{ $product->trader->business_name ?? 'N/A' }}</td>
                            <td>{{ number_format($product->current_stock) }}</td>
                            <td>
                                <span class="badge bg-{{ $product->stock_status_label == 'In Stock' ? 'success' : ($product->stock_status_label == 'Low Stock' ? 'warning' : 'danger') }}">
                                    {{ $product->stock_status_label }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.reports.products.show', $product->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye me-1"></i>View
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    <!-- Filters -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filters</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.products') }}">
                <div class="row mb-3">
                    <div class="col-md mb-3">
                        <label for="from_date" class="form-label">From Date</label>
                        <input type="date" name="from_date" id="from_date" value="{{ request('from_date') }}" class="form-control">
                    </div>

                    <div class="col-md mb-3">
                        <label for="to_date" class="form-label">To Date</label>
                        <input type="date" name="to_date" id="to_date" value="{{ request('to_date') }}" class="form-control">
                    </div>

                    <div class="col-md mb-3">
                        <label for="category_id" class="form-label">Category</label>
                        <select name="category_id" id="category_id" class="form-select">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->category_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md mb-3">
                        <label for="search" class="form-label">Search</label>
                        <input type="text" name="search" id="search" value="{{ request('search') }}" 
                            placeholder="Product name, code..." class="form-control">
                    </div>

                    <div class="col-md mb-3">
                        <label for="sort_by" class="form-label">Sort By</label>
                        <select name="sort_by" id="sort_by" class="form-select">
                            <option value="">Default</option>
                            <option value="total_revenue" {{ request('sort_by') == 'total_revenue' ? 'selected' : '' }}>Revenue</option>
                            <option value="units_sold" {{ request('sort_by') == 'units_sold' ? 'selected' : '' }}>Units Sold</option>
                            <option value="inventory_turnover" {{ request('sort_by') == 'inventory_turnover' ? 'selected' : '' }}>Turnover Rate</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter me-2"></i>Apply Filters
                    </button>
                    <a href="{{ route('admin.reports.products') }}" class="btn btn-secondary">
                        <i class="fas fa-times me-2"></i>Clear
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Product Performance Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">All Products Performance</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Seller</th>
                            <th>Units Sold</th>
                            <th>Revenue</th>
                            <th>Avg Price</th>
                            <th>Conversion</th>
                            <th>Turnover</th>
                            <th>Stock</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                        <tr>
                            <td>
                                <div class="font-weight-bold">{{ Str::limit($product->product_name, 40) }}</div>
                                <small class="text-muted">{{ $product->product_code }}</small>
                            </td>
                            <td>{{ $product->category->category_name ?? 'N/A' }}</td>
                            <td>{{ $product->trader->business_name ?? 'N/A' }}</td>
                            <td class="font-weight-bold">{{ number_format($product->units_sold) }}</td>
                            <td class="font-weight-bold text-success">₹{{ number_format($product->total_revenue, 2) }}</td>
                            <td>₹{{ number_format($product->avg_selling_price, 2) }}</td>
                            <td>
                                <span class="badge bg-{{ $product->conversion_rate >= 5 ? 'success' : ($product->conversion_rate >= 2 ? 'warning text-dark' : 'danger') }}">
                                    {{ number_format($product->conversion_rate, 2) }}%
                                </span>
                            </td>
                            <td>{{ number_format($product->inventory_turnover, 2) }}x</td>
                            <td>
                                <div>{{ number_format($product->current_stock) }}</div>
                                <span class="badge bg-{{ $product->stock_status_label == 'In Stock' ? 'success' : ($product->stock_status_label == 'Low Stock' ? 'warning text-dark' : ($product->stock_status_label == 'Out of Stock' ? 'danger' : 'secondary')) }}">
                                    {{ $product->stock_status_label }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.reports.products.show', $product->id) }}?from_date={{ request('from_date') }}&to_date={{ request('to_date') }}" 
                                    class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye me-1"></i>View
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-5">
                                <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                                <p class="text-muted">No products found matching your criteria.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($products->hasPages())
            <div class="mt-3">
                {{ $products->links() }}
            </div>
            @endif
        </div>
    </div>

    <!-- Metrics Legend -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Performance Metrics Explained</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="d-flex align-items-start">
                        <div class="flex-shrink-0">
                            <div class="d-flex align-items-center justify-content-center bg-primary text-white rounded" style="width: 40px; height: 40px;">
                                <i class="fas fa-percentage"></i>
                            </div>
                        </div>
                        <div class="ms-3">
                            <p class="mb-0 font-weight-bold">Conversion Rate</p>
                            <small class="text-muted">Estimated purchase rate based on product age and sales</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="d-flex align-items-start">
                        <div class="flex-shrink-0">
                            <div class="d-flex align-items-center justify-content-center bg-success text-white rounded" style="width: 40px; height: 40px;">
                                <i class="fas fa-sync-alt"></i>
                            </div>
                        </div>
                        <div class="ms-3">
                            <p class="mb-0 font-weight-bold">Inventory Turnover</p>
                            <small class="text-muted">How many times inventory is sold and replaced (annualized)</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="d-flex align-items-start">
                        <div class="flex-shrink-0">
                            <div class="d-flex align-items-center justify-content-center bg-info text-white rounded" style="width: 40px; height: 40px;">
                                <i class="fas fa-warehouse"></i>
                            </div>
                        </div>
                        <div class="ms-3">
                            <p class="mb-0 font-weight-bold">Stock Status</p>
                            <small class="text-muted">Current inventory availability across all variants</small>
                        </div>
                    </div>
                </div>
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
    .bg-opacity-10 {
        --bs-bg-opacity: 0.1;
    }
</style>
@endpush
@endsection
