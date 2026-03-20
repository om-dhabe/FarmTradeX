@extends('admin.layouts.app')

@section('title', 'Create Parameter')
@section('page-title', 'Parameters')

@section('page-header')
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h1 class="mb-2">
            <i class="fas fa-sliders-h me-3"></i>
            Create Parameter
        </h1>
        <p class="mb-0 opacity-75">
            Add a new product parameter or quality specification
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
                <form action="{{ route('admin.parameters.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label for="parameter_name" class="form-label">
                                Parameter Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('parameter_name') is-invalid @enderror"
                                id="parameter_name" name="parameter_name" value="{{ old('parameter_name') }}"
                                placeholder="e.g., Moisture Content, Color, Grade" required autofocus>
                            @error('parameter_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">A unique name for this parameter</small>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="order" class="form-label">Display Order</label>
                            <input type="number" class="form-control @error('order') is-invalid @enderror" id="order"
                                name="order" value="{{ old('order', 0) }}" min="0">
                            @error('order')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Lower numbers appear first</small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description"
                            name="description" rows="3"
                            placeholder="Brief description of this parameter">{{ old('description') }}</textarea>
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
                            <option value="">Select data type</option>
                            @foreach($parameterTypes as $key => $type)
                            <option value="{{ $key }}" {{ old('data_type')==$key ? 'selected' : '' }}>
                                {{ $type }}
                            </option>
                            @endforeach
                        </select>
                        @error('data_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Choose how this parameter will be inputted</small>
                    </div>

                    <div class="mb-3" id="options-field" style="display: none;">
                        <label for="options" class="form-label">
                            Options <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control @error('options') is-invalid @enderror" id="options"
                            name="options" rows="5"
                            placeholder="Enter one option per line&#10;e.g.,&#10;Option 1&#10;Option 2&#10;Option 3">{{ old('options') }}</textarea>
                        @error('options')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">
                            <i class="fas fa-info-circle"></i>
                            Enter one option per line for dropdown, checkbox, or radio types
                        </small>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="card bg-light mb-3">
                                <div class="card-body">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="is_required"
                                            name="is_required" value="1" {{ old('is_required') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_required">
                                            <i class="fas fa-asterisk text-danger me-1"></i>
                                            <strong>Required Parameter</strong>
                                        </label>
                                    </div>
                                    <small class="text-muted d-block mt-1">
                                        Users must provide this parameter value
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card bg-light mb-3">
                                <div class="card-body">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="active" name="active"
                                            value="1" {{ old('active', true) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="active">
                                            <i class="fas fa-check-circle text-success me-1"></i>
                                            <strong>Active Status</strong>
                                        </label>
                                    </div>
                                    <small class="text-muted d-block mt-1">
                                        Active parameters can be assigned to subcategories
                                    </small>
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
                            Create Parameter
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card bg-info bg-opacity-10 border-info">
            <div class="card-header bg-info bg-opacity-25 border-info">
                <h6 class="card-title mb-0 text-info">
                    <i class="fas fa-lightbulb me-2"></i>
                    Parameter Types Guide
                </h6>
            </div>
            <div class="card-body">
                <ul class="list-unstyled small mb-0">
                    <li class="mb-2">
                        <strong><i class="fas fa-font text-primary me-2"></i>Text:</strong>
                        Single line text input
                    </li>
                    <li class="mb-2">
                        <strong><i class="fas fa-hashtag text-success me-2"></i>Number:</strong>
                        Numeric values only
                    </li>
                    <li class="mb-2">
                        <strong><i class="fas fa-caret-down text-warning me-2"></i>Dropdown:</strong>
                        Select from predefined options
                    </li>
                    <li class="mb-2">
                        <strong><i class="fas fa-check-square text-info me-2"></i>Checkbox:</strong>
                        Multiple selection allowed
                    </li>
                    <li class="mb-2">
                        <strong><i class="fas fa-dot-circle text-danger me-2"></i>Radio:</strong>
                        Single selection from options
                    </li>
                    <li class="mb-2">
                        <strong><i class="fas fa-align-left text-secondary me-2"></i>Textarea:</strong>
                        Multi-line text input
                    </li>
                    <li class="mb-2">
                        <strong><i class="fas fa-calendar text-dark me-2"></i>Date:</strong>
                        Date picker input
                    </li>
                </ul>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="fas fa-question-circle me-2"></i>
                    Quick Tips
                </h6>
            </div>
            <div class="card-body">
                <ul class="small mb-0">
                    <li class="mb-2">Use clear, descriptive names for parameters</li>
                    <li class="mb-2">Options are required for Dropdown, Checkbox, and Radio types</li>
                    <li class="mb-2">Set display order to control parameter sequence</li>
                    <li class="mb-2">Mark as required if the parameter is mandatory for all products</li>
                </ul>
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
            document.getElementById('options').required = true;
        } else {
            optionsField.style.display = 'none';
            document.getElementById('options').required = false;
            document.getElementById('options').value = '';
        }
    }

    // Check on page load for old() values
    document.addEventListener('DOMContentLoaded', function () {
        toggleOptionsField();
    });
</script>
@endpush