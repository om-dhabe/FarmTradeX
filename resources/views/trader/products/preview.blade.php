@extends('trader.layouts.app')

@section('title', 'Preview: ' . $product->product_name)

@section('content')
    <div class="container-fluid">
        <!-- Preview Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-info border-0 shadow-sm">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="mb-1">
                                <i class="bi bi-eye"></i> Product Preview Mode
                            </h5>
                            <p class="mb-0 small">
                                This is how buyers will see your product on the marketplace. This preview shows all
                                information including images, specifications, pricing, and seller details.
                            </p>
                        </div>
                        <div>
                            <a href="{{ route('trader.products.index') }}" class="btn btn-secondary me-2">
                                <i class="bi bi-arrow-left"></i> Back to Products
                            </a>
                            <a href="{{ route('trader.products.edit', $product->id) }}" class="btn btn-primary">
                                <i class="bi bi-pencil"></i> Edit Product
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Preview Content -->
        <div class="row">
            <!-- Product Images -->
            <div class="col-lg-5 mb-4">
                <div class="card hover-shadow transition-all border-0 shadow-sm mb-3">
                    <div class="card-body p-0">
                        <!-- Main Image -->
                        <div id="mainImageContainer" class="bg-light" style="height: 400px; overflow: hidden;">
                            @if ($product->image_primary)
                                <img src="{{ asset('storage/' . $product->image_primary) }}" id="mainProductImage"
                                    class="img-fluid w-100" style="height: 400px; object-fit: contain;"
                                    alt="{{ $product->product_name }}">
                            @else
                                <div
                                    class="bg-primary bg-opacity-10 d-flex align-items-center justify-content-center h-100">
                                    <i class="bi bi-box-seam text-primary" style="font-size: 4rem;"></i>
                                </div>
                            @endif
                        </div>

                        <!-- Gallery Thumbnails -->
                        @if ($product->gallery_images && count(json_decode($product->gallery_images)) > 0)
                            <div class="p-3 border-top">
                                <div class="row g-2">
                                    <!-- Primary Image Thumbnail -->
                                    @if ($product->image_primary)
                                        <div class="col-3">
                                            <img src="{{ asset('storage/' . $product->image_primary) }}"
                                                class="img-thumbnail gallery-thumb active"
                                                style="height: 80px; width: 100%; object-fit: cover; cursor: pointer;"
                                                onclick="changeMainImage('{{ asset('storage/' . $product->image_primary) }}', this)">
                                        </div>
                                    @endif

                                    <!-- Gallery Thumbnails -->
                                    @foreach (json_decode($product->gallery_images) as $image)
                                        <div class="col-3">
                                            <img src="{{ asset('storage/' . $image) }}" class="img-thumbnail gallery-thumb"
                                                style="height: 80px; width: 100%; object-fit: cover; cursor: pointer;"
                                                onclick="changeMainImage('{{ asset('storage/' . $image) }}', this)">
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Product Video -->
                        @if ($product->product_video)
                            <div class="p-3 border-top">
                                <h6 class="mb-2">Product Video</h6>
                                <video controls class="w-100" style="max-height: 300px;">
                                    <source src="{{ asset('storage/' . $product->product_video) }}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Seller Information Card -->
                @if ($product->trader)
                    <div class="card hover-shadow transition-all border-0 shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h6 class="mb-0"><i class="bi bi-shop"></i> Seller Information</h6>
                        </div>
                        <div class="card-body">
                            <h5 class="mb-3 text-primary">
                                {{ $product->trader->company_name ?? $product->trader->trader_name }}</h5>

                            @if ($product->trader->gst_number)
                                <p class="mb-2 small">
                                    <strong>GST:</strong> <span
                                        class="text-muted">{{ $product->trader->gst_number }}</span>
                                </p>
                            @endif

                            @if ($product->trader->address)
                                <p class="mb-3 small">
                                    <i class="bi bi-geo-alt text-primary"></i>
                                    <span class="text-muted">
                                        {{ $product->trader->address }}
                                        @if ($product->trader->city)
                                            , {{ $product->trader->city->name ?? '' }}
                                        @endif
                                        @if ($product->trader->state)
                                            , {{ $product->trader->state->state_name ?? '' }}
                                        @endif
                                    </span>
                                </p>
                            @endif

                            <div class="d-grid gap-2">
                                <button type="button" class="btn btn-outline-primary btn-sm" disabled>
                                    <i class="bi bi-telephone"></i> Contact Seller
                                </button>
                                <small class="text-muted text-center">
                                    <i class="bi bi-info-circle"></i> Preview mode - Contact button disabled
                                </small>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Product Details -->
            <div class="col-lg-7">
                <!-- Product Info Card -->
                <div class="card hover-shadow transition-all border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <!-- Product Name & Status -->
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="flex-grow-1">
                                <h2 class="h3 mb-2 text-dark">{{ $product->product_name }}</h2>

                                <!-- Category & HSN -->
                                <div class="mb-3">
                                    @if ($product->category)
                                        <span class="badge bg-primary me-2">
                                            <i class="bi bi-tag"></i> {{ $product->category->category_name }}
                                        </span>
                                    @endif
                                    @if ($product->subCategory)
                                        <span class="badge bg-info text-dark me-2">
                                            {{ $product->subCategory->sub_category_name }}
                                        </span>
                                    @endif
                                    @if ($product->hsn_code)
                                        <span class="badge bg-secondary">
                                            HSN: {{ $product->hsn_code }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Approval Status Badge -->
                            <div>
                                @if ($product->approval_status == 1)
                                    <span class="badge bg-success fs-6">
                                        <i class="bi bi-check-circle"></i> Approved
                                    </span>
                                @elseif($product->approval_status == 0)
                                    <span class="badge bg-warning fs-6">
                                        <i class="bi bi-clock"></i> Pending Approval
                                    </span>
                                @else
                                    <span class="badge bg-danger fs-6">
                                        <i class="bi bi-x-circle"></i> Rejected
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Price Display -->
                        <div class="border-top border-bottom py-3 mb-3">
                            @if ($pricingSummary && $pricingSummary->inventory_count > 0)
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <h4 class="mb-0 text-success fw-bold">
                                            ₹{{ number_format($pricingSummary->min_price, 2) }}
                                            @if ($pricingSummary->min_price != $pricingSummary->max_price)
                                                - ₹{{ number_format($pricingSummary->max_price, 2) }}
                                            @endif
                                        </h4>
                                        <small class="text-muted">Price varies by consignment type & quantity</small>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-info text-dark">
                                            {{ $pricingSummary->inventory_count }} Options Available
                                        </span>
                                    </div>
                                </div>
                            @else
                                <div class="alert alert-warning mb-0">
                                    <i class="bi bi-exclamation-triangle"></i> No pricing configured yet
                                </div>
                            @endif
                        </div>

                        <!-- Short Description -->
                        @if ($product->short_description)
                            <div class="mb-3">
                                <p class="text-muted mb-0">{{ $product->short_description }}</p>
                            </div>
                        @endif

                        <!-- Key Features/Specifications Preview -->
                        @if ($product->parameterValues && $product->parameterValues->count() > 0)
                            <div class="row g-2 mb-3">
                                @foreach ($product->parameterValues->take(4) as $paramValue)
                                    <div class="col-6">
                                        <div class="bg-light p-2 rounded">
                                            <small
                                                class="text-muted d-block">{{ $paramValue->parameter->parameter_name }}</small>
                                            <strong>{{ $paramValue->value }}</strong>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <!-- Action Buttons (Disabled in Preview) -->
                        <div class="d-grid gap-2 d-md-flex">
                            <button type="button" class="btn btn-primary btn-lg flex-fill" disabled>
                                <i class="bi bi-list-check"></i> Add to Preference List
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-lg" disabled>
                                <i class="bi bi-heart"></i>
                            </button>
                        </div>
                        <small class="text-muted d-block mt-2 text-center">
                            <i class="bi bi-info-circle"></i> Preview mode - Buttons disabled
                        </small>
                    </div>
                </div>

                <!-- Tabs -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <ul class="nav nav-tabs" id="productTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="description-tab" data-bs-toggle="tab"
                                    data-bs-target="#description" type="button" role="tab">
                                    Description
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="specifications-tab" data-bs-toggle="tab"
                                    data-bs-target="#specifications" type="button" role="tab">
                                    Specifications
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="inventory-tab" data-bs-toggle="tab"
                                    data-bs-target="#inventory" type="button" role="tab">
                                    Available Inventory
                                </button>
                            </li>
                            @if ($product->certifications && is_array($product->certifications) && count($product->certifications) > 0)
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="certifications-tab" data-bs-toggle="tab"
                                        data-bs-target="#certifications" type="button" role="tab">
                                        Certifications
                                    </button>
                                </li>
                            @endif
                        </ul>

                        <div class="tab-content pt-3" id="productTabsContent">
                            <!-- Description Tab -->
                            <div class="tab-pane fade show active" id="description" role="tabpanel">
                                <h5 class="mb-3">Product Description</h5>
                                <div class="product-description">
                                    {!! nl2br(e($product->description)) !!}
                                </div>

                                @if ($product->return_policy)
                                    <hr class="my-4">
                                    <h6 class="mb-2">Return Policy</h6>
                                    <p class="text-muted">{{ $product->return_policy }}</p>
                                @endif
                            </div>

                            <!-- Specifications Tab -->
                            <div class="tab-pane fade" id="specifications" role="tabpanel">
                                <h5 class="mb-3">Product Specifications</h5>
                                @if ($product->parameterValues && $product->parameterValues->count() > 0)
                                    <table class="table table-bordered">
                                        <tbody>
                                            @foreach ($product->parameterValues as $paramValue)
                                                <tr>
                                                    <td class="bg-light" style="width: 40%;">
                                                        <strong>{{ $paramValue->parameter->parameter_name }}</strong>
                                                    </td>
                                                    <td>{{ $paramValue->value }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                @else
                                    <p class="text-muted">No specifications available.</p>
                                @endif
                            </div>

                            <!-- Inventory Tab -->
                            <div class="tab-pane fade" id="inventory" role="tabpanel">
                                <h5 class="mb-3">Available Inventory Options</h5>
                                @if ($product->inventory && $product->inventory->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Vehicle Type</th>
                                                    <th>UOM</th>
                                                    <th>Available Qty</th>
                                                    <th>Price per UOM</th>
                                                    <th>GST</th>
                                                    <th>Final Price</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($product->inventory as $inv)
                                                    <tr>
                                                        <td>
                                                            <span class="badge bg-secondary">
                                                                {{ $inv->consignment->consignment_type ?? 'N/A' }}
                                                            </span>
                                                        </td>
                                                        <td>{{ $inv->uom ?? 'N/A' }}</td>
                                                        <td>{{ number_format($inv->available_quantity, 2) }}</td>
                                                        <td>₹{{ number_format($inv->price_per_uom, 2) }}</td>
                                                        <td>{{ $inv->gst_percentage }}%</td>
                                                        <td class="fw-bold text-success">
                                                            ₹{{ number_format($inv->final_price, 2) }}
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="alert alert-warning">
                                        <i class="bi bi-exclamation-triangle"></i> No inventory configured yet. Please add
                                        inventory to make this product available for purchase.
                                    </div>
                                @endif
                            </div>

                            <!-- Certifications Tab -->
                            @if ($product->certifications && is_array($product->certifications) && count($product->certifications) > 0)
                                <div class="tab-pane fade" id="certifications" role="tabpanel">
                                    <h5 class="mb-3">Quality Certifications</h5>
                                    <div class="row g-3">
                                        @foreach ($product->certifications as $cert)
                                            <div class="col-md-6">
                                                <div class="card h-100">
                                                    <div class="card-body">
                                                        <h6 class="card-title">
                                                            {{ $cert['certification_name'] ?? ($cert['name'] ?? 'Certification') }}
                                                        </h6>
                                                        <p class="card-text small text-muted">
                                                            @if (isset($cert['issuing_authority']))
                                                                <strong>Issued by:</strong>
                                                                {{ $cert['issuing_authority'] }}<br>
                                                            @endif
                                                            @if (isset($cert['certificate_number']))
                                                                <strong>Certificate #:</strong>
                                                                {{ $cert['certificate_number'] }}<br>
                                                            @endif
                                                            @if (isset($cert['issue_date']))
                                                                <strong>Issued:</strong>
                                                                {{ \Carbon\Carbon::parse($cert['issue_date'])->format('d M Y') }}<br>
                                                            @endif
                                                            @if (isset($cert['expiry_date']))
                                                                <strong>Expires:</strong>
                                                                {{ \Carbon\Carbon::parse($cert['expiry_date'])->format('d M Y') }}
                                                            @endif
                                                        </p>
                                                        @if (isset($cert['document_path']))
                                                            <a href="{{ asset('storage/' . $cert['document_path']) }}"
                                                                class="btn btn-sm btn-outline-primary" target="_blank">
                                                                <i class="bi bi-file-pdf"></i> View Certificate
                                                            </a>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Gallery image change function
            function changeMainImage(imageSrc, thumbnail) {
                document.getElementById('mainProductImage').src = imageSrc;

                // Update active thumbnail
                document.querySelectorAll('.gallery-thumb').forEach(thumb => {
                    thumb.classList.remove('active');
                });
                thumbnail.classList.add('active');
            }
        </script>
    @endpush

    @push('styles')
        <style>
            .gallery-thumb {
                border: 2px solid transparent;
                transition: all 0.3s ease;
            }

            .gallery-thumb:hover {
                border-color: #007bff;
                transform: scale(1.05);
            }

            .gallery-thumb.active {
                border-color: #007bff;
            }

            .product-description {
                line-height: 1.8;
                color: #666;
            }

            .hover-shadow {
                transition: box-shadow 0.3s ease;
            }

            .hover-shadow:hover {
                box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
            }

            .transition-all {
                transition: all 0.3s ease;
            }
        </style>
    @endpush
@endsection
