@extends('trader.layouts.app')

@section('title', 'Edit Product - ' . ($product->product_name ?? 'Product'))

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="mb-0">Edit Product: {{ $product->product_name }}</h4>
                            <div>
                                <a href="{{ route('trader.products.preview', $product->id) }}"
                                    class="btn btn-secondary btn-sm" title="Preview as buyer view" target="_blank">
                                    <i class="fas fa-external-link-alt"></i> Preview
                                </a>
                                <a href="{{ route('trader.products.index') }}" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-arrow-left"></i> Back to Products
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">

                        @if ($product->approval_status == 1)
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> This product has been approved. Some fields may be
                                restricted
                                from editing.
                            </div>
                        @endif

                        <!-- Error Messages -->
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <h5 class="alert-heading"><i class="fas fa-exclamation-triangle"></i> Please fix the
                                    following errors:</h5>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle"></i> {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        <!-- Multi-Step Progress Indicator -->
                        <div class="mb-4">
                            <div class="step-progress">
                                <div class="step active" id="step-indicator-1">
                                    <div class="step-circle">1</div>
                                    <div class="step-label">Basic Details</div>
                                </div>
                                <div class="step" id="step-indicator-2">
                                    <div class="step-circle">2</div>
                                    <div class="step-label">Commodity Specs</div>
                                </div>
                                <div class="step" id="step-indicator-3">
                                    <div class="step-circle">3</div>
                                    <div class="step-label">Dispatch & Supply</div>
                                </div>
                                <div class="step" id="step-indicator-4">
                                    <div class="step-circle">4</div>
                                    <div class="step-label">Pricing Format</div>
                                </div>
                                <div class="step" id="step-indicator-5">
                                    <div class="step-circle">5</div>
                                    <div class="step-label">Preview & Submit</div>
                                </div>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('trader.products.update', $product->id) }}"
                            enctype="multipart/form-data" id="productForm">
                            @csrf
                            @method('PUT')

                            <!-- Step 1: Basic Details -->
                            <div class="form-step" id="step-1">
                                <h5 class="border-bottom pb-2 mb-3">Step 1: Basic Product Information</h5>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Category <span
                                                    class="text-danger">*</span></label>
                                            <select name="category_id" id="category_id" class="form-select" required>
                                                <option value="">-- Select Category --</option>
                                                @foreach ($categories as $cat)
                                                    <option value="{{ $cat->id }}"
                                                        {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                                                        {{ $cat->category_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('category_id')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Sub Category <span
                                                    class="text-danger">*</span></label>
                                            <select name="sub_category_id" id="sub_category_id" class="form-select"
                                                required>
                                                <option value="">-- Select Sub Category --</option>
                                                @foreach ($subCategories as $subCat)
                                                    <option value="{{ $subCat->id }}"
                                                        {{ $product->sub_category_id == $subCat->id ? 'selected' : '' }}>
                                                        {{ $subCat->sub_category_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('sub_category_id')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Product Name <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="product_name" id="product_name" class="form-control"
                                                value="{{ $product->product_name }}" required maxlength="255">
                                            @error('product_name')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">HSN Code</label>
                                            <input type="text" name="hsn_code" id="hsn_code" class="form-control"
                                                value="{{ $product->hsn_code }}" maxlength="20">
                                            @error('hsn_code')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>



                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Primary Image</label>
                                            @if ($product->image_primary)
                                                <div class="mb-2">
                                                    <img src="{{ asset('storage/' . $product->image_primary) }}"
                                                        alt="Current" class="img-thumbnail" style="max-width: 150px;">
                                                    <p class="small text-muted">Current image</p>
                                                </div>
                                            @endif
                                            <input type="file" name="image_primary" id="image_primary"
                                                class="form-control" accept="image/*">
                                            <small class="text-muted">Leave blank to keep current image. Max size:
                                                2MB</small>
                                            @error('image_primary')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Gallery Images (up to 5)</label>
                                            @if ($product->gallery_images)
                                                <div class="mb-2">
                                                    <div class="row">
                                                        @foreach (json_decode($product->gallery_images) as $img)
                                                            <div class="col-md-3 mb-2">
                                                                <img src="{{ asset('storage/' . $img) }}" alt="Gallery"
                                                                    class="img-thumbnail" style="max-width: 80px;">
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                    <p class="small text-muted">Current gallery images</p>
                                                </div>
                                            @endif
                                            <input type="file" name="gallery_images[]" id="gallery_images"
                                                class="form-control" accept="image/*" multiple>
                                            <small class="text-muted">Upload new images to replace existing ones</small>
                                            @error('gallery_images')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Product Video URL (YouTube/Vimeo)</label>
                                            <input type="url" name="video_url" id="video_url" class="form-control"
                                                value="{{ $product->video_url }}"
                                                placeholder="https://youtube.com/watch?v=...">
                                            @error('video_url')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between mt-4">
                                    <a href="{{ route('trader.products.show', $product->id) }}"
                                        class="btn btn-secondary">
                                        <i class="fas fa-times"></i> Cancel
                                    </a>
                                    <button type="button" class="btn btn-primary next-step" data-next="2">
                                        Next: Commodity Specs <i class="fas fa-arrow-right"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Step 2: Commodity Specifications -->
                            <div class="form-step d-none" id="step-2">
                                <h5 class="border-bottom pb-2 mb-3">Step 2: Commodity Specifications</h5>

                                <!-- Legacy Fields (hardcoded in products table) -->
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Brand/Trademark</label>
                                            <input type="text" name="brand_trademark" class="form-control"
                                                value="{{ $product->brand_trademark }}" maxlength="200">
                                            @error('brand_trademark')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Origin of Commodity</label>
                                            <input type="text" name="origin_of_commodity" class="form-control"
                                                value="{{ $product->origin_of_commodity }}" maxlength="200">
                                            <small class="text-muted">e.g., Maharashtra, Karnataka, etc.</small>
                                            @error('origin_of_commodity')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Local Name</label>
                                            <input type="text" name="local_name" class="form-control"
                                                value="{{ $product->local_name }}" maxlength="200">
                                            @error('local_name')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Commodity Specification</label>
                                            <textarea name="commodity_specification" class="form-control" rows="3" maxlength="1000">{{ $product->commodity_specification }}</textarea>
                                            <small class="text-muted">Detailed specifications of the commodity</small>
                                            @error('commodity_specification')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- Dynamic Custom Fields (loaded based on subcategory) -->
                                <div id="custom-fields-container" class="row" style="display: none;">
                                    <div class="col-md-12">
                                        <h6 class="text-primary border-bottom pb-2 mb-3">
                                            <i class="fas fa-list-ul"></i> Subcategory-Specific Fields
                                        </h6>
                                    </div>
                                    <div id="custom-fields-content" class="col-md-12">
                                        <!-- Dynamic fields will be inserted here -->
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Quality Standards & Certifications</label>
                                            <div class="row">
                                                @php
                                                    $qualityStandards = $product->quality_standards ?? [];
                                                    // Decode JSON string if needed
                                                    if (is_string($qualityStandards)) {
                                                        $qualityStandards = json_decode($qualityStandards, true) ?? [];
                                                    }
                                                    if (!is_array($qualityStandards)) {
                                                        $qualityStandards = [];
                                                    }
                                                @endphp
                                                <div class="col-md-3">
                                                    <div class="form-check">
                                                        <input type="checkbox" class="form-check-input"
                                                            name="quality_standards[]" value="FSSAI" id="quality_fssai"
                                                            {{ in_array('FSSAI', $qualityStandards) ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="quality_fssai">FSSAI
                                                            Certified</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-check">
                                                        <input type="checkbox" class="form-check-input"
                                                            name="quality_standards[]" value="BIS" id="quality_bis"
                                                            {{ in_array('BIS', $qualityStandards) ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="quality_bis">BIS
                                                            Certified</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-check">
                                                        <input type="checkbox" class="form-check-input"
                                                            name="quality_standards[]" value="APMC" id="quality_apmc"
                                                            {{ in_array('APMC', $qualityStandards) ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="quality_apmc">APMC
                                                            Verified</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-check">
                                                        <input type="checkbox" class="form-check-input"
                                                            name="quality_standards[]" value="Laboratory"
                                                            id="quality_lab"
                                                            {{ in_array('Laboratory', $qualityStandards) ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="quality_lab">Lab
                                                            Tested</label>
                                                    </div>
                                                </div>
                                            </div>
                                            @error('quality_standards')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-secondary prev-step" data-prev="1">
                                        <i class="fas fa-arrow-left"></i> Previous
                                    </button>
                                    <button type="button" class="btn btn-primary next-step" data-next="3">
                                        Next: Dispatch & Supply <i class="fas fa-arrow-right"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Step 3: Dispatch & Supply Area -->
                            <div class="form-step d-none" id="step-3">
                                <h5 class="border-bottom pb-2 mb-3">Step 3: Dispatch Location & Supply Area</h5>

                                <div class="row mb-4">
                                    <div class="col-md-12">
                                        <h6 class="text-primary">Dispatch Commitment</h6>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Dispatch Schedule <span class="text-danger">*</span></label>
                                            <select name="dispatch_schedule" id="dispatch_schedule" class="form-select" required>
                                                <option value="">-- Select Dispatch Commitment --</option>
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
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <h6 class="text-primary">Dispatch Location</h6>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Country</label>
                                            <input type="text" name="dispatch_country" class="form-control"
                                                value="{{ $product->dispatch_country ?? 'India' }}" maxlength="100">
                                            @error('dispatch_country')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">State <span
                                                    class="text-danger">*</span></label>
                                            <select name="dispatch_state_id" id="dispatch_state_id" class="form-select"
                                                required>
                                                <option value="">-- Select State --</option>
                                                @foreach ($states as $state)
                                                    <option value="{{ $state->id }}"
                                                        {{ $product->dispatch_state_id == $state->id ? 'selected' : '' }}>
                                                        {{ $state->state_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('dispatch_state_id')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">City</label>
                                            <input type="text" name="dispatch_city" class="form-control"
                                                value="{{ $product->dispatch_city }}" maxlength="100">
                                            @error('dispatch_city')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Pincode</label>
                                            <input type="text" name="dispatch_pincode" class="form-control"
                                                value="{{ $product->dispatch_pincode }}" maxlength="10">
                                            @error('dispatch_pincode')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Port (if applicable)</label>
                                            <input type="text" name="dispatch_port" class="form-control"
                                                value="{{ $product->dispatch_port }}" maxlength="100">
                                            <small class="text-muted">For export/import</small>
                                            @error('dispatch_port')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Supply Area</label>
                                            <input type="text" name="supply_area" class="form-control"
                                                value="{{ $product->supply_area }}" maxlength="200">
                                            <small class="text-muted">e.g., "Pan India", "Maharashtra only", etc.</small>
                                            @error('supply_area')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row mb-4">
                                    <div class="col-md-12">
                                        <h6 class="text-primary">Transport & Insurance</h6>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Transport Charges Type</label>
                                            <select name="transport_charges_type" class="form-select">
                                                <option value="paid_by_seller"
                                                    {{ $product->transport_charges_type == 'paid_by_seller' ? 'selected' : '' }}>
                                                    Paid by Seller</option>
                                                <option value="paid_by_buyer"
                                                    {{ $product->transport_charges_type == 'paid_by_buyer' ? 'selected' : '' }}>
                                                    Paid by Buyer</option>
                                                <option value="included"
                                                    {{ $product->transport_charges_type == 'included' ? 'selected' : '' }}>
                                                    Included in Price</option>
                                            </select>
                                            @error('transport_charges_type')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Insurance Type</label>
                                            <select name="insurance_type" class="form-select">
                                                <option value="optional"
                                                    {{ $product->insurance_type == 'optional' ? 'selected' : '' }}>
                                                    Optional</option>
                                                <option value="included"
                                                    {{ $product->insurance_type == 'included' ? 'selected' : '' }}>
                                                    Included in Price</option>
                                                <option value="extra"
                                                    {{ $product->insurance_type == 'extra' ? 'selected' : '' }}>
                                                    Extra Charges</option>
                                            </select>
                                            @error('insurance_type')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Insurance Charges (₹)</label>
                                            <input type="number" step="0.01" name="insurance_charges"
                                                class="form-control" value="{{ $product->insurance_charges ?? 0 }}"
                                                min="0">
                                            @error('insurance_charges')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Return Goods Policy</label>
                                            <textarea name="return_goods_policy" class="form-control" rows="3" maxlength="500">{{ $product->return_goods_policy }}</textarea>
                                            <small class="text-muted">Describe your return/refund policy for this
                                                product</small>
                                            @error('return_goods_policy')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-secondary prev-step" data-prev="2">
                                        <i class="fas fa-arrow-left"></i> Previous
                                    </button>
                                    <button type="button" class="btn btn-primary next-step" data-next="4">
                                        Next: Pricing Format <i class="fas fa-arrow-right"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Step 4: Pricing Format -->
                            <div class="form-step d-none" id="step-4">
                                <h5 class="border-bottom pb-2 mb-3">Step 4: Pricing Format</h5>

                                <div class="row mb-4">
                                    <div class="col-md-12">
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle"></i>
                                            <strong>Note:</strong> Changing the pricing format will affect how inventory
                                            pricing is calculated.
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="card pricing-card {{ $product->format_type == 'regular' ? 'selected' : '' }}"
                                            data-format="regular">
                                            <div class="card-body text-center">
                                                <input type="radio" name="format_type" value="regular"
                                                    id="format_regular"
                                                    {{ $product->format_type == 'regular' ? 'checked' : '' }}
                                                    class="d-none">
                                                <label for="format_regular" class="w-100">
                                                    <i class="fas fa-calculator fa-3x text-primary mb-3"></i>
                                                    <h5>Regular Format</h5>
                                                    <p class="text-muted">Standard pricing with GST, freight, insurance,
                                                        and
                                                        miscellaneous charges</p>
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="card pricing-card {{ $product->format_type == 'mandi' ? 'selected' : '' }}"
                                            data-format="mandi">
                                            <div class="card-body text-center">
                                                <input type="radio" name="format_type" value="mandi"
                                                    id="format_mandi"
                                                    {{ $product->format_type == 'mandi' ? 'checked' : '' }}
                                                    class="d-none">
                                                <label for="format_mandi" class="w-100">
                                                    <i class="fas fa-warehouse fa-3x text-success mb-3"></i>
                                                    <h5>Mandi Format</h5>
                                                    <p class="text-muted">Traditional mandi pricing with sorting, packing,
                                                        handling charges and commissions</p>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @error('format_type')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror

                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-secondary prev-step" data-prev="3">
                                        <i class="fas fa-arrow-left"></i> Previous
                                    </button>
                                    <button type="button" class="btn btn-primary next-step" data-next="5">
                                        Next: Preview & Submit <i class="fas fa-arrow-right"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Step 5: Preview & Submit -->
                            <div class="form-step d-none" id="step-5">
                                <h5 class="border-bottom pb-2 mb-3">Step 5: Preview & Submit</h5>

                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    <strong>Before you submit:</strong> Please review all changes carefully.
                                    @if ($product->approval_status == 1)
                                        Approved products may require re-approval after significant changes.
                                    @else
                                        Your updated product will be sent for admin approval.
                                    @endif
                                </div>

                                <div id="preview-content" class="mb-4">
                                    <!-- Preview will be populated by JavaScript -->
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-check mb-3">
                                            <input type="checkbox" class="form-check-input" name="is_active"
                                                id="is_active" value="1" {{ $product->is_active ? 'checked' : '' }}>
                                            <label class="form-check-label" for="is_active">
                                                <strong>Set as Active</strong>
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-secondary prev-step" data-prev="4">
                                        <i class="fas fa-arrow-left"></i> Previous
                                    </button>
                                    <button type="submit" class="btn btn-success btn-lg">
                                        <i class="fas fa-save"></i> Update Product
                                    </button>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .step-progress {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2rem;
            position: relative;
        }

        .step-progress::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 0;
            right: 0;
            height: 2px;
            background-color: #e3e6f0;
            z-index: -1;
        }

        .step {
            text-align: center;
            flex: 1;
            position: relative;
        }

        .step-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #e3e6f0;
            color: #858796;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-bottom: 0.5rem;
            transition: all 0.3s;
        }

        .step.active .step-circle {
            background-color: #4e73df;
            color: white;
        }

        .step.completed .step-circle {
            background-color: #1cc88a;
            color: white;
        }

        .step-label {
            font-size: 0.85rem;
            color: #858796;
        }

        .step.active .step-label {
            color: #4e73df;
            font-weight: 600;
        }

        .pricing-card {
            cursor: pointer;
            transition: all 0.3s;
            border: 2px solid #e3e6f0;
        }

        .pricing-card:hover {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, .15);
            transform: translateY(-5px);
        }

        .pricing-card.selected {
            border-color: #4e73df;
            box-shadow: 0 0.5rem 1rem rgba(78, 115, 223, 0.3);
        }

        .pricing-card label {
            cursor: pointer;
            margin: 0;
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let currentStep = 1;
            const totalSteps = 5;

            // Handle next step
            document.querySelectorAll('.next-step').forEach(btn => {
                btn.addEventListener('click', function() {
                    const nextStep = parseInt(this.getAttribute('data-next'));
                    if (validateStep(currentStep)) {
                        showStep(nextStep);
                    }
                });
            });

            // Handle previous step
            document.querySelectorAll('.prev-step').forEach(btn => {
                btn.addEventListener('click', function() {
                    const prevStep = parseInt(this.getAttribute('data-prev'));
                    showStep(prevStep);
                });
            });

            function showStep(stepNumber) {
                document.querySelectorAll('.form-step').forEach(step => {
                    step.classList.add('d-none');
                });

                document.getElementById('step-' + stepNumber).classList.remove('d-none');

                document.querySelectorAll('.step').forEach((step, index) => {
                    step.classList.remove('active', 'completed');
                    if (index + 1 < stepNumber) {
                        step.classList.add('completed');
                    } else if (index + 1 === stepNumber) {
                        step.classList.add('active');
                    }
                });

                currentStep = stepNumber;

                if (stepNumber === 5) {
                    populatePreview();
                }

                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }

            function validateStep(step) {
                const stepElement = document.getElementById('step-' + step);
                const requiredFields = stepElement.querySelectorAll('[required]');
                let isValid = true;

                requiredFields.forEach(field => {
                    if (!field.value) {
                        isValid = false;
                        field.classList.add('is-invalid');
                    } else {
                        field.classList.remove('is-invalid');
                    }
                });

                if (!isValid) {
                    alert('Please fill in all required fields before proceeding.');
                }

                return isValid;
            }

            function populatePreview() {
                const productName = document.getElementById('product_name').value;
                const category = document.getElementById('category_id').selectedOptions[0]?.text;
                const formatType = document.querySelector('input[name="format_type"]:checked')?.value;

                const previewHTML = `
            <div class="card">
                <div class="card-body">
                    <h6 class="text-primary">Product Summary</h6>
                    <table class="table table-bordered">
                        <tr>
                            <td class="fw-bold bg-light" width="30%">Product Name</td>
                            <td>${productName || 'N/A'}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold bg-light">Category</td>
                            <td>${category || 'N/A'}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold bg-light">Pricing Format</td>
                            <td>${formatType ? formatType.charAt(0).toUpperCase() + formatType.slice(1) : 'N/A'}</td>
                        </tr>
                    </table>
                </div>
            </div>
        `;

                document.getElementById('preview-content').innerHTML = previewHTML;
            }

            // Load subcategories when category changes
            document.getElementById('category_id').addEventListener('change', function() {
                const categoryId = this.value;
                const subCategorySelect = document.getElementById('sub_category_id');

                if (!categoryId) {
                    subCategorySelect.innerHTML = '<option value="">-- Select Sub Category --</option>';
                    // Hide custom fields
                    document.getElementById('custom-fields-container').style.display = 'none';
                    return;
                }

                fetch(`/api/categories/${categoryId}/subcategories`)
                    .then(response => response.json())
                    .then(data => {
                        subCategorySelect.innerHTML =
                            '<option value="">-- Select Sub Category --</option>';
                        data.forEach(subCat => {
                            subCategorySelect.innerHTML +=
                                `<option value="${subCat.id}">${subCat.sub_category_name}</option>`;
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
                                const existingValue = existingParameters[param
                                    .parameter_slug] || '';

                                fieldsHTML += `
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">${param.parameter_name} ${requiredMark}</label>
                                        <input type="text"
                                               name="${fieldName}"
                                               class="form-control"
                                               value="${existingValue}"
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

            // Load existing parameters on page load
            const existingParameters = @json($product->parameterValues->pluck('value', 'parameter.parameter_slug')->toArray());

            // Trigger subcategory change if subcategory is already selected
            const subcategorySelect = document.getElementById('sub_category_id');
            if (subcategorySelect.value) {
                subcategorySelect.dispatchEvent(new Event('change'));
            }

            // Load states when dispatch_country changes
            document.getElementById('dispatch_country').addEventListener('input', function() {
                const countryName = this.value.trim();
                const stateSelect = document.getElementById('dispatch_state_id');

                if (!countryName) {
                    stateSelect.innerHTML = '<option value="">-- Select State --</option>';
                    return;
                }

                // Find country by name
                fetch('/api/countries')
                    .then(response => response.json())
                    .then(countries => {
                        const country = countries.find(c => c.country_name.toLowerCase() === countryName
                            .toLowerCase());
                        if (country) {
                            // Load states for this country
                            fetch(`/api/states/${country.id}`)
                                .then(response => response.json())
                                .then(states => {
                                    stateSelect.innerHTML =
                                        '<option value="">-- Select State --</option>';
                                    states.forEach(state => {
                                        stateSelect.innerHTML +=
                                            `<option value="${state.id}">${state.state_name}</option>`;
                                    });
                                })
                                .catch(error => console.error('Error loading states:', error));
                        } else {
                            stateSelect.innerHTML = '<option value="">-- Select State --</option>';
                        }
                    })
                    .catch(error => console.error('Error loading countries:', error));
            });

            // Pricing card selection
            document.querySelectorAll('.pricing-card').forEach(card => {
                card.addEventListener('click', function() {
                    document.querySelectorAll('.pricing-card').forEach(c => c.classList.remove(
                        'selected'));
                    this.classList.add('selected');
                    const format = this.getAttribute('data-format');
                    document.getElementById('format_' + format).checked = true;
                });
            });
        });
    </script>
@endpush
