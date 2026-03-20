@extends('admin.layouts.app')

@section('title', 'Sub Categories Management')
@section('page-title', 'Sub Categories')

@section('page-header')
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h1 class="mb-2">
            <i class="fas fa-layer-group me-3"></i>
            Sub Categories Management
        </h1>
        <p class="mb-0 opacity-75">
            Manage product sub-categories and their parameter mappings
        </p>
    </div>
    @if(auth('admin')->user()->hasPermission('masters'))
    <a href="{{ route('admin.subcategories.create') }}" class="btn btn-light btn-lg">
        <i class="fas fa-plus me-2"></i>
        Add Sub Category
    </a>
    @endif
</div>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <div class="row align-items-center">
            <div class="col">
                <h5 class="card-title mb-0">
                    <i class="fas fa-list me-2"></i>
                    All Sub Categories
                </h5>
            </div>
        </div>
    </div>
    <div class="card-body">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <!-- Filters -->
        <form method="GET" action="{{ route('admin.subcategories.index') }}" class="mb-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="category_id" class="form-label">Filter by Category</label>
                    <select name="category_id" id="category_id" class="form-select">
                        <option value="">All Categories</option>
                        @foreach($categories as $id => $name)
                        <option value="{{ $id }}" {{ request('category_id')==$id ? 'selected' : '' }}>
                            {{ $name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="search" class="form-label">Search by Name</label>
                    <input type="text" name="search" id="search" class="form-control" placeholder="Enter subcategory name..."
                        value="{{ request('search') }}">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-filter me-1"></i> Filter
                    </button>
                    <a href="{{ route('admin.subcategories.index') }}" class="btn btn-secondary">
                        <i class="fas fa-redo me-1"></i> Reset
                    </a>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Category</th>
                        <th>Sub Category Name</th>
                        <th>Description</th>
                        <th>Image</th>
                        <th>GST %</th>
                        <th>Our Margin %</th>
                        <th>Validity (Days)</th>
                        <th>Parameters</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subCategories as $subCategory)
                    <tr>
                        <td>{{ $subCategory->id }}</td>
                        <td>
                            <span class="badge bg-info">{{ $subCategory->category->category_name }}</span>
                        </td>
                        <td>{{ $subCategory->sub_category_name }}</td>
                        <td>{{ Str::limit($subCategory->description, 50) ?? '-' }}</td>
                        <td>
                            @if($subCategory->image)
                            <img src="{{ asset('storage/' . $subCategory->image) }}"
                                alt="{{ $subCategory->sub_category_name }}" class="img-thumbnail"
                                style="max-height: 50px;">
                            @else
                            <span class="text-muted">No image</span>
                            @endif
                        </td>
                        <td>{{ $subCategory->gst_percentage ?? 0 }}%</td>
                        <td><strong>{{ $subCategory->our_margin ?? 0 }}%</strong></td>
                        <td>{{ $subCategory->inventory_validity_days ?? 7 }} Days</td>
                        <td>
                            <span class="badge bg-secondary">{{ $subCategory->parameters_count }}
                                params</span>
                        </td>
                        <td>
                            @if($subCategory->active)
                            <span class="badge bg-success">Active</span>
                            @else
                            <span class="badge bg-danger">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.subcategories.show', $subCategory->id) }}"
                                    class="btn btn-sm btn-outline-info" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.subcategories.edit', $subCategory->id) }}"
                                    class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.subcategories.delete', $subCategory->id) }}" method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Are you sure you want to delete this sub category?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11" class="text-center py-4">
                            <div class="text-muted">
                                <i class="fas fa-layer-group fa-3x mb-3"></i>
                                <p>No sub categories found.</p>
                                @if(!request()->hasAny(['category_id', 'search']))
                                <a href="{{ route('admin.subcategories.create') }}" class="btn btn-primary">
                                    Create First Sub Category
                                </a>
                                @else
                                <a href="{{ route('admin.subcategories.index') }}" class="btn btn-secondary">
                                    Clear Filters
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($subCategories->hasPages())
        <div class="d-flex justify-content-center mt-3">
            {{ $subCategories->links() }}
        </div>
                    @endif
                </div>
            </div>
        </div>
@endsection
@push('scripts')
<script>
    // Auto-hide alerts after 5 seconds
    setTimeout(function () {
        $('.alert').fadeOut('slow');
    }, 5000);
</script>
@endpush