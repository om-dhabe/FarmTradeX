@extends('admin.layouts.app')

@section('title', 'Edit Product - ' . ($product->product_name ?? 'Product'))

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0">Edit Product</h1>
                <p class="text-muted mb-0">Modify product details and settings</p>
            </div>
            <div>
                <a href="{{ route('admin.products.show', $product->id) }}" class="btn btn-info me-2">
                    <i class="fas fa-eye me-1"></i> View Product
                </a>
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back to Products
                </a>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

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
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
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
                                        @foreach ($subCategories as $subCategory)
                                            <option value="{{ $subCategory->id }}"
                                                {{ old('sub_category_id', $product->sub_category_id) == $subCategory->id ? 'selected' : '' }}>
                                                {{ $subCategory->sub_category_name }}
                                            </option>
                                        @endforeach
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
                                        id="product_name" name="product_name"
                                        value="{{ old('product_name', $product->product_name) }}" required>
                                    @error('product_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="hsn_code" class="form-label">HSN Code</label>
                                    <input type="text" class="form-control @error('hsn_code') is-invalid @enderror"
                                        id="hsn_code" name="hsn_code" value="{{ old('hsn_code', $product->hsn_code) }}">
                                    @error('hsn_code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="short_description" class="form-label">Short Description</label>
                                <input type="text" class="form-control @error('short_description') is-invalid @enderror"
                                    id="short_description" name="short_description"
                                    value="{{ old('short_description', $product->short_description) }}" maxlength="500">
                                @error('short_description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>


                        </div>
                    </div>

                    <!-- Dynamic Custom Fields (loaded based on subcategory) -->
                    <div id="custom-fields-container" class="card mb-4"
                        style="{{ $product->subCategory ? '' : 'display: none;' }}">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fas fa-list-ul me-2"></i>Subcategory-Specific Parameters</h5>
                        </div>
                        <div class="card-body">
                            <div id="custom-fields-content">
                                @if ($product->parameterValues && $product->subCategory && $product->subCategory->parameters)
                                    <div class="row">
                                        @foreach ($product->parameterValues as $paramValue)
                                            @php
                                                $subCategoryParam = $product->subCategory->parameters->firstWhere(
                                                    'id',
                                                    $paramValue->parameter_id,
                                                );
                                                $isMandatory = $subCategoryParam
                                                    ? $subCategoryParam->pivot->mandatory_flag
                                                    : false;
                                            @endphp
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label
                                                        class="form-label fw-bold">{{ $paramValue->parameter->parameter_name }}
                                                        {{ $isMandatory ? '<span class="text-danger">*</span>' : '' }}</label>
                                                    <input type="text"
                                                        name="custom_fields[{{ $paramValue->parameter->parameter_slug }}]"
                                                        class="form-control"
                                                        value="{{ old('custom_fields.' . $paramValue->parameter->parameter_slug, $paramValue->value) }}"
                                                        placeholder="Enter {{ $paramValue->parameter->parameter_name }}"
                                                        {{ $isMandatory ? 'required' : '' }} maxlength="255">
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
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
                                    <input type="text"
                                        class="form-control @error('brand_trademark') is-invalid @enderror"
                                        id="brand_trademark" name="brand_trademark"
                                        value="{{ old('brand_trademark', $product->brand_trademark) }}" maxlength="200">
                                    @error('brand_trademark')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="origin_of_commodity" class="form-label">Origin of Commodity</label>
                                    <input type="text"
                                        class="form-control @error('origin_of_commodity') is-invalid @enderror"
                                        id="origin_of_commodity" name="origin_of_commodity"
                                        value="{{ old('origin_of_commodity', $product->origin_of_commodity) }}"
                                        maxlength="200">
                                    <small class="text-muted">e.g., Maharashtra, Karnataka, etc.</small>
                                    @error('origin_of_commodity')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="local_name" class="form-label">Local Name</label>
                                    <input type="text" class="form-control @error('local_name') is-invalid @enderror"
                                        id="local_name" name="local_name"
                                        value="{{ old('local_name', $product->local_name) }}" maxlength="200">
                                    @error('local_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="commodity_specification" class="form-label">Commodity Specification</label>
                                <textarea class="form-control @error('commodity_specification') is-invalid @enderror" id="commodity_specification"
                                    name="commodity_specification" rows="3" maxlength="1000">{{ old('commodity_specification', $product->commodity_specification) }}</textarea>
                                <small class="text-muted">Detailed specifications of the commodity (max 1000
                                    characters)</small>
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
                                    <select class="form-select @error('format_type') is-invalid @enderror"
                                        id="format_type" name="format_type" required>
                                        <option value="regular"
                                            {{ old('format_type', $product->format_type) == 'regular' ? 'selected' : '' }}>
                                            Regular</option>
                                        <option value="mandi"
                                            {{ old('format_type', $product->format_type) == 'mandi' ? 'selected' : '' }}>
                                            Mandi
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
                                    <option value="same_day" {{ (old('dispatch_schedule') ?? $product->dispatch_schedule) == 'same_day' ? 'selected' : '' }}>Same day (Order received today → Dispatch today)</option>
                                    <option value="day_2" {{ (old('dispatch_schedule') ?? $product->dispatch_schedule) == 'day_2' ? 'selected' : '' }}>Next day (Order received today → Dispatch tomorrow)</option>
                                    <option value="day_3" {{ (old('dispatch_schedule') ?? $product->dispatch_schedule) == 'day_3' ? 'selected' : '' }}>Day 3 (Order received today → Dispatch after 2 days)</option>
                                    <option value="day_4" {{ (old('dispatch_schedule') ?? $product->dispatch_schedule) == 'day_4' ? 'selected' : '' }}>Day 4 (Order received today → Dispatch after 3 days)</option>
                                    <option value="day_5" {{ (old('dispatch_schedule') ?? $product->dispatch_schedule) == 'day_5' ? 'selected' : '' }}>Day 5 (Order received today → Dispatch after 4 days)</option>
                                    <option value="day_6" {{ (old('dispatch_schedule') ?? $product->dispatch_schedule) == 'day_6' ? 'selected' : '' }}>Day 6 (Order received today → Dispatch after 5 days)</option>
                                    <option value="to_be_confirmed" {{ (old('dispatch_schedule') ?? $product->dispatch_schedule) == 'to_be_confirmed' ? 'selected' : '' }}>To be confirmed upon order</option>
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
                                    <input type="text"
                                        class="form-control @error('dispatch_country') is-invalid @enderror"
                                        id="dispatch_country" name="dispatch_country"
                                        value="{{ old('dispatch_country', $product->dispatch_country ?? 'India') }}"
                                        maxlength="100">
                                    @error('dispatch_country')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="dispatch_state_id" class="form-label">Dispatch State</label>
                                    <select class="form-select @error('dispatch_state_id') is-invalid @enderror"
                                        id="dispatch_state_id" name="dispatch_state_id">
                                        <option value="">Select State</option>
                                        @foreach ($states as $state)
                                            <option value="{{ $state->id }}"
                                                {{ old('dispatch_state_id', $product->dispatch_state_id) == $state->id ? 'selected' : '' }}>
                                                {{ $state->state_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('dispatch_state_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="dispatch_city" class="form-label">Dispatch City</label>
                                    <input type="text"
                                        class="form-control @error('dispatch_city') is-invalid @enderror"
                                        id="dispatch_city" name="dispatch_city"
                                        value="{{ old('dispatch_city', $product->dispatch_city) }}" maxlength="100">
                                    @error('dispatch_city')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="dispatch_pincode" class="form-label">Dispatch Pincode</label>
                                    <input type="text"
                                        class="form-control @error('dispatch_pincode') is-invalid @enderror"
                                        id="dispatch_pincode" name="dispatch_pincode"
                                        value="{{ old('dispatch_pincode', $product->dispatch_pincode) }}" maxlength="20">
                                    @error('dispatch_pincode')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="dispatch_port" class="form-label">Dispatch Port</label>
                                    <input type="text"
                                        class="form-control @error('dispatch_port') is-invalid @enderror"
                                        id="dispatch_port" name="dispatch_port"
                                        value="{{ old('dispatch_port', $product->dispatch_port) }}" maxlength="255">
                                    @error('dispatch_port')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="supply_area" class="form-label">Supply Area</label>
                                <input type="text" class="form-control @error('supply_area') is-invalid @enderror"
                                    id="supply_area" name="supply_area"
                                    value="{{ old('supply_area', $product->supply_area) }}">
                                @error('supply_area')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Images -->
                    <div class="card mb-4">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="mb-0"><i class="fas fa-images me-2"></i>Product Images</h5>
                        </div>
                        <div class="card-body">
                            <!-- Current Images -->
                            @if ($product->image_primary || $product->image_gallery)
                                <div class="mb-3">
                                    <h6>Current Images</h6>
                                    <div class="row">
                                        @if ($product->image_primary)
                                            <div class="col-md-4 mb-3">
                                                <div class="card">
                                                    <img src="{{ asset('storage/' . $product->image_primary) }}"
                                                        class="card-img-top" alt="Primary Image"
                                                        style="height: 150px; object-fit: cover;">
                                                    <div class="card-body p-2">
                                                        <small class="text-muted">Primary Image</small>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                        @if ($product->image_gallery)
                                            @php $galleryImages = $product->image_gallery ?? []; @endphp
                                            @if (is_array($galleryImages))
                                                @foreach ($galleryImages as $image)
                                                    <div class="col-md-4 mb-3">
                                                        <div class="card">
                                                            <img src="{{ asset('storage/' . $image) }}"
                                                                class="card-img-top" alt="Gallery Image"
                                                                style="height: 150px; object-fit: cover;">
                                                            <div class="card-body p-2">
                                                                <small class="text-muted">Gallery Image</small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            @endif

                            <div class="mb-3">
                                <label for="image_primary" class="form-label">Replace Primary Image</label>
                                <input type="file" class="form-control @error('image_primary') is-invalid @enderror"
                                    id="image_primary" name="image_primary" accept="image/*">
                                <small class="form-text text-muted">Leave empty to keep current image. Accepted formats:
                                    JPG, PNG, WEBP (Max 2MB)</small>
                                @error('image_primary')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="image_gallery" class="form-label">Replace Gallery Images (Max 5)</label>
                                <input type="file" class="form-control @error('image_gallery.*') is-invalid @enderror"
                                    id="image_gallery" name="image_gallery[]" multiple accept="image/*">
                                <small class="form-text text-muted">Leave empty to keep current images. You can upload up
                                    to 5 images. Accepted formats: JPG, PNG, WEBP (Max 2MB each)</small>
                                @error('image_gallery.*')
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
                            @if ($product->approval_status == 1)
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active"
                                        value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">
                                        Active
                                    </label>
                                    <small class="form-text text-muted d-block">
                                        Active products are visible to buyers
                                    </small>
                                </div>
                            @else
                                <div class="alert alert-warning">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Product status cannot be changed until approved.
                                </div>
                            @endif

                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured"
                                    value="1"
                                    {{ old('is_featured', $product->is_featured ?? false) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_featured">
                                    Featured Product
                                </label>
                                <small class="form-text text-muted d-block">
                                    Featured products appear in highlights
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- Product Info -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Product Information</h5>
                        </div>
                        <div class="card-body">
                            <p class="text-muted small mb-2">
                                <i class="fas fa-hashtag me-1"></i> Product Code:
                                <strong>{{ $product->product_code }}</strong>
                            </p>
                            <p class="text-muted small mb-2">
                                <i class="fas fa-user me-1"></i> Created by:
                                <strong>{{ $product->created_by_type == 'admin' ? 'Admin' : $product->trader->organization_name ?? 'Unknown' }}</strong>
                            </p>
                            <p class="text-muted small mb-2">
                                <i class="fas fa-calendar me-1"></i> Created:
                                <strong>{{ $product->created_at->format('d M Y') }}</strong>
                            </p>
                            <p class="text-muted small mb-2">
                                <i class="fas fa-check-circle me-1"></i> Approval Status:
                                @if ($product->approval_status == 0)
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($product->approval_status == 1)
                                    <span class="badge bg-success">Approved</span>
                                @else
                                    <span class="badge bg-danger">Rejected</span>
                                @endif
                            </p>
                            @if ($product->approved_at)
                                <p class="text-muted small mb-0">
                                    <i class="fas fa-clock me-1"></i> Approved:
                                    <strong>{{ $product->approved_at->format('d M Y') }}</strong>
                                </p>
                            @endif
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="card">
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-save me-1"></i> Update Product
                                </button>
                                <a href="{{ route('admin.products.show', $product->id) }}" class="btn btn-info">
                                    <i class="fas fa-eye me-1"></i> View Product
                                </a>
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
            document.getElementById('category_id').addEventListener('change', function() {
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
            document.getElementById('sub_category_id').addEventListener('change', function() {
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
                                const requiredMark = param.is_required ?
                                    '<span class="text-danger">*</span>' : '';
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
            });

            // Image preview
            document.getElementById('image_primary').addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file && file.size > 2048 * 1024) { // 2MB
                    alert('Primary image size should not exceed 2MB');
                    this.value = '';
                }
            });

            document.getElementById('image_gallery').addEventListener('change', function(e) {
                const files = e.target.files;
                if (files.length > 5) {
                    alert('Maximum 5 gallery images allowed');
                    this.value = '';
                }
                for (let i = 0; i < files.length; i++) {
                    if (files[i].size > 2048 * 1024) { // 2MB
                        alert(`Gallery image "${files[i].name}" exceeds 2MB limit`);
                        this.value = '';
                        break;
                    }
                }
            });
        </script>
    @endpush
@endsection
