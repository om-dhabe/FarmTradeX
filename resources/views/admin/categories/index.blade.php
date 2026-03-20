@extends('admin.layouts.app')

@section('title', 'Categories Management')
@section('page-title', 'Categories')

@section('page-header')
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h1 class="mb-2">
            <i class="fas fa-tags me-3"></i>
            Categories Management
        </h1>
        <p class="mb-0 opacity-75">
            Manage product categories and their hierarchical structure
        </p>
    </div>
    @if(auth('admin')->user()->hasPermission('masters'))
    <a href="{{ route('admin.categories.create') }}" class="btn btn-light btn-lg">
        <i class="fas fa-plus me-2"></i>
        Add Category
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
                    All Categories
                </h5>
            </div>
            <div class="col-auto">
                <div class="d-flex gap-2">
                    @if(auth('admin')->user()->hasPermission('masters'))
                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="bulkDelete()"
                        id="bulk-delete-btn" style="display: none;">
                        <i class="fas fa-trash me-1"></i>
                        Delete Selected
                    </button>
                    <button type="button" class="btn btn-outline-success btn-sm" onclick="bulkActivate()"
                        id="bulk-activate-btn" style="display: none;">
                        <i class="fas fa-check me-1"></i>
                        Activate Selected
                    </button>
                    <button type="button" class="btn btn-outline-warning btn-sm" onclick="bulkDeactivate()"
                        id="bulk-deactivate-btn" style="display: none;">
                        <i class="fas fa-times me-1"></i>
                        Deactivate Selected
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="card-body">
        <!-- Filters -->
        <form method="GET" action="{{ route('admin.categories.index') }}" class="mb-4">
            <div class="row g-3">
                <div class="col-md-5">
                    <label for="search" class="form-label">Search by Name</label>
                    <input type="text" name="search" id="search" class="form-control" placeholder="Enter category name..."
                        value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label">Filter by Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status')=='active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status')=='inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-filter me-1"></i> Filter
                    </button>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                        <i class="fas fa-redo me-1"></i> Reset
                    </a>
                </div>
            </div>
        </form>

        @if($categories->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover data-table">
                <thead>
                    <tr>
                        @if(auth('admin')->user()->hasPermission('masters'))
                        <th width="50">
                            <input type="checkbox" id="select-all" class="form-check-input">
                        </th>
                        @endif
                        <th>Image</th>
                        <th>Category Name</th>
                        <th>Slug</th>
                        <th>Sub Categories</th>
                        <th>Order</th>
                        <th>Status</th>
                        <th>Created By</th>
                        <th>Created Date</th>
                        <th width="150">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                    <tr>
                        @if(auth('admin')->user()->hasPermission('masters'))
                        <td>
                            <input type="checkbox" name="category_ids[]" value="{{ $category->id }}"
                                class="form-check-input category-checkbox">
                        </td>
                        @endif
                        <td>
                            @if($category->image)
                            <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->category_name }}"
                                class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                            @else
                            <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                style="width: 50px; height: 50px;">
                                <i class="fas fa-image text-muted"></i>
                            </div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $category->category_name }}</div>
                            @if($category->description)
                            <small class="text-muted">{{ Str::limit($category->description, 50) }}</small>
                            @endif
                        </td>
                        <td>
                            <code class="text-muted">{{ $category->category_slug }}</code>
                        </td>
                        <td>
                            <span class="badge bg-info">
                                {{ $category->sub_categories_count }} subcategories
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-secondary">{{ $category->order ?? 0 }}</span>
                        </td>
                        <td>
                            @if($category->active)
                            <span class="badge bg-success">
                                <i class="fas fa-check me-1"></i>
                                Active
                            </span>
                            @else
                            <span class="badge bg-danger">
                                <i class="fas fa-times me-1"></i>
                                Inactive
                            </span>
                            @endif
                        </td>
                        <td>
                            @if($category->createdBy)
                            <div class="d-flex align-items-center">
                                <div class="user-avatar me-2" style="width: 30px; height: 30px; font-size: 0.75rem;">
                                    {{ substr($category->createdBy->name, 0, 2) }}
                                </div>
                                <div>
                                    <div class="fw-semibold small">{{ $category->createdBy->name }}</div>
                                </div>
                            </div>
                            @else
                            <span class="text-muted">System</span>
                            @endif
                        </td>
                        <td>
                            <div>{{ $category->created_at->format('M j, Y') }}</div>
                            <small class="text-muted">{{ $category->created_at->format('g:i A') }}</small>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.categories.show', $category) }}"
                                    class="btn btn-sm btn-outline-info" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if(auth('admin')->user()->hasPermission('masters'))
                                <a href="{{ route('admin.categories.edit', $category) }}"
                                    class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button"
                                    class="btn btn-sm btn-outline-{{ $category->active ? 'warning' : 'success' }}"
                                    onclick="toggleStatus({{ $category->id }}, '{{ $category->active ? 'deactivate' : 'activate' }}')"
                                    title="{{ $category->active ? 'Deactivate' : 'Activate' }}">
                                    <i class="fas fa-{{ $category->active ? 'pause' : 'play' }}"></i>
                                </button>
                                @if($category->sub_categories_count == 0)
                                <button type="button" class="btn btn-sm btn-outline-danger"
                                    onclick="deleteCategory({{ $category->id }})" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                                @endif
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
                <small class="text-muted">
                    Showing {{ $categories->firstItem() }} to {{ $categories->lastItem() }}
                    of {{ $categories->total() }} results
                </small>
            </div>
            <div>
                {{ $categories->links() }}
            </div>
        </div>
        @else
        <div class="text-center py-5">
            <i class="fas fa-tags text-muted" style="font-size: 4rem;"></i>
            @if(request()->hasAny(['search', 'status']))
            <h4 class="mt-3 text-muted">No Categories Found</h4>
            <p class="text-muted">No categories match your filter criteria.</p>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                <i class="fas fa-redo me-2"></i>
                Clear Filters
            </a>
            @else
                <h4 class="mt-3 text-muted">No Categories Found</h4>
                <p class="text-muted">Start by creating your first product category.</p>
                @if(auth('admin')->user()->hasPermission('masters'))
                <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>
                    Create First Category
                </a>
                @endif
            @endif
        </div>
        @endif
    </div>
</div>

<!-- Delete Form -->
<form id="delete-form" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<!-- Toggle Status Form -->
<form id="toggle-form" method="POST" style="display: none;">
    @csrf
    @method('PATCH')
</form>

<!-- Bulk Action Form -->
<form id="bulk-form" method="POST" action="{{ route('admin.categories.bulk-action') }}" style="display: none;">
    @csrf
    <input type="hidden" name="action" id="bulk-action">
    <input type="hidden" name="categories" id="bulk-categories">
</form>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        // Handle select all checkbox
        $('#select-all').change(function () {
            $('.category-checkbox').prop('checked', $(this).is(':checked'));
            toggleBulkButtons();
        });

        // Handle individual checkbox
        $('.category-checkbox').change(function () {
            toggleBulkButtons();

            // Update select all checkbox
            const totalCheckboxes = $('.category-checkbox').length;
            const checkedCheckboxes = $('.category-checkbox:checked').length;
            $('#select-all').prop('indeterminate', checkedCheckboxes > 0 && checkedCheckboxes < totalCheckboxes);
            $('#select-all').prop('checked', checkedCheckboxes === totalCheckboxes);
        });
    });

    function toggleBulkButtons() {
        const checkedCount = $('.category-checkbox:checked').length;
        if (checkedCount > 0) {
            $('#bulk-delete-btn, #bulk-activate-btn, #bulk-deactivate-btn').show();
        } else {
            $('#bulk-delete-btn, #bulk-activate-btn, #bulk-deactivate-btn').hide();
        }
    }

    function deleteCategory(id) {
        if (confirmDelete('Are you sure you want to delete this category?')) {
            const form = document.getElementById('delete-form');
            form.action = `/admin/categories/${id}`;
            form.submit();
        }
    }

    function toggleStatus(id, action) {
        const actionText = action === 'activate' ? 'activate' : 'deactivate';
        if (confirm(`Are you sure you want to ${actionText} this category?`)) {
            const form = document.getElementById('toggle-form');
            form.action = `/admin/categories/${id}/toggle-status`;
            form.submit();
        }
    }

    function bulkDelete() {
        const selectedIds = getSelectedIds();
        if (selectedIds.length === 0) {
            alert('Please select categories to delete.');
            return;
        }

        if (confirmBulkAction('delete', selectedIds.length)) {
            submitBulkAction('delete', selectedIds);
        }
    }

    function bulkActivate() {
        const selectedIds = getSelectedIds();
        if (selectedIds.length === 0) {
            alert('Please select categories to activate.');
            return;
        }

        if (confirmBulkAction('activate', selectedIds.length)) {
            submitBulkAction('activate', selectedIds);
        }
    }

    function bulkDeactivate() {
        const selectedIds = getSelectedIds();
        if (selectedIds.length === 0) {
            alert('Please select categories to deactivate.');
            return;
        }

        if (confirmBulkAction('deactivate', selectedIds.length)) {
            submitBulkAction('deactivate', selectedIds);
        }
    }

    function getSelectedIds() {
        const selectedIds = [];
        $('.category-checkbox:checked').each(function () {
            selectedIds.push($(this).val());
        });
        return selectedIds;
    }

    function submitBulkAction(action, ids) {
        document.getElementById('bulk-action').value = action;
        document.getElementById('bulk-categories').value = JSON.stringify(ids);
        document.getElementById('bulk-form').submit();
    }
</script>
@endpush