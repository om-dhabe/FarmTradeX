@extends('admin.layouts.app')

@section('title', 'Edit Sub Category')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Edit Sub Category: {{ $subCategory->sub_category_name }}</h3>
                    <a href="{{ route('admin.subcategories.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Sub Categories
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.subcategories.update', $subCategory) }}" method="POST"
                        enctype="multipart/form-data" id="subcategory-form">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="category_id" class="form-label">Category *</label>
                                    <select class="form-control @error('category_id') is-invalid @enderror"
                                        id="category_id" name="category_id" required>
                                        <option value="">Select Category</option>
                                        @foreach($categories as $id => $name)
                                        <option value="{{ $id }}" {{ (old('category_id', $subCategory->category_id) ==
                                            $id) ? 'selected' : '' }}>
                                            {{ $name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="sub_category_name" class="form-label">Sub Category Name *</label>
                                    <input type="text"
                                        class="form-control @error('sub_category_name') is-invalid @enderror"
                                        id="sub_category_name" name="sub_category_name"
                                        value="{{ old('sub_category_name', $subCategory->sub_category_name) }}"
                                        placeholder="Enter sub category name" required>
                                    @error('sub_category_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Current slug: <code>{{ $subCategory->sub_category_slug }}</code>
                                    </small>
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror"
                                        id="description" name="description" rows="3"
                                        placeholder="Enter description">{{ old('description', $subCategory->description) }}</textarea>
                                    @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="image" class="form-label">Sub Category Image</label>
                                    <input type="file" class="form-control @error('image') is-invalid @enderror"
                                        id="image" name="image" accept="image/*" onchange="previewImage(this)">
                                    @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Accepted formats: JPG, PNG, GIF (Max: 2MB)
                                    </small>
                                </div>

                                <div class="mb-3" id="imagePreview">
                                    @if($subCategory->image)
                                    <img id="preview" src="{{ asset('storage/' . $subCategory->image) }}"
                                        alt="Current Image" class="img-fluid rounded border" style="max-height: 200px;">
                                    <small class="d-block mt-2 text-muted">Current Image</small>
                                    @else
                                    <img id="preview" src="#" alt="Image Preview" class="img-fluid rounded border"
                                        style="max-height: 200px; display: none;">
                                    @endif
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="gst_percentage" class="form-label">GST Percentage (%)</label>
                                            <input type="number"
                                                class="form-control @error('gst_percentage') is-invalid @enderror"
                                                id="gst_percentage" name="gst_percentage"
                                                value="{{ old('gst_percentage', $subCategory->gst_percentage ?? 0) }}"
                                                min="0" max="100" step="0.01" placeholder="0.00">
                                            @error('gst_percentage')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="our_margin" class="form-label">Our Margin (%)</label>
                                            <input type="number"
                                                class="form-control @error('our_margin') is-invalid @enderror"
                                                id="our_margin" name="our_margin"
                                                value="{{ old('our_margin', $subCategory->our_margin ?? 0) }}" min="0"
                                                max="100" step="0.01" placeholder="0.00">
                                            @error('our_margin')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="inventory_validity_days" class="form-label">Inventory Validity Period (Days)</label>
                                            <input type="number"
                                                class="form-control @error('inventory_validity_days') is-invalid @enderror"
                                                id="inventory_validity_days" name="inventory_validity_days"
                                                value="{{ old('inventory_validity_days', $subCategory->inventory_validity_days ?? 7) }}"
                                                min="1" placeholder="7">
                                            <small class="text-muted">Number of days an inventory listing remains active before expiring.</small>
                                            @error('inventory_validity_days')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="order" class="form-label">Display Order</label>
                                            <input type="number"
                                                class="form-control @error('order') is-invalid @enderror" id="order"
                                                name="order" value="{{ old('order', $subCategory->order ?? 0) }}"
                                                min="0" placeholder="0">
                                            @error('order')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="active" name="active"
                                            value="1" {{ old('active', $subCategory->active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="active">
                                            Active
                                        </label>
                                    </div>
                                    <small class="form-text text-muted">
                                        Inactive sub categories won't be visible to traders
                                    </small>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="mb-3">
                            <h5 class="mb-3">
                                <i class="fas fa-sliders-h"></i> Parameters Mapping
                                <small class="text-muted">(Select applicable parameters for this sub category)</small>
                            </h5>

                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th width="50">
                                                <input type="checkbox" id="select-all" class="form-check-input">
                                            </th>
                                            <th>Parameter Name</th>
                                            <th>Description</th>
                                            <th width="150" class="text-center">Mandatory</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($parameters as $parameter)
                                        @php
                                        $isSelected = in_array($parameter->id, old('parameters', $selectedParameters));
                                        $isMandatory = in_array($parameter->id, old('mandatory_parameters',
                                        $mandatoryParameters));
                                        @endphp
                                        <tr>
                                            <td>
                                                <input type="checkbox" class="form-check-input parameter-checkbox"
                                                    name="parameters[]" value="{{ $parameter->id }}"
                                                    id="param_{{ $parameter->id }}" {{ $isSelected ? 'checked' : '' }}>
                                            </td>
                                            <td>
                                                <label for="param_{{ $parameter->id }}" class="mb-0">
                                                    {{ $parameter->parameter_name }}
                                                </label>
                                            </td>
                                            <td>{{ $parameter->description ?? '-' }}</td>
                                            <td class="text-center">
                                                <input type="checkbox" class="form-check-input mandatory-checkbox"
                                                    name="mandatory_parameters[]" value="{{ $parameter->id }}"
                                                    id="mandatory_{{ $parameter->id }}" {{ $isMandatory ? 'checked' : ''
                                                    }}>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted">
                                                No parameters available. Please create parameters first.
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.subcategories.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Sub Category
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function previewImage(input) {
        const preview = document.getElementById('preview');

        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };

            reader.readAsDataURL(input.files[0]);
        }
    }

    // Select all parameters
    document.getElementById('select-all')?.addEventListener('change', function () {
        const checkboxes = document.querySelectorAll('.parameter-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
    });

    // Auto-check parameter when mandatory is checked
    document.querySelectorAll('.mandatory-checkbox').forEach(function (mandatoryCheckbox) {
        mandatoryCheckbox.addEventListener('change', function () {
            if (this.checked) {
                const parameterId = this.value;
                const paramCheckbox = document.getElementById('param_' + parameterId);
                if (paramCheckbox) {
                    paramCheckbox.checked = true;
                }
            }
        });
    });

    // Uncheck mandatory when parameter is unchecked
    document.querySelectorAll('.parameter-checkbox').forEach(function (paramCheckbox) {
        paramCheckbox.addEventListener('change', function () {
            if (!this.checked) {
                const parameterId = this.value;
                const mandatoryCheckbox = document.getElementById('mandatory_' + parameterId);
                if (mandatoryCheckbox) {
                    mandatoryCheckbox.checked = false;
                }
            }
        });
    });
</script>
@endpush