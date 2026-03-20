@extends('layouts.app')

@section('title', $product->product_name . ' - FarmTradeX Agricultural Trading Platform')
@section('description', Str::limit($product->description ?? $product->product_name, 160))

@section('content')
    <div class="container py-4">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-primary-custom">
                        <i class="bi bi-house-door"></i> Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('products.index') }}"
                        class="text-decoration-none text-primary-custom">Products</a></li>
                @if ($product->category)
                    <li class="breadcrumb-item"><a
                            href="{{ route('products.index', ['category_id' => $product->category_id]) }}"
                            class="text-decoration-none text-primary-custom">{{ $product->category->category_name }}</a>
                    </li>
                @endif
                <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($product->product_name, 50) }}</li>
            </ol>
        </nav>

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
                                    class="bg-primary-custom bg-opacity-10 d-flex align-items-center justify-content-center h-100">
                                    <i class="bi bi-box-seam text-primary-custom" style="font-size: 4rem;"></i>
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

                <!-- Seller Information -->
                @if ($product->trader)
                    <div class="card hover-shadow transition-all border-0 shadow-sm">
                        <div class="card-header bg-primary-custom text-white">
                            <h6 class="mb-0"><i class="bi bi-shop"></i> Seller Information</h6>
                        </div>
                        <div class="card-body">
                            <h5 class="mb-3 text-primary-custom">Verified Seller</h5>

                            <p class="mb-2 small">
                                <strong>GST:</strong> <span class="text-muted">Available upon order confirmation</span>
                            </p>

                            <p class="mb-3 small">
                                <i class="bi bi-geo-alt text-primary-custom"></i>
                                <span class="text-muted">Details available upon order confirmation</span>
                            </p>

                            <div class="d-grid gap-2 mt-3">
                                <button class="btn btn-primary-custom" data-bs-toggle="modal"
                                    data-bs-target="#contactSellerModal">
                                    <i class="bi bi-envelope"></i> Contact Verified Seller
                                </button>
                                {{-- Trader profile page coming soon --}}
                                {{-- <a href="#" class="btn btn-outline-primary-custom">
                            <i class="bi bi-person"></i> View Seller Profile
                        </a> --}}
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Product Details -->
            <div class="col-lg-7">
                <!-- Product Title & Basic Info -->
                <div class="card hover-shadow transition-all border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <h1 class="h2 mb-3 fw-bold">{{ $product->product_name }}</h1>

                        <!-- Badges -->
                        <div class="d-flex flex-wrap gap-2 mb-4">
                            <span class="badge bg-light text-dark border">
                                <i class="bi bi-tag me-1"></i>{{ ucfirst($product->format_type) }} Format
                            </span>
                            @if ($product->category)
                                <span class="badge bg-light text-dark border hover-badge">
                                    <i class="bi bi-grid me-1"></i>{{ $product->category->category_name }}
                                </span>
                            @endif
                            @if ($product->subCategory)
                                <span
                                    class="badge bg-light text-dark border">{{ $product->subCategory->sub_category_name }}</span>
                            @endif
                            @if ($product->track_inventory)
                                @if ($product->total_stock > 0)
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle me-1"></i>In Stock
                                        ({{ number_format($product->total_stock) }} units)
                                    </span>
                                @else
                                    <span class="badge bg-danger">Out of Stock</span>
                                @endif
                            @else
                                <span class="badge bg-primary-custom">Available</span>
                            @endif
                        </div>

                        <!-- Price -->
                        <div class="mb-4 p-4 bg-light rounded-3">
                            <h3 class="text-primary-custom mb-1 fw-bold">₹{{ number_format($product->base_price, 2) }}</h3>
                            <h5 class="fw-bold text-dark mb-0">B2B consignment base price</h5>
                            <small class="text-muted">(exclusive of taxes)</small>
                        </div>
                    </div>
                </div>

                <!-- Commodity Specifications -->
                <div class="card hover-shadow transition-all border-0 shadow-sm mb-3">
                    <div class="card-header bg-light border-bottom">
                        <h6 class="mb-0 fw-semibold"><i class="bi bi-clipboard-list text-primary-custom me-2"></i> Commodity
                            Specifications</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0">
                                @if ($product->hsn_code)
                                    <tr>
                                        <td class="fw-semibold bg-light" width="40%">HSN Code</td>
                                        <td width="60%">{{ $product->hsn_code }}</td>
                                    </tr>
                                @endif
                                @if ($product->grade)
                                    <tr>
                                        <td class="fw-semibold bg-light">Grade</td>
                                        <td>{{ $product->grade }}</td>
                                    </tr>
                                @endif
                                @if ($product->variety)
                                    <tr>
                                        <td class="fw-semibold bg-light">Variety</td>
                                        <td>{{ $product->variety }}</td>
                                    </tr>
                                @endif
                                @if ($product->country_of_origin)
                                    <tr>
                                        <td class="fw-semibold bg-light">Country of Origin</td>
                                        <td>{{ $product->country_of_origin }}</td>
                                    </tr>
                                @endif
                                @php
                                    $qualityStandards = $product->quality_standards ?? [];
                                    if (!is_array($qualityStandards)) {
                                        $qualityStandards = [];
                                    }
                                @endphp
                                @if ($qualityStandards)
                                    <tr>
                                        <td class="fw-semibold bg-light">Quality Standards</td>
                                        <td>
                                            @foreach ($qualityStandards as $standard)
                                                <span class="badge bg-success me-1">
                                                    <i class="bi bi-award"></i> {{ $standard }}
                                                </span>
                                            @endforeach
                                        </td>
                                    </tr>
                                @endif
                                @if ($product->certifications)
                                    <tr>
                                        <td class="fw-semibold bg-light">Certifications</td>
                                        <td>{{ $product->certifications }}</td>
                                    </tr>
                                @endif
                                @if ($product->packaging_type)
                                    <tr>
                                        <td class="fw-semibold bg-light">Packaging Type</td>
                                        <td>{{ $product->packaging_type }}</td>
                                    </tr>
                                @endif
                                @if ($product->shelf_life)
                                    <tr>
                                        <td class="fw-semibold bg-light">Shelf Life</td>
                                        <td>{{ $product->shelf_life }}</td>
                                    </tr>
                                @endif
                                @if ($product->moisture_content)
                                    <tr>
                                        <td class="fw-semibold bg-light">Moisture Content</td>
                                        <td>{{ $product->moisture_content }}%</td>
                                    </tr>
                                @endif
                                @if ($product->color)
                                    <tr>
                                        <td class="fw-semibold bg-light">Color</td>
                                        <td>{{ $product->color }}</td>
                                    </tr>
                                @endif
                                @if ($product->purity)
                                    <tr>
                                        <td class="fw-semibold bg-light">Purity</td>
                                        <td>{{ $product->purity }}%</td>
                                    </tr>
                                @endif
                                @if ($product->admixture)
                                    <tr>
                                        <td class="fw-semibold bg-light">Admixture</td>
                                        <td>{{ $product->admixture }}%</td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Dispatch & Supply Information -->
                <div class="card hover-shadow transition-all border-0 shadow-sm mb-3">
                    <div class="card-header bg-light border-bottom">
                        <h6 class="mb-0 fw-semibold"><i class="bi bi-truck text-primary-custom me-2"></i> Dispatch &
                            Supply Information
                        </h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0">
                                <!-- Dispatch From - Split into individual fields -->
                                <tr>
                                    <td class="fw-semibold bg-light" width="40%">Dispatch From</td>
                                    <td width="60%">
                                        <div class="row g-2">
                                            <div class="col-6 col-md-4 mb-2">
                                                <small class="text-muted d-block">Country</small>
                                                <span class="fw-medium">{{ $product->dispatch_country ?? 'India' }}</span>
                                            </div>
                                            @if ($product->dispatchState)
                                            <div class="col-6 col-md-4 mb-2">
                                                <small class="text-muted d-block">State</small>
                                                <span class="fw-medium">{{ $product->dispatchState->state_name }}</span>
                                            </div>
                                            @endif
                                            @if ($product->dispatch_city)
                                            <div class="col-6 col-md-4 mb-2">
                                                <small class="text-muted d-block">Town/City</small>
                                                <span class="fw-medium">{{ $product->dispatch_city }}</span>
                                            </div>
                                            @endif
                                            @if ($product->dispatch_pincode)
                                            <div class="col-6 col-md-4 mb-2">
                                                <small class="text-muted d-block">Pin Code</small>
                                                <span class="fw-medium">{{ $product->dispatch_pincode }}</span>
                                            </div>
                                            @endif
                                            @if ($product->dispatch_port)
                                            <div class="col-6 col-md-4 mb-2">
                                                <small class="text-muted d-block">Port</small>
                                                <span class="fw-medium">{{ $product->dispatch_port }}</span>
                                            </div>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                <!-- Dispatch Schedule - 7 Day Window -->
                                <tr>
                                    <td class="fw-semibold bg-light">Dispatch Schedule</td>
                                    <td>
                                        @if($product->dispatch_schedule)
                                            <div class="d-flex align-items-center flex-wrap">
                                                <span class="badge bg-success me-2 mb-1">
                                                    <i class="bi bi-calendar-check me-1"></i>
                                                    @php
                                                        $scheduleLabels = [
                                                            'same_day' => 'Same day (Order received today → Dispatch today)',
                                                            'day_2' => 'Next day (Order received today → Dispatch tomorrow)',
                                                            'day_3' => 'Day 3 (Order received today → Dispatch after 2 days)',
                                                            'day_4' => 'Day 4 (Order received today → Dispatch after 3 days)',
                                                            'day_5' => 'Day 5 (Order received today → Dispatch after 4 days)',
                                                            'day_6' => 'Day 6 (Order received today → Dispatch after 5 days)',
                                                            'to_be_confirmed' => 'To be confirmed upon order',
                                                        ];
                                                        
                                                        $daysToAdd = 0;
                                                        if ($product->dispatch_schedule == 'day_2') $daysToAdd = 1;
                                                        elseif ($product->dispatch_schedule == 'day_3') $daysToAdd = 2;
                                                        elseif ($product->dispatch_schedule == 'day_4') $daysToAdd = 3;
                                                        elseif ($product->dispatch_schedule == 'day_5') $daysToAdd = 4;
                                                        elseif ($product->dispatch_schedule == 'day_6') $daysToAdd = 5;
                                                        
                                                        $estimatedDate = now()->addDays($daysToAdd);
                                                    @endphp
                                                    {{ $scheduleLabels[$product->dispatch_schedule] ?? $product->dispatch_schedule }}
                                                </span>
                                                @if($product->dispatch_schedule !== 'to_be_confirmed')
                                                    <span class="badge bg-info mb-1">
                                                        <i class="bi bi-clock-history me-1"></i>
                                                        Est. Dispatch: {{ $estimatedDate->format('M d, Y') }}
                                                    </span>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-muted">To be confirmed upon order</span>
                                        @endif
                                    </td>
                                </tr>
                                <!-- Serviceable Area - Default to Pan India -->
                                <tr>
                                    <td class="fw-semibold bg-light">Serviceable Area</td>
                                    <td>
                                        @if ($product->supply_area)
                                            <span class="badge bg-primary-custom">
                                                <i class="bi bi-geo-alt me-1"></i>{{ $product->supply_area }}
                                            </span>
                                        @else
                                            <span class="badge bg-info">
                                                <i class="bi bi-globe me-1"></i>Pan India
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                @if ($product->min_order_quantity)
                                    <tr>
                                        <td class="fw-semibold bg-light">Minimum Order</td>
                                        <td>{{ number_format($product->min_order_quantity) }} units</td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Available Inventory/Options -->
                @if ($product->inventory->count() > 0)
                    <div class="card hover-shadow transition-all border-0 shadow-sm mb-3">
                        <div class="card-header bg-light border-bottom">
                            <h6 class="mb-0 fw-semibold">
                                <i class="bi bi-box-seam text-primary-custom me-2"></i>
                                Available Options <span
                                    class="badge bg-primary-custom">{{ $product->inventory->count() }}</span>
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="list-group">
                                @foreach ($product->inventory as $index => $inventory)
                                    <div class="list-group-item">
                                        <div class="row align-items-center">
                                            <!-- Sr. No. Column -->
                                            <div class="col-auto">
                                                <span class="badge bg-secondary rounded-pill fw-bold" style="min-width: 35px;">
                                                    {{ $index + 1 }}
                                                </span>
                                            </div>
                                            <div class="col-md-2 col-sm-3">
                                                <h6 class="mb-1 fw-semibold">
                                                    {{ $inventory->consignment->consignment_name ?? 'N/A' }}
                                                </h6>
                                                <small class="text-muted">
                                                    <i class="bi bi-tag"></i> {{ $inventory->uom ?? 'Unit' }}
                                                    @if ($inventory->net_weight)
                                                        ({{ $inventory->net_weight }} kg)
                                                    @endif
                                                </small>
                                                @if ($inventory->packageType)
                                                    <br><small class="text-muted">
                                                        <i class="bi bi-box-seam"></i> {{ $inventory->packageType->package_type_name }}
                                                    </small>
                                                @endif
                                            </div>
                                            <div class="col-md-2 col-sm-3 text-center">
                                                @if ($product->track_inventory)
                                                    <div>
                                                        @if ($inventory->available_quantity > 0)
                                                            <span class="badge bg-success">
                                                                <i class="bi bi-check-circle"></i>
                                                                {{ number_format($inventory->available_quantity) }}
                                                                Available
                                                            </span>
                                                        @else
                                                            <span class="badge bg-danger">
                                                                <i class="bi bi-x-circle"></i> Out of Stock
                                                            </span>
                                                        @endif
                                                    </div>
                                                @else
                                                    <span class="badge bg-primary-custom">Available</span>
                                                @endif
                                            </div>
                                            <div class="col-md-3 col-sm-4 text-center">
                                                <h5 class="text-primary-custom mb-0 fw-bold">
                                                    ₹{{ number_format($inventory->final_price, 2) }}</h5>
                                                <small class="text-muted">Final consignment value</small>
                                            </div>
                                            <div class="col-md-3 col-sm-2 text-end">
                                                @if (!$product->track_inventory || $inventory->available_quantity > 0)
                                                    <button class="btn btn-sm btn-primary-custom add-to-cart-btn text-nowrap"
                                                        data-inventory-id="{{ $inventory->id }}"
                                                        data-product-id="{{ $product->id }}">
                                                        <i class="bi bi-cart-plus"></i> Add to Cart
                                                    </button>
                                                @else
                                                    <button class="btn btn-sm btn-secondary text-nowrap" disabled>
                                                        <i class="bi bi-x-circle"></i> Unavailable
                                                    </button>
                                                @endif
                                            </div>
                                        </div>

                                        <!-- Pricing Breakdown (Expandable) for Both Formats -->
                                        <div class="mt-3">
                                            <button
                                                class="btn btn-link text-primary-custom text-decoration-none small p-0 price-breakdown-toggle"
                                                data-target="priceBreakdown{{ $inventory->id }}" type="button">
                                                <i class="bi bi-chevron-down"></i> View complete price breakdown
                                            </button>
                                        </div>
                                        <div class="price-breakdown-content mt-2" id="priceBreakdown{{ $inventory->id }}"
                                            style="display: none;">
                                            <div class="table-responsive">
                                                <table class="table table-sm table-bordered mb-0">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th colspan="2" class="text-primary-custom">
                                                                <i class="bi bi-receipt"></i> Complete Price Breakdown
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td class="fw-semibold bg-light" width="60%">Base Price
                                                                (Cost per UOM)</td>
                                                            <td width="40%">
                                                                ₹{{ number_format($inventory->cost_per_uom, 2) }}</td>
                                                        </tr>

                                                        @if ($product->format_type === 'mandi')
                                                            <!-- Mandi Format Specific Charges -->
                                                            @if ($inventory->sorting_charges)
                                                                <tr>
                                                                    <td class="fw-semibold bg-light">Sorting Charges</td>
                                                                    <td>₹{{ number_format($inventory->sorting_charges, 2) }}
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                            @if ($inventory->packing_charges)
                                                                <tr>
                                                                    <td class="fw-semibold bg-light">Packing Charges</td>
                                                                    <td>₹{{ number_format($inventory->packing_charges, 2) }}
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                            @if ($inventory->handling_charges)
                                                                <tr>
                                                                    <td class="fw-semibold bg-light">Handling Charges</td>
                                                                    <td>₹{{ number_format($inventory->handling_charges, 2) }}
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                            @if ($inventory->loading_charges)
                                                                <tr>
                                                                    <td class="fw-semibold bg-light">Loading Charges</td>
                                                                    <td>₹{{ number_format($inventory->loading_charges, 2) }}
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                            @if ($inventory->mandi_tax)
                                                                <tr>
                                                                    <td class="fw-semibold bg-light">Mandi Tax</td>
                                                                    <td>₹{{ number_format($inventory->mandi_tax, 2) }}</td>
                                                                </tr>
                                                            @endif

                                                        @else
                                                            <!-- Regular Format Specific Charges -->
                                                            @if ($inventory->sub_total)
                                                                <tr>
                                                                    <td class="fw-semibold bg-light">Sub Total</td>
                                                                    <td>₹{{ number_format($inventory->sub_total, 2) }}</td>
                                                                </tr>
                                                            @endif
                                                            @if ($inventory->gst_amount)
                                                                <tr>
                                                                    <td class="fw-semibold bg-light">GST Amount</td>
                                                                    <td>₹{{ number_format($inventory->gst_amount, 2) }}
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                            @if ($inventory->gross_value)
                                                                <tr>
                                                                    <td class="fw-semibold bg-light">Gross Value</td>
                                                                    <td>₹{{ number_format($inventory->gross_value, 2) }}
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                            @if ($inventory->freight)
                                                                <tr>
                                                                    <td class="fw-semibold bg-light">Freight Charges</td>
                                                                    <td>₹{{ number_format($inventory->freight, 2) }}</td>
                                                                </tr>
                                                            @endif
                                                            @if ($inventory->insurance)
                                                                <tr>
                                                                    <td class="fw-semibold bg-light">Insurance Charges</td>
                                                                    <td>₹{{ number_format($inventory->insurance, 2) }}</td>
                                                                </tr>
                                                            @endif
                                                            @if ($inventory->misc_charges)
                                                                <tr>
                                                                    <td class="fw-semibold bg-light">Miscellaneous Charges
                                                                    </td>
                                                                    <td>₹{{ number_format($inventory->misc_charges, 2) }}
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                            @if ($inventory->total)
                                                                <tr>
                                                                    <td class="fw-semibold bg-light">Total</td>
                                                                    <td>₹{{ number_format($inventory->total, 2) }}</td>
                                                                </tr>
                                                            @endif
                                                            @if ($inventory->discount)
                                                                <tr class="text-success">
                                                                    <td class="fw-semibold bg-light">Discount</td>
                                                                    <td>- ₹{{ number_format($inventory->discount, 2) }}
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                            @if ($inventory->net_amount)
                                                                <tr>
                                                                    <td class="fw-semibold bg-light">Net Amount</td>
                                                                    <td>₹{{ number_format($inventory->net_amount, 2) }}
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                        @endif

                                                        <!-- Final Price (Common for Both) -->
                                                        <tr class="table-light">
                                                            <td class="fw-bold text-primary-custom">Final consignment value</td>
                                                            <td class="fw-bold text-primary-custom">
                                                                ₹{{ number_format($inventory->final_price, 2) }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Transport & Charges Information -->
                @if (
                    $product->transport_charges_type ||
                        $product->insurance_type ||
                        $product->packaging_charges ||
                        $product->loading_charges ||
                        $product->delivery_terms)
                    <div class="card hover-shadow transition-all border-0 shadow-sm mb-3">
                        <div class="card-header bg-light border-bottom">
                            <h6 class="mb-0 fw-semibold"><i class="bi bi-truck text-primary-custom me-2"></i> Transport &
                                Charges</h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-bordered mb-0">
                                    @if ($product->transport_charges_type)
                                        <tr>
                                            <td class="fw-semibold bg-light" width="40%">Transport Charges</td>
                                            <td width="60%">
                                                {{ ucfirst($product->transport_charges_type) }}
                                                @if ($product->transport_charges_amount)
                                                    - ₹{{ number_format($product->transport_charges_amount, 2) }}
                                                @endif
                                                @if ($product->transport_charges_notes)
                                                    <br><small
                                                        class="text-muted">{{ $product->transport_charges_notes }}</small>
                                                @endif
                                            </td>
                                        </tr>
                                    @endif
                                    @if ($product->insurance_type)
                                        <tr>
                                            <td class="fw-semibold bg-light">Insurance</td>
                                            <td>
                                                {{ ucfirst($product->insurance_type) }}
                                                @if ($product->insurance_charges)
                                                    - ₹{{ number_format($product->insurance_charges, 2) }}
                                                @endif
                                                @if ($product->insurance_details)
                                                    <br><small
                                                        class="text-muted">{{ $product->insurance_details }}</small>
                                                @endif
                                            </td>
                                        </tr>
                                    @endif
                                    @if ($product->packaging_charges)
                                        <tr>
                                            <td class="fw-semibold bg-light">Packaging Charges</td>
                                            <td>
                                                ₹{{ number_format($product->packaging_charges, 2) }}
                                                @if ($product->packaging_charges_included)
                                                    <span class="badge bg-success ms-2">Included</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endif
                                    @if ($product->loading_charges)
                                        <tr>
                                            <td class="fw-semibold bg-light">Loading Charges</td>
                                            <td>
                                                ₹{{ number_format($product->loading_charges, 2) }}
                                                @if ($product->loading_unloading_included)
                                                    <span class="badge bg-success ms-2">Included</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endif
                                    @if ($product->unloading_charges)
                                        <tr>
                                            <td class="fw-semibold bg-light">Unloading Charges</td>
                                            <td>₹{{ number_format($product->unloading_charges, 2) }}</td>
                                        </tr>
                                    @endif
                                    @if ($product->delivery_terms)
                                        <tr>
                                            <td class="fw-semibold bg-light">Delivery Terms</td>
                                            <td>
                                                {{ $product->delivery_terms }}
                                                @if ($product->delivery_terms_notes)
                                                    <br><small
                                                        class="text-muted">{{ $product->delivery_terms_notes }}</small>
                                                @endif
                                            </td>
                                        </tr>
                                    @endif
                                </table>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Additional Information -->
                <div class="card hover-shadow transition-all border-0 shadow-sm">
                    <div class="card-header bg-light border-bottom">
                        <h6 class="mb-0 fw-semibold"><i class="bi bi-info-circle text-primary-custom me-2"></i> Additional
                            Information</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0">
                                @if ($product->brand_trademark)
                                    <tr>
                                        <td class="fw-semibold bg-light" width="40%">Brand/Trademark</td>
                                        <td width="60%">{{ $product->brand_trademark }}</td>
                                    </tr>
                                @endif
                                @if ($product->local_name)
                                    <tr>
                                        <td class="fw-semibold bg-light">Local Name</td>
                                        <td>{{ $product->local_name }}</td>
                                    </tr>
                                @endif
                                @if ($product->count)
                                    <tr>
                                        <td class="fw-semibold bg-light">Count</td>
                                        <td>{{ $product->count }}</td>
                                    </tr>
                                @endif
                                @if ($product->sizes)
                                    <tr>
                                        <td class="fw-semibold bg-light">Sizes</td>
                                        <td>{{ $product->sizes }}</td>
                                    </tr>
                                @endif
                                @if ($product->video_url)
                                    <tr>
                                        <td class="fw-semibold bg-light">Product Video</td>
                                        <td>
                                            <a href="{{ $product->video_url }}" target="_blank"
                                                class="text-primary-custom">
                                                <i class="bi bi-play-circle me-1"></i> Watch Video
                                            </a>
                                        </td>
                                    </tr>
                                @endif
                                @if ($product->return_goods_policy)
                                    <tr>
                                        <td class="fw-semibold bg-light">Return Policy</td>
                                        <td>{{ $product->return_goods_policy }}</td>
                                    </tr>
                                @endif
                                @if ($product->payment_terms)
                                    <tr>
                                        <td class="fw-semibold bg-light">Payment Terms</td>
                                        <td>{{ $product->payment_terms }}</td>
                                    </tr>
                                @endif
                                @if ($product->sample_availability)
                                    <tr>
                                        <td class="fw-semibold bg-light">Sample Availability</td>
                                        <td>
                                            <span class="badge bg-success">
                                                <i class="bi bi-check-circle"></i> Samples Available
                                            </span>
                                        </td>
                                    </tr>
                                @endif
                                    <tr>
                                        <td class="fw-semibold bg-light">Quotation Validity</td>
                                        <td>Today Mid Night 12: P.M.</td>
                                    </tr>
                                @if ($product->spot_price_subject_to_market)
                                    <tr>
                                        <td class="fw-semibold bg-light">Pricing Note</td>
                                        <td>
                                            <span class="badge bg-warning text-dark">
                                                <i class="bi bi-exclamation-triangle me-1"></i> Spot price subject to
                                                market conditions
                                            </span>
                                        </td>
                                    </tr>
                                @endif
                                @if ($product->custom_notes)
                                    <tr>
                                        <td class="fw-semibold bg-light">Additional Notes</td>
                                        <td>{{ $product->custom_notes }}</td>
                                    </tr>
                                @endif
                                <tr>
                                    <td class="fw-semibold bg-light">Listed On</td>
                                    <td>{{ $product->created_at->format('d M, Y') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Similar Products -->
        @if ($similarProducts && $similarProducts->count() > 0)
            <div class="card shadow-sm mt-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-boxes"></i> Similar Products</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach ($similarProducts as $similar)
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <div class="card h-100">
                                    @if ($similar->image_primary)
                                        <img src="{{ asset('storage/' . $similar->image_primary) }}" class="card-img-top"
                                            style="height: 150px; object-fit: cover;" alt="{{ $similar->product_name }}">
                                    @else
                                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center"
                                            style="height: 150px;">
                                            <i class="bi bi-box fa-2x text-muted"></i>
                                        </div>
                                    @endif
                                    <div class="card-body">
                                        <h6 class="card-title">{{ Str::limit($similar->product_name, 40) }}</h6>
                                        <p class="text-primary fw-bold mb-2">₹{{ number_format($similar->base_price, 2) }}
                                        </p>
                                        <a href="{{ route('products.show', ['id' => $similar->id, 'slug' => $similar->slug]) }}"
                                            class="btn btn-sm btn-outline-primary w-100">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Contact Seller Modal -->
    <div class="modal fade" id="contactSellerModal" tabindex="-1" aria-labelledby="contactSellerModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="contactSellerModalLabel">Contact Verified Seller</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="contactSellerForm" method="POST" action="{{ route('home', $product->id) }}">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Your Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Your Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                            <input type="tel" name="phone" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Your Message <span class="text-danger">*</span></label>
                            <textarea name="message" class="form-control" rows="4" required
                                placeholder="Enter your inquiry about this product..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function changeMainImage(imageSrc, element) {
            document.getElementById('mainProductImage').src = imageSrc;

            // Update active state
            document.querySelectorAll('.gallery-thumb').forEach(thumb => {
                thumb.classList.remove('active');
                thumb.style.borderColor = '';
            });
            element.classList.add('active');
            element.style.borderColor = '#0d6efd';
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Price breakdown toggle functionality
            const toggleButtons = document.querySelectorAll('.price-breakdown-toggle');

            toggleButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    const targetId = this.dataset.target;
                    const targetElement = document.getElementById(targetId);
                    const icon = this.querySelector('i');

                    if (targetElement.style.display === 'none' || targetElement.style.display ===
                        '') {
                        targetElement.style.display = 'block';
                        if (icon) {
                            icon.className = 'bi bi-chevron-up';
                        }
                        this.innerHTML = '<i class="bi bi-chevron-up"></i> Hide price breakdown';
                    } else {
                        targetElement.style.display = 'none';
                        if (icon) {
                            icon.className = 'bi bi-chevron-down';
                        }
                        this.innerHTML =
                            '<i class="bi bi-chevron-down"></i> View complete price breakdown';
                    }
                });
            });

            // Add to Cart functionality
            const addToCartBtns = document.querySelectorAll('.add-to-cart-btn');

            addToCartBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const inventoryId = this.dataset.inventoryId;
                    const productId = this.dataset.productId;

                    // Add to cart via AJAX
                    fetch('/api/cart/add', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector(
                                    'meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({
                                product_id: productId,
                                inventory_id: inventoryId,
                                quantity: 1
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // Show success notification and redirect to preference list
                                if (confirm(
                                        'Product added to preference list successfully! Would you like to view your preference list?'
                                        )) {
                                    window.location.href = '/cart';
                                } else {
                                    // Update cart count in header if exists
                                    const cartCount = document.querySelector('.cart-count');
                                    if (cartCount) {
                                        cartCount.textContent = data.cartCount;
                                    }
                                }
                            } else {
                                alert(data.message || 'Failed to add product to preference list');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('An error occurred while adding to preference list');
                        });
                });
            });

            // Contact Seller Form
            const contactForm = document.getElementById('contactSellerForm');
            if (contactForm) {
                contactForm.addEventListener('submit', function(e) {
                    e.preventDefault();

                    const formData = new FormData(this);

                    fetch(this.action, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                    .content
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                alert('Your message has been sent to the seller!');
                                bootstrap.Modal.getInstance(document.getElementById(
                                    'contactSellerModal')).hide();
                                contactForm.reset();
                            } else {
                                alert(data.message || 'Failed to send message');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('An error occurred while sending your message');
                        });
                });
            }
        });
    </script>
@endpush
@push('styles')
    <style>
        :root {
            --primary-color: #2e7d32;
            --primary-dark: #1b5e20;
        }

        .hover-shadow {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            transition: all 0.3s ease;
        }

        .hover-shadow:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
        }

        .transition-all {
            transition: all 0.3s ease;
        }

        .text-primary-custom {
            color: var(--primary-color) !important;
        }

        .bg-primary-custom {
            background-color: var(--primary-color) !important;
        }

        .btn-primary-custom {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
        }

        .btn-primary-custom:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
            color: white;
        }

        .btn-outline-primary-custom {
            color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-outline-primary-custom:hover {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
        }

        .hover-badge {
            transition: all 0.2s ease;
        }

        .hover-badge:hover {
            background-color: var(--primary-color) !important;
            color: white !important;
            border-color: var(--primary-color) !important;
        }

        .breadcrumb-item+.breadcrumb-item::before {
            content: "›";
        }

        .gallery-thumb {
            transition: all 0.2s ease;
            border: 2px solid transparent;
        }

        .gallery-thumb:hover,
        .gallery-thumb.active {
            border-color: var(--primary-color);
            transform: scale(1.05);
        }

        .card {
            border-radius: 0.5rem;
        }

        .list-group-item {
            transition: background-color 0.2s ease;
        }

        .list-group-item:hover {
            background-color: #f8f9fa;
        }

        .badge {
            font-weight: 500;
        }

        .price-breakdown-content {
            transition: all 0.3s ease;
        }
    </style>
@endpush
