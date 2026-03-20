@extends('layouts.app')

@section('title', 'Products - FarmTradeX Agricultural Trading Platform')
@section('description',
    'Browse agricultural products from verified traders. Quality grains, pulses, spices, and more
    commodities at FarmTradeX.')

@section('content')
    <div class="container py-5">
        <!-- Page Header -->
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h1 class="display-4 fw-bold mb-3">
                    <i class="bi bi-box-seam text-primary-custom me-3"></i>
                    Agricultural Products Marketplace
                </h1>
                <p class="lead text-muted">
                    Discover quality agricultural commodities from verified traders across India
                </p>
                @if ($products->total() > 0)
                    <p class="text-muted">
                        <span class="badge bg-primary-custom fs-6">{{ $products->total() }} Products Available</span>
                    </p>
                @endif
            </div>
        </div>

        <!-- Advanced Filters -->
        <div class="card shadow-sm mb-4 hover-shadow transition-all">
            <div class="card-body">
                <h5 class="card-title mb-3">
                    <i class="bi bi-funnel me-2"></i>Filter Products
                </h5>
                <form method="GET" action="{{ route('products.index') }}" id="filterForm">
                    <div class="row g-3">
                        <div class="col-lg-3 col-md-6">
                            <label class="form-label small fw-bold">Category</label>
                            <select name="category_id" class="form-select" id="category_filter">
                                <option value="">All Categories</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}"
                                        {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->category_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <label class="form-label small fw-bold">State</label>
                            <select name="state_id" class="form-select">
                                <option value="">All States</option>
                                @foreach ($states as $state)
                                    <option value="{{ $state->id }}"
                                        {{ request('state_id') == $state->id ? 'selected' : '' }}>
                                        {{ $state->state_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-6">
                            <label class="form-label small fw-bold">Format</label>
                            <select name="format_type" class="form-select">
                                <option value="">All Formats</option>
                                <option value="regular" {{ request('format_type') == 'regular' ? 'selected' : '' }}>Regular
                                </option>
                                <option value="mandi" {{ request('format_type') == 'mandi' ? 'selected' : '' }}>Mandi
                                </option>
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-6">
                            <label class="form-label small fw-bold">Price Range</label>
                            <select name="price_range" class="form-select">
                                <option value="">Any Price</option>
                                <option value="0-100" {{ request('price_range') == '0-100' ? 'selected' : '' }}>₹0 - ₹100
                                </option>
                                <option value="100-500" {{ request('price_range') == '100-500' ? 'selected' : '' }}>₹100 -
                                    ₹500</option>
                                <option value="500-1000" {{ request('price_range') == '500-1000' ? 'selected' : '' }}>₹500 -
                                    ₹1,000</option>
                                <option value="1000+" {{ request('price_range') == '1000+' ? 'selected' : '' }}>₹1,000+
                                </option>
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-12">
                            <label class="form-label small fw-bold">Search</label>
                            <input type="text" name="search" class="form-control" placeholder="Product name..."
                                value="{{ request('search') }}">
                        </div>

                        <div class="col-12">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary-custom">
                                    <i class="bi bi-search me-1"></i> Search
                                </button>
                                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-clockwise me-1"></i> Reset
                                </a>
                                @if ($products->total() > 0)
                                    <span class="ms-auto align-self-center text-muted">
                                        <strong>{{ $products->total() }}</strong> products found
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Products Grid -->
        @if ($products->count() > 0)
            <div class="row g-4 mb-5">
                @foreach ($products as $product)
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="card h-100 hover-shadow transition-all">
                            @if ($product->image_primary)
                                <img src="{{ asset('storage/' . $product->image_primary) }}" class="card-img-top"
                                    alt="{{ $product->product_name }}" style="height: 200px; object-fit: cover;">
                            @else
                                <div class="card-img-top bg-primary-custom bg-opacity-10 d-flex align-items-center justify-content-center"
                                    style="height: 200px;">
                                    <i class="bi bi-box-seam text-primary-custom" style="font-size: 3rem;"></i>
                                </div>
                            @endif

                            <div class="card-body">
                                <h5 class="card-title mb-2">
                                    <a href="{{ route('products.show', ['id' => $product->id, 'slug' => $product->slug]) }}"
                                        class="text-decoration-none text-dark hover-primary">
                                        {{ Str::limit($product->product_name, 50) }}
                                    </a>
                                </h5>



                                <!-- Badges -->
                                <div class="d-flex flex-wrap gap-2 mb-3">
                                    <span class="badge bg-light text-dark border">
                                        <i class="bi bi-tag me-1"></i>{{ ucfirst($product->format_type) }}
                                    </span>
                                    @if ($product->category)
                                        <span class="badge bg-light text-dark border hover-badge">
                                            <i class="bi bi-grid me-1"></i>{{ $product->category->category_name }}
                                        </span>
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

                                <!-- Price Section -->
                                <div class="mb-3 p-3 bg-light rounded-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong
                                                class="text-primary-custom fs-4">₹{{ number_format($product->base_price, 2) }}</strong>
                                            <strong class="fw-bold text-dark d-block">B2B consignment base price</strong>
                                        </div>
                                        @if ($product->inventory->count() > 0)
                                            <span class="badge bg-primary-custom">
                                                {{ $product->inventory->count() }} options
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Location & Trader Info -->
                                <div class="mb-3">
                                    <small class="text-muted d-block mb-1">
                                        <i class="bi bi-geo-alt me-1"></i>
                                        {{ $product->dispatchState->state_name ?? 'India' }}
                                        @if ($product->dispatch_city)
                                            , {{ $product->dispatch_city }}
                                        @endif
                                    </small>
                                    @if ($product->trader)
                                        <small class="text-muted d-block">
                                            <i class="bi bi-shop me-1"></i>
                                            Verified Seller
                                        </small>
                                    @endif
                                </div>

                                <!-- Quality Badges -->
                                @php
                                    $qualityStandards = $product->quality_standards ?? [];
                                    if (!is_array($qualityStandards)) {
                                        $qualityStandards = [];
                                    }
                                @endphp
                                @if ($qualityStandards)
                                    <div class="mb-3">
                                        @foreach ($qualityStandards as $standard)
                                            <span class="badge bg-success me-1 small">
                                                <i class="bi bi-award"></i> {{ $standard }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif

                                <!-- Action Buttons -->
                                <div class="d-grid gap-2">
                                    <a href="{{ route('products.show', ['id' => $product->id, 'slug' => $product->slug]) }}"
                                        class="btn btn-outline-primary-custom">
                                        View Details <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of {{ $products->total() }}
                    products
                </div>
                <div>
                    {{ $products->appends(request()->query())->links() }}
                </div>
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-5">
                <div class="bg-primary-custom bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4"
                    style="width: 100px; height: 100px;">
                    <i class="bi bi-search" style="font-size: 3rem; color: var(--primary-color);"></i>
                </div>
                <h4 class="text-muted">No products found</h4>
                <p class="text-muted">Try adjusting your filters or search criteria</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary-custom">
                    <i class="bi bi-arrow-clockwise me-1"></i> Reset Filters
                </a>
            </div>
        @endif

    @endsection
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
                transform: translateY(-5px);
                box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
            }

            .transition-all {
                transition: all 0.3s ease;
            }

            .hover-primary:hover {
                color: var(--primary-color) !important;
            }

            .hover-badge {
                transition: all 0.2s ease;
            }

            .hover-badge:hover {
                background-color: var(--primary-color) !important;
                color: white !important;
                border-color: var(--primary-color) !important;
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

            .card {
                border-radius: 0.5rem;
                overflow: hidden;
            }

            .card-img-top {
                transition: transform 0.3s ease;
            }

            .card:hover .card-img-top {
                transform: scale(1.05);
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Auto-submit filter form on select change for better UX
                const filterSelects = document.querySelectorAll('#filterForm select');
                filterSelects.forEach(select => {
                    select.addEventListener('change', function() {
                        document.getElementById('filterForm').submit();
                    });
                });
            });
        </script>
    @endpush
