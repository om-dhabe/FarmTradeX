@extends('admin.layouts.app')

@section('title', 'Parameters Management')
@section('page-title', 'Parameters')

@section('page-header')
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h1 class="mb-2">
            <i class="fas fa-sliders-h me-3"></i>
            Parameters Management
        </h1>
        <p class="mb-0 opacity-75">
            Manage product parameters and quality specifications
        </p>
    </div>
    @if(auth('admin')->user()->hasPermission('masters'))
    <a href="{{ route('admin.parameters.create') }}" class="btn btn-light btn-lg">
        <i class="fas fa-plus me-2"></i>
        Add Parameter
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
                    All Parameters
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
        @if($parameters->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover data-table">
                <thead>
                    <tr>
                        @if(auth('admin')->user()->hasPermission('masters'))
                        <th width="50">
                            <input type="checkbox" id="select-all" class="form-check-input">
                        </th>
                        @endif
                        <th>Parameter Name</th>
                        <th>Slug</th>
                        <th>Data Type</th>
                        <th>Options</th>
                        <th>Required</th>
                        <th>Sub Categories</th>
                        <th>Order</th>
                        <th>Status</th>
                        <th>Created By</th>
                        <th width="150">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($parameters as $parameter)
                    <tr>
                        @if(auth('admin')->user()->hasPermission('masters'))
                        <td>
                            <input type="checkbox" name="parameter_ids[]" value="{{ $parameter->id }}"
                                class="form-check-input parameter-checkbox">
                        </td>
                        @endif
                        <td>
                            <div class="fw-semibold">{{ $parameter->parameter_name }}</div>
                            @if($parameter->description)
                            <small class="text-muted">{{ Str::limit($parameter->description, 50) }}</small>
                            @endif
                        </td>
                        <td>
                            <code class="text-muted">{{ $parameter->parameter_slug }}</code>
                        </td>
                        <td>
                            <span class="badge bg-info">
                                <i class="fas fa-{{
                                    $parameter->data_type == 'text' ? 'font' :
                                    ($parameter->data_type == 'number' ? 'hashtag' :
                                    ($parameter->data_type == 'dropdown' ? 'caret-down' :
                                    ($parameter->data_type == 'checkbox' ? 'check-square' :
                                    ($parameter->data_type == 'radio' ? 'dot-circle' :
                                    ($parameter->data_type == 'textarea' ? 'align-left' : 'calendar')))))
                                }} me-1"></i>
                                {{ $parameter->parameter_type_name }}
                            </span>
                        </td>
                        <td>
                            @if($parameter->isDropdown() && $parameter->options)
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    {{ count($parameter->options) }} options
                                </button>
                                <ul class="dropdown-menu">
                                    @foreach($parameter->options as $option)
                                    <li><span class="dropdown-item-text small">{{ $option }}</span></li>
                                    @endforeach
                                </ul>
                            </div>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($parameter->is_required)
                            <span class="badge bg-danger">
                                <i class="fas fa-asterisk me-1"></i>
                                Required
                            </span>
                            @else
                            <span class="badge bg-secondary">Optional</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-primary">
                                {{ $parameter->sub_categories_count }} subcategories
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-secondary">{{ $parameter->order ?? 0 }}</span>
                        </td>
                        <td>
                            @if($parameter->active)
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
                            @if($parameter->createdBy)
                            <div class="d-flex align-items-center">
                                <div class="user-avatar me-2" style="width: 30px; height: 30px; font-size: 0.75rem;">
                                    {{ substr($parameter->createdBy->name, 0, 2) }}
                                </div>
                                <div>
                                    <div class="fw-semibold small">{{ $parameter->createdBy->name }}</div>
                                </div>
                            </div>
                            @else
                            <span class="text-muted">System</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.parameters.show', $parameter) }}"
                                    class="btn btn-sm btn-outline-info" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if(auth('admin')->user()->hasPermission('masters'))
                                <a href="{{ route('admin.parameters.edit', $parameter) }}"
                                    class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button"
                                    class="btn btn-sm btn-outline-{{ $parameter->active ? 'warning' : 'success' }}"
                                    onclick="toggleStatus({{ $parameter->id }}, '{{ $parameter->active ? 'deactivate' : 'activate' }}')"
                                    title="{{ $parameter->active ? 'Deactivate' : 'Activate' }}">
                                    <i class="fas fa-{{ $parameter->active ? 'pause' : 'play' }}"></i>
                                </button>
                                @if($parameter->sub_categories_count == 0)
                                <button type="button" class="btn btn-sm btn-outline-danger"
                                    onclick="deleteParameter({{ $parameter->id }})" title="Delete">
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
                    Showing {{ $parameters->firstItem() }} to {{ $parameters->lastItem() }}
                    of {{ $parameters->total() }} results
                </small>
            </div>
            <div>
                {{ $parameters->links() }}
            </div>
        </div>
        @else
        <div class="text-center py-5">
            <i class="fas fa-sliders-h text-muted" style="font-size: 4rem;"></i>
            <h4 class="mt-3 text-muted">No Parameters Found</h4>
            <p class="text-muted">Start by creating your first parameter.</p>
            @if(auth('admin')->user()->hasPermission('masters'))
            <a href="{{ route('admin.parameters.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>
                Create First Parameter
            </a>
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
<form id="bulk-form" method="POST" action="{{ route('admin.parameters.bulk-action') }}" style="display: none;">
    @csrf
    <input type="hidden" name="action" id="bulk-action">
    <input type="hidden" name="parameters" id="bulk-parameters">
</form>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        // Handle select all checkbox
        $('#select-all').change(function () {
            $('.parameter-checkbox').prop('checked', $(this).is(':checked'));
            toggleBulkButtons();
        });

        // Handle individual checkbox
        $('.parameter-checkbox').change(function () {
            toggleBulkButtons();

            // Update select all checkbox
            const totalCheckboxes = $('.parameter-checkbox').length;
            const checkedCheckboxes = $('.parameter-checkbox:checked').length;
            $('#select-all').prop('indeterminate', checkedCheckboxes > 0 && checkedCheckboxes < totalCheckboxes);
            $('#select-all').prop('checked', checkedCheckboxes === totalCheckboxes);
        });
    });

    function toggleBulkButtons() {
        const checkedCount = $('.parameter-checkbox:checked').length;
        if (checkedCount > 0) {
            $('#bulk-delete-btn, #bulk-activate-btn, #bulk-deactivate-btn').show();
        } else {
            $('#bulk-delete-btn, #bulk-activate-btn, #bulk-deactivate-btn').hide();
        }
    }

    function deleteParameter(id) {
        if (confirmDelete('Are you sure you want to delete this parameter?')) {
            const form = document.getElementById('delete-form');
            form.action = `/admin/parameters/${id}`;
            form.submit();
        }
    }

    function toggleStatus(id, action) {
        const actionText = action === 'activate' ? 'activate' : 'deactivate';
        if (confirm(`Are you sure you want to ${actionText} this parameter?`)) {
            const form = document.getElementById('toggle-form');
            form.action = `/admin/parameters/${id}/toggle-status`;
            form.submit();
        }
    }

    function bulkDelete() {
        const selectedIds = getSelectedIds();
        if (selectedIds.length === 0) {
            alert('Please select parameters to delete.');
            return;
        }

        if (confirmBulkAction('delete', selectedIds.length)) {
            submitBulkAction('delete', selectedIds);
        }
    }

    function bulkActivate() {
        const selectedIds = getSelectedIds();
        if (selectedIds.length === 0) {
            alert('Please select parameters to activate.');
            return;
        }

        if (confirmBulkAction('activate', selectedIds.length)) {
            submitBulkAction('activate', selectedIds);
        }
    }

    function bulkDeactivate() {
        const selectedIds = getSelectedIds();
        if (selectedIds.length === 0) {
            alert('Please select parameters to deactivate.');
            return;
        }

        if (confirmBulkAction('deactivate', selectedIds.length)) {
            submitBulkAction('deactivate', selectedIds);
        }
    }

    function getSelectedIds() {
        const selectedIds = [];
        $('.parameter-checkbox:checked').each(function () {
            selectedIds.push($(this).val());
        });
        return selectedIds;
    }

    function submitBulkAction(action, ids) {
        document.getElementById('bulk-action').value = action;
        document.getElementById('bulk-parameters').value = JSON.stringify(ids);
        document.getElementById('bulk-form').submit();
    }
</script>
@endpush