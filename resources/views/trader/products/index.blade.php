@extends('trader.layouts.app')

@section('title', request('view') == 'inventory' ? 'Manage Inventory' : 'My Products')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                @if (request('view') == 'inventory')
                    <h1 class="h3 mb-0 text-gray-800">Manage Inventory</h1>
                    <p class="text-muted mb-0">Update stock and pricing for your products</p>
                @else
                    <h1 class="h3 mb-0 text-gray-800">My Products</h1>
                    <p class="text-muted mb-0">Manage your product listings</p>
                @endif
            </div>
            <a href="{{ route('trader.products.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Product
            </a>
        </div>

        <!-- Alert Messages -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Products</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-boxes fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pending Approval
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['pending'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-clock fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Approved</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['approved'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-danger shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Rejected</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['rejected'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-times-circle fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters and Search -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-primary">
                <h6 class="m-0 font-weight-bold text-white">Product Filters</h6>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('trader.products.index') }}" class="row g-3">
                    <div class="col-md-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending Approval
                            </option>
                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected
                            </option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive
                            </option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label for="search" class="form-label">Search</label>
                        <input type="text" name="search" id="search" class="form-control"
                            placeholder="Product name, code, HSN..." value="{{ request('search') }}">
                    </div>

                    <div class="col-md-2">
                        <label for="sort_by" class="form-label">Sort By</label>
                        <select name="sort_by" id="sort_by" class="form-select">
                            <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Date
                                Created
                            </option>
                            <option value="product_name" {{ request('sort_by') == 'product_name' ? 'selected' : '' }}>Name
                            </option>
                            <option value="base_price" {{ request('sort_by') == 'base_price' ? 'selected' : '' }}>Price
                            </option>
                            <option value="approval_status" {{ request('sort_by') == 'approval_status' ? 'selected' : '' }}>
                                Status</option>
                        </select>
                    </div>

                    <div class="col-md-1">
                        <label for="sort_order" class="form-label">Order</label>
                        <select name="sort_order" id="sort_order" class="form-select">
                            <option value="desc" {{ request('sort_order') == 'desc' ? 'selected' : '' }}>DESC</option>
                            <option value="asc" {{ request('sort_order') == 'asc' ? 'selected' : '' }}>ASC</option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                        <a href="{{ route('trader.products.index') }}" class="btn btn-secondary">
                            <i class="fas fa-redo"></i> Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Products Table -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-primary">
                <h6 class="m-0 font-weight-bold text-white">Products List</h6>
            </div>
            <div class="card-body">
                @if ($products->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%">#</th>
                                    <th width="10%">Image</th>
                                    <th width="25%">Product Name</th>
                                    <th width="15%">Category</th>
                                    <th width="10%">Price</th>
                                    <th width="10%">Status</th>
                                    <th width="10%">Approval</th>
                                    <th width="15%" class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($products as $product)
                                    <tr>
                                        <td>{{ $loop->iteration + ($products->currentPage() - 1) * $products->perPage() }}
                                        </td>
                                        <td>
                                            @if ($product->image_primary)
                                                <img src="{{ asset('storage/' . $product->image_primary) }}"
                                                    alt="{{ $product->product_name }}" class="img-thumbnail"
                                                    style="max-width: 60px; max-height: 60px;">
                                            @else
                                                <img src="{{ asset('images/no-image.png') }}" alt="No image"
                                                    class="img-thumbnail" style="max-width: 60px; max-height: 60px;">
                                            @endif
                                        </td>
                                        <td>
                                            <strong>{{ $product->product_name }}</strong><br>
                                            <small class="text-muted">
                                                Code: {{ $product->product_code }}<br>
                                                HSN: {{ $product->hsn_code ?? 'N/A' }}
                                            </small>
                                            @if ($product->expires_at)
                                                <br>
                                                @if ($product->isExpired())
                                                    <span class="badge bg-danger mt-1">
                                                        <i class="fas fa-exclamation-triangle"></i> Expired
                                                    </span>
                                                @elseif($product->isExpiringSoon(7))
                                                    <span class="badge bg-warning mt-1">
                                                        <i class="fas fa-clock"></i> Expiring Soon
                                                        ({{ $product->daysUntilExpiry() }}d)
                                                    </span>
                                                @endif
                                            @endif
                                        </td>
                                        <td>
                                            {{ $product->category->category_name ?? 'N/A' }}<br>
                                            <small
                                                class="text-muted">{{ $product->subCategory->sub_category_name ?? '' }}</small>
                                        </td>
                                        <td>
                                            <strong>₹{{ number_format($product->base_price, 2) }}</strong><br>
                                            <small class="text-muted">{{ ucfirst($product->format_type) }}</small>
                                        </td>
                                        <td>
                                            @if ($product->is_active)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-secondary">Inactive</span>
                                            @endif
                                        </td>
                                        <td>
                                            @switch($product->approval_status)
                                                @case(0)
                                                    <span class="badge bg-warning text-dark">
                                                        <i class="fas fa-clock"></i> Pending
                                                    </span>
                                                @break

                                                @case(1)
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-check"></i> Approved
                                                    </span>
                                                @break

                                                @case(2)
                                                    <span class="badge bg-danger">
                                                        <i class="fas fa-times"></i> Rejected
                                                    </span>
                                                @break
                                            @endswitch

                                            @if ($product->approval_remarks)
                                                <br><small
                                                    class="text-muted">{{ Str::limit($product->approval_remarks, 30) }}</small>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('trader.products.show', $product->id) }}"
                                                    class="btn btn-sm btn-info" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('trader.products.preview', $product->id) }}"
                                                    class="btn btn-sm btn-secondary" title="Preview (Buyer View)">
                                                    <i class="fas fa-external-link-alt"></i>
                                                </a>
                                                <a href="{{ route('trader.products.inventory.index', $product->id) }}"
                                                    class="btn btn-sm btn-info" title="Manage Inventory">
                                                    <i class="fas fa-boxes"></i>
                                                </a>
                                                <a href="{{ route('trader.products.edit', $product->id) }}"
                                                    class="btn btn-sm btn-primary" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>

                                                @if ($product->is_approved)
                                                    <form
                                                        action="{{ route('trader.products.toggle-status', $product->id) }}"
                                                        method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit"
                                                            class="btn btn-sm btn-{{ $product->is_active ? 'warning' : 'success' }}"
                                                            title="{{ $product->is_active ? 'Deactivate' : 'Activate' }}"
                                                            onclick="return confirm('Are you sure you want to {{ $product->is_active ? 'deactivate' : 'activate' }} this product?')">
                                                            <i
                                                                class="fas fa-{{ $product->is_active ? 'toggle-off' : 'toggle-on' }}"></i>
                                                        </button>
                                                    </form>
                                                @endif

                                                @if (!$product->is_approved || !$product->is_active)
                                                    <form action="{{ route('trader.products.destroy', $product->id) }}"
                                                        method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger"
                                                            title="Delete"
                                                            onclick="return confirm('Are you sure you want to delete this product?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div>
                            Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of
                            {{ $products->total() }}
                            products
                        </div>
                        <div>
                            {{ $products->links() }}
                        </div>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">No products found</h4>
                        <p class="text-muted">
                            @if (request()->has('status') || request()->has('search'))
                                Try adjusting your filters or search criteria.
                            @else
                                Get started by adding your first product!
                            @endif
                        </p>
                        <a href="{{ route('trader.products.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add New Product
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .border-left-primary {
            border-left: 0.25rem solid #4e73df !important;
        }

        .border-left-success {
            border-left: 0.25rem solid #1cc88a !important;
        }

        .border-left-warning {
            border-left: 0.25rem solid #f6c23e !important;
        }

        .border-left-danger {
            border-left: 0.25rem solid #e74a3b !important;
        }
    </style>
@endpush
