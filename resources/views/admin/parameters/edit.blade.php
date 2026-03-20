@extends('admin.layouts.app')

@section('title', 'Edit Parameter')
@section('page-title', 'Parameters')

@section('page-header')
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h1 class="mb-2">
            <i class="fas fa-edit me-3"></i>
            Edit Parameter
        </h1>
        <p class="mb-0 opacity-75">
            Update parameter details and specifications
        </p>
    </div>
    <a href="{{ route('admin.parameters.index') }}" class="btn btn-outline-secondary btn-lg">
        <i class="fas fa-arrow-left me-2"></i>
        Back to List
    </a>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    Parameter Details
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.parameters.update', $parameter) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label for="parameter_name" class="form-label">
                                Parameter Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('parameter_name') is-invalid @enderror"
                                id="parameter_name" name="parameter_name"
                                value="{{ old('parameter_name', $parameter->parameter_name) }}" required autofocus>
                            @error('parameter_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="order" class="form-label">Display Order</label>
                            <input type="number" class="form-control @error('order') is-invalid @enderror" id="order"
                                name="order" value="{{ old('order', $parameter->order) }}" min="0">
                            @error('order')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description"
                            name="description" rows="3">{{ old('description', $parameter->description) }}</textarea>
                        @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="data_type" class="form-label">
                            Data Type <span class="text-danger">*</span>
                        </label>
                        <select class="form-select @error('data_type') is-invalid @enderror" id="data_type"
                            name="data_type" required onchange="toggleOptionsField()">
                            @foreach($parameterTypes as $key => $type)
                            <option value="{{ $key }}" {{ old('data_type', $parameter->data_type) == $key ? 'selected' :
                                '' }}>
                                {{ $type }}
                            </option>
                            @endforeach
                        </select>
                        @error('data_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3" id="options-field">
                        <label for="options" class="form-label">Options</label>
                        <textarea class="form-control @error('options') is-invalid @enderror" id="options"
                            name="options" rows="5">{{ old('options', $optionsString) }}</textarea>
                        @error('options')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Enter one option per line</small>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="card bg-light mb-3">
                                <div class="card-body">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="is_required"
                                            name="is_required" value="1" {{ old('is_required', $parameter->is_required)
                                        ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_required">
                                            <i class="fas fa-asterisk text-danger me-1"></i>
                                            <strong>Required Parameter</strong>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card bg-light mb-3">
                                <div class="card-body">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="active" name="active"
                                            value="1" {{ old('active', $parameter->active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="active">
                                            <i class="fas fa-check-circle text-success me-1"></i>
                                            <strong>Active Status</strong>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('admin.parameters.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-2"></i>
                            Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            Update Parameter
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="fas fa-link me-2"></i>
                    Usage Information
                </h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="text-muted small">Parameter Slug</label>
                    <div><code>{{ $parameter->parameter_slug }}</code></div>
                </div>
                <div class="mb-3">
                    <label class="text-muted small">Mapped to Subcategories</label>
                    <div>
                        <span class="badge bg-primary">
                            {{ $parameter->subCategories->count() }} subcategories
                        </span>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="text-muted small">Created</label>
                    <div>{{ $parameter->created_at->format('M j, Y g:i A') }}</div>
                    @if($parameter->createdBy)
                    <small class="text-muted">by {{ $parameter->createdBy->name }}</small>
                    @endif
                </div>
                @if($parameter->updated_at != $parameter->created_at)
                <div>
                    <label class="text-muted small">Last Updated</label>
                    <div>{{ $parameter->updated_at->format('M j, Y g:i A') }}</div>
                    @if($parameter->updatedBy)
                    <small class="text-muted">by {{ $parameter->updatedBy->name }}</small>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleOptionsField() {
        const dataType = document.getElementById('data_type').value;
        const optionsField = document.getElementById('options-field');

        if (['dropdown', 'checkbox', 'radio'].includes(dataType)) {
            optionsField.style.display = 'block';
        } else {
            optionsField.style.display = 'none';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        toggleOptionsField();
    });
</script>
@endpush