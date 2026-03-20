@extends('admin.layouts.app')

@section('title', 'View Parameter')
@section('page-title', 'Parameters')

@section('page-header')
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h1 class="mb-2">
            <i class="fas fa-sliders-h me-3"></i>
            {{ $parameter->parameter_name }}
        </h1>
        <p class="mb-0 opacity-75">
            Parameter details and usage information
        </p>
    </div>
    <div class="d-flex gap-2">
        @if(auth('admin')->user()->hasPermission('masters'))
        <a href="{{ route('admin.parameters.edit', $parameter) }}" class="btn btn-primary btn-lg">
            <i class="fas fa-edit me-2"></i>
            Edit Parameter
        </a>
        @endif
        <a href="{{ route('admin.parameters.index') }}" class="btn btn-outline-secondary btn-lg">
            <i class="fas fa-arrow-left me-2"></i>
            Back to List
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    Parameter Information
                </h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="text-muted small">Parameter Name</label>
                        <div class="h5">{{ $parameter->parameter_name }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">Parameter Slug</label>
                        <div><code class="fs-6">{{ $parameter->parameter_slug }}</code></div>
                    </div>
                </div>

                @if($parameter->description)
                <div class="row mb-3">
                    <div class="col-12">
                        <label class="text-muted small">Description</label>
                        <div>{{ $parameter->description }}</div>
                    </div>
                </div>
                @endif

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="text-muted small">Data Type</label>
                        <div>
                            <span class="badge bg-info fs-6">
                                <i class="fas fa-{{
                                    $parameter->data_type == 'text' ? 'font' :
                                    ($parameter->data_type == 'number' ? 'hashtag' :
                                    ($parameter->data_type == 'dropdown' ? 'caret-down' :
                                    ($parameter->data_type == 'checkbox' ? 'check-square' :
                                    ($parameter->data_type == 'radio' ? 'dot-circle' :
                                    ($parameter->data_type == 'textarea' ? 'align-left' : 'calendar')))))
                                }} me-2"></i>
                                {{ $parameter->parameter_type_name }}
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted small">Required</label>
                        <div>
                            @if($parameter->is_required)
                            <span class="badge bg-danger fs-6">
                                <i class="fas fa-asterisk me-1"></i>
                                Required
                            </span>
                            @else
                            <span class="badge bg-secondary fs-6">Optional</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted small">Status</label>
                        <div>
                            @if($parameter->active)
                            <span class="badge bg-success fs-6">
                                <i class="fas fa-check me-1"></i>
                                Active
                            </span>
                            @else
                            <span class="badge bg-danger fs-6">
                                <i class="fas fa-times me-1"></i>
                                Inactive
                            </span>
                            @endif
                        </div>
                    </div>
                </div>

                @if($parameter->isDropdown() && $parameter->options)
                <div class="row mb-3">
                    <div class="col-12">
                        <label class="text-muted small">Options</label>
                        <div class="card bg-light">
                            <div class="card-body">
                                <ul class="mb-0">
                                    @foreach($parameter->options as $option)
                                    <li>{{ $option }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <div class="row">
                    <div class="col-md-6">
                        <label class="text-muted small">Display Order</label>
                        <div><span class="badge bg-secondary fs-6">{{ $parameter->order ?? 0 }}</span></div>
                    </div>
                </div>
            </div>
        </div>

        @if($parameter->subCategories->count() > 0)
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-layer-group me-2"></i>
                    Mapped Sub Categories
                    <span class="badge bg-primary ms-2">{{ $parameter->subCategories->count() }}</span>
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Sub Category</th>
                                <th>Category</th>
                                <th>Mandatory</th>
                                <th>Order</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($parameter->subCategories as $subCategory)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.subcategories.show', $subCategory) }}"
                                        class="text-decoration-none">
                                        {{ $subCategory->sub_category_name }}
                                    </a>
                                </td>
                                <td>
                                    <span class="badge bg-info">
                                        {{ $subCategory->category->category_name }}
                                    </span>
                                </td>
                                <td>
                                    @if($subCategory->pivot->mandatory_flag)
                                    <span class="badge bg-danger">
                                        <i class="fas fa-asterisk me-1"></i>
                                        Mandatory
                                    </span>
                                    @else
                                    <span class="badge bg-secondary">Optional</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ $subCategory->pivot->order ?? 0 }}</span>
                                </td>
                                <td>
                                    @if($subCategory->active)
                                    <span class="badge bg-success">Active</span>
                                    @else
                                    <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="fas fa-clock me-2"></i>
                    Audit Information
                </h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="text-muted small">Created</label>
                    <div>{{ $parameter->created_at->format('M j, Y') }}</div>
                    <small class="text-muted">{{ $parameter->created_at->format('g:i A') }}</small>
                    @if($parameter->createdBy)
                    <div class="mt-1">
                        <span class="badge bg-light text-dark">
                            {{ $parameter->createdBy->name }}
                        </span>
                    </div>
                    @endif
                </div>

                @if($parameter->updated_at != $parameter->created_at)
                <div class="mb-3">
                    <label class="text-muted small">Last Updated</label>
                    <div>{{ $parameter->updated_at->format('M j, Y') }}</div>
                    <small class="text-muted">{{ $parameter->updated_at->format('g:i A') }}</small>
                    @if($parameter->updatedBy)
                    <div class="mt-1">
                        <span class="badge bg-light text-dark">
                            {{ $parameter->updatedBy->name }}
                        </span>
                    </div>
                    @endif
                </div>
                @endif

                <hr>

                <div>
                    <label class="text-muted small">Usage Statistics</label>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>Sub Categories</span>
                        <span class="badge bg-primary">{{ $parameter->subCategories->count() }}</span>
                    </div>
                </div>
            </div>
        </div>

        @if(auth('admin')->user()->hasPermission('masters'))
        <div class="card mt-3">
            <div class="card-header bg-danger bg-opacity-10">
                <h6 class="card-title mb-0 text-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Danger Zone
                </h6>
            </div>
            <div class="card-body">
                @if($parameter->subCategories->count() > 0)
                <p class="small text-muted mb-2">
                    Cannot delete this parameter as it is mapped to {{ $parameter->subCategories->count() }}
                    subcategory(ies).
                </p>
                <button class="btn btn-outline-danger btn-sm w-100" disabled>
                    <i class="fas fa-trash me-2"></i>
                    Delete Parameter
                </button>
                @else
                <p class="small text-muted mb-2">
                    Permanently delete this parameter. This action cannot be undone.
                </p>
                <form action="{{ route('admin.parameters.delete', $parameter) }}" method="POST"
                    onsubmit="return confirm('Are you sure you want to delete this parameter? This action cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm w-100">
                        <i class="fas fa-trash me-2"></i>
                        Delete Parameter
                    </button>
                </form>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>
@endsection