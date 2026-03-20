@extends('admin.layouts.app')

@section('title', 'Create New Product')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Create New Product (Admin)</h1>
            <p class="text-muted mb-0">Add a new product to the platform (auto-approved)</p>
        </div>
        <div>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Products
            </a>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="row">
            <div class="col-lg-8">
                <!-- Basic Information -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Basic Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="category_id" class="form-label">Category <span
                                        class="text-danger">*</span></label>
                                <select class="form-select @error('category_id') is-invalid @enderror" id="category_id"
                                    name="category_id" required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id')==$category->id ?
                                        'selected' : '' }}>
                                        {{ $category->category_name }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="sub_category_id" class="form-label">Sub Category</label>
                                <select class="form-select @error('sub_category_id') is-invalid @enderror"
                                    id="sub_category_id" name="sub_category_id">
                                    <option value="">Select Sub Category</option>
                                </select>
                                @error('sub_category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-8">
                                <label for="product_name" class="form-label">Product Name <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('product_name') is-invalid @enderror"
                                    id="product_name" name="product_name" value="{{ old('product_name') }}" required>
                                @error('product_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="hsn_code" class="form-label">HSN Code</label>
                                <input type="text" class="form-control @error('hsn_code') is-invalid @enderror"
                                    id="hsn_code" name="hsn_code" value="{{ old('hsn_code') }}">
                                @error('hsn_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="short_description" class="form-label">Short Description</label>
                            <input type="text" class="form-control @error('short_description') is-invalid @enderror"
                                id="short_description" name="short_description" value="{{ old('short_description') }}"
                                maxlength="500">
                            @error('short_description')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>


                    </div>
                </div>

                <!-- Dynamic Custom Fields (loaded based on subcategory) -->
                <div id="custom-fields-container" class="card mb-4" style="display: none;">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-list-ul me-2"></i>Subcategory-Specific Parameters</h5>
                    </div>
                    <div class="card-body">
                        <div id="custom-fields-content">
                            <!-- Dynamic parameter fields will be inserted here -->
                        </div>
                    </div>
                </div>

                <!-- Commodity Specifications (Legacy Fields) -->
                <div class="card mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0"><i class="fas fa-box-open me-2"></i>Commodity Specifications</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="brand_trademark" class="form-label">Brand/Trademark</label>
                                <input type="text" class="form-control @error('brand_trademark') is-invalid @enderror"
                                    id="brand_trademark" name="brand_trademark" value="{{ old('brand_trademark') }}" maxlength="200">
                                @error('brand_trademark')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="origin_of_commodity" class="form-label">Origin of Commodity</label>
                                <input type="text" class="form-control @error('origin_of_commodity') is-invalid @enderror"
                                    id="origin_of_commodity" name="origin_of_commodity" value="{{ old('origin_of_commodity') }}"
                                    maxlength="200">
                                <small class="text-muted">e.g., Maharashtra, Karnataka, etc.</small>
                                @error('origin_of_commodity')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="local_name" class="form-label">Local Name</label>
                                <input type="text" class="form-control @error('local_name') is-invalid @enderror" id="local_name"
                                    name="local_name" value="{{ old('local_name') }}" maxlength="200">
                                @error('local_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                
                        <div class="mb-3">
                            <label for="commodity_specification" class="form-label">Commodity Specification</label>
                            <textarea class="form-control @error('commodity_specification') is-invalid @enderror"
                                id="commodity_specification" name="commodity_specification" rows="3"
                                maxlength="1000">{{ old('commodity_specification') }}</textarea>
                            <small class="text-muted">Detailed specifications of the commodity (max 1000 characters)</small>
                            @error('commodity_specification')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Product Format -->
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-cog me-2"></i>Product Format</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="format_type" class="form-label">Format Type <span
                                        class="text-danger">*</span></label>
                                <select class="form-select @error('format_type') is-invalid @enderror" id="format_type"
                                    name="format_type" required>
                                    <option value="regular" {{ old('format_type')=='regular' ? 'selected' : '' }}>
                                        Regular</option>
                                    <option value="mandi" {{ old('format_type')=='mandi' ? 'selected' : '' }}>Mandi
                                    </option>
                                </select>
                                <small class="text-muted">
                                    <i class="fas fa-info-circle"></i>
                                    Pricing and order quantities are set at consignment/inventory level
                                </small>
                                @error('format_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dispatch Location -->
                <div class="card mb-4">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>Dispatch Location</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="dispatch_schedule" class="form-label">Dispatch Schedule <span class="text-danger">*</span></label>
                                <select class="form-select @error('dispatch_schedule') is-invalid @enderror" id="dispatch_schedule" name="dispatch_schedule" required>
                                    <option value="">Select Dispatch Commitment</option>
                                    <option value="same_day" {{ old('dispatch_schedule') == 'same_day' ? 'selected' : '' }}>Same day (Order received today → Dispatch today)</option>
                                    <option value="day_2" {{ old('dispatch_schedule') == 'day_2' ? 'selected' : '' }}>Next day (Order received today → Dispatch tomorrow)</option>
                                    <option value="day_3" {{ old('dispatch_schedule') == 'day_3' ? 'selected' : '' }}>Day 3 (Order received today → Dispatch after 2 days)</option>
                                    <option value="day_4" {{ old('dispatch_schedule') == 'day_4' ? 'selected' : '' }}>Day 4 (Order received today → Dispatch after 3 days)</option>
                                    <option value="day_5" {{ old('dispatch_schedule') == 'day_5' ? 'selected' : '' }}>Day 5 (Order received today → Dispatch after 4 days)</option>
                                    <option value="day_6" {{ old('dispatch_schedule') == 'day_6' ? 'selected' : '' }}>Day 6 (Order received today → Dispatch after 5 days)</option>
                                    <option value="to_be_confirmed" {{ old('dispatch_schedule') == 'to_be_confirmed' ? 'selected' : '' }}>To be confirmed upon order</option>
                                </select>
                                <small class="text-muted">Select a firm dispatch day commitment.</small>
                                @error('dispatch_schedule')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="dispatch_country" class="form-label">Dispatch Country</label>
                                <input type="text" class="form-control @error('dispatch_country') is-invalid @enderror" id="dispatch_country"
                                    name="dispatch_country" value="{{ old('dispatch_country', 'India') }}" maxlength="100">
                                @error('dispatch_country')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="dispatch_state_id" class="form-label">Dispatch State <span
                                        class="text-danger">*</span></label>
                                <select class="form-select @error('dispatch_state_id') is-invalid @enderror" id="dispatch_state_id"
                                    name="dispatch_state_id" required>
                                    <option value="">Select State</option>
                                    @foreach($states as $state)
                                    <option value="{{ $state->id }}" {{ old('dispatch_state_id')==$state->id ? 'selected' : '' }}>
                                        {{ $state->state_name }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('dispatch_state_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="dispatch_city_id" class="form-label">Dispatch City</label>
                                <select class="form-select @error('dispatch_city_id') is-invalid @enderror" id="dispatch_city_id"
                                    name="dispatch_city_id">
                                    <option value="">Select City</option>
                                </select>
                                @error('dispatch_city_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Images -->
                <div class="card mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0"><i class="fas fa-images me-2"></i>Product Images</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="images" class="form-label">Upload Images (Max 5)</label>
                            <input type="file" class="form-control @error('images.*') is-invalid @enderror" id="images"
                                name="images[]" multiple accept="image/*">
                            <small class="form-text text-muted">You can upload up to 5 images. Accepted formats: JPG,
                                PNG, WEBP (Max 2MB each)</small>
                            @error('images.*')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Status Settings -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Status Settings</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-1"></i>
                            Admin-created products are <strong>auto-approved</strong> and <strong>active</strong> by
                            default.
                        </div>

                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                                checked>
                            <label class="form-check-label" for="is_active">
                                Active
                            </label>
                            <small class="form-text text-muted d-block">
                                Active products are visible to buyers
                            </small>
                        </div>

                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured"
                                value="1" {{ old('is_featured') ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_featured">
                                Featured Product
                            </label>
                            <small class="form-text text-muted d-block">
                                Featured products appear in highlights
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Additional Info -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Additional Information</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted small mb-2">
                            <i class="fas fa-user me-1"></i> Created by: <strong>Admin</strong>
                        </p>
                        <p class="text-muted small mb-2">
                            <i class="fas fa-check-circle me-1"></i> Approval: <strong
                                class="text-success">Auto-approved</strong>
                        </p>
                        <p class="text-muted small mb-0">
                            <i class="fas fa-info-circle me-1"></i> Admin products bypass trader approval workflow
                        </p>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="card">
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-1"></i> Create Product
                            </button>
                            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i> Cancel
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
    // Load subcategories when category changes
    document.getElementById('category_id').addEventListener('change', function () {
        const categoryId = this.value;
        const subCategorySelect = document.getElementById('sub_category_id');
        const customFieldsContainer = document.getElementById('custom-fields-container');
        const customFieldsContent = document.getElementById('custom-fields-content');

        subCategorySelect.innerHTML = '<option value="">Select Sub Category</option>';
        customFieldsContainer.style.display = 'none';
        customFieldsContent.innerHTML = '';

        if (!categoryId) return;

        fetch(`/admin/categories/${categoryId}/subcategories`)
            .then(response => response.json())
            .then(subcategories => {
                subcategories.forEach(subcat => {
                    const option = document.createElement('option');
                    option.value = subcat.id;
                    option.textContent = subcat.sub_category_name;
                    subCategorySelect.appendChild(option);
                });
            })
            .catch(error => console.error('Error loading subcategories:', error));
    });

    // Load custom parameters when subcategory changes
    document.getElementById('sub_category_id').addEventListener('change', function () {
        const subcategoryId = this.value;
        const customFieldsContainer = document.getElementById('custom-fields-container');
        const customFieldsContent = document.getElementById('custom-fields-content');

        if (!subcategoryId) {
            customFieldsContainer.style.display = 'none';
            customFieldsContent.innerHTML = '';
            return;
        }

        fetch(`/api/subcategories/${subcategoryId}/parameters`)
            .then(response => response.json())
            .then(data => {
                if (data && data.length > 0) {
                    customFieldsContainer.style.display = 'block';
                    let fieldsHTML = '<div class="row">';

                    data.forEach(param => {
                        const requiredMark = param.is_required ? '<span class="text-danger">*</span>' : '';
                        const required = param.is_required ? 'required' : '';
                        const fieldName = `custom_fields[${param.parameter_slug}]`;

                        fieldsHTML += `
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">${param.parameter_name} ${requiredMark}</label>
                                    <input type="text"
                                           name="${fieldName}"
                                           class="form-control"
                                           placeholder="Enter ${param.parameter_name}"
                                           ${required}
                                           maxlength="255">
                                </div>
                            </div>
                        `;
                    });

                    fieldsHTML += '</div>';
                    customFieldsContent.innerHTML = fieldsHTML;
                } else {
                    customFieldsContainer.style.display = 'none';
                    customFieldsContent.innerHTML = '';
                }
            })
            .catch(error => {
                console.error('Error loading parameters:', error);
                customFieldsContainer.style.display = 'none';
                customFieldsContent.innerHTML = '';
            });
    });    // Load cities when dispatch state changes
        document.getElementById('dispatch_state_id').addEventListener('change', function () {
        const stateId = this.value;
            const citySelect = document.getElementById('dispatch_city_id');

        citySelect.innerHTML = '<option value="">Select City</option>';

        if (!stateId) return;

            fetch(`/api/cities/${stateId}`)
            .then(response => response.json())
            .then(cities => {
                cities.forEach(city => {
                    const option = document.createElement('option');
                    option.value = city.id;
                    option.textContent = city.city_name;
                    citySelect.appendChild(option);
                });
            })
            .catch(error => console.error('Error loading cities:', error));
    });

    // Image preview
    document.getElementById('images').addEventListener('change', function (e) {
        const files = e.target.files;
        if (files.length > 5) {
            alert('Maximum 5 images allowed');
            this.value = '';
        }
    });
</script>
@endpush
@endsection