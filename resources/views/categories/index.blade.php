@extends('layouts.app')

@section('title', 'All Categories - FarmTradeX Agricultural Trading Platform')
@section('description', 'Browse all agricultural product categories including grains, pulses, spices, vegetables,
fruits, and more at FarmTradeX - India\'s leading commodity trading platform.')

@section('content')
<div class="container py-5">
    <!-- Page Header -->
    <div class="row mb-5">
        <div class="col-12 text-center">
            <h1 class="display-4 fw-bold mb-3">
                <i class="bi bi-grid-3x3-gap text-primary-custom me-3"></i>
                Product Categories
            </h1>
            <p class="lead text-muted">
                Explore our wide range of agricultural commodities organized by category
            </p>
            <p class="text-muted">
                <span class="badge bg-primary-custom fs-6">{{ $categories->count() }} Categories</span>
                <span class="badge bg-secondary fs-6 ms-2">
                    {{ $categories->sum('sub_categories_count') }} Sub Categories
                </span>
            </p>
        </div>
    </div>

    @if($categories->count() > 0)
    <!-- Categories Grid -->
    <div class="row g-4">
        @foreach($categories as $category)
        <div class="col-lg-6 col-12">
            <div class="card h-100 hover-shadow transition-all">
                <div class="card-body">
                    <div class="d-flex align-items-start mb-3">
                        <!-- Category Image -->
                        <div class="flex-shrink-0 me-3">
                            @if($category->image)
                            <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->category_name }}"
                                class="rounded-3" style="width: 80px; height: 80px; object-fit: cover;">
                            @else
                            <div class="bg-primary-custom bg-opacity-10 rounded-3 d-flex align-items-center justify-content-center"
                                style="width: 80px; height: 80px;">
                                <i class="bi bi-box-seam text-primary-custom" style="font-size: 2rem;"></i>
                            </div>
                            @endif
                        </div>

                        <!-- Category Info -->
                        <div class="flex-grow-1">
                            <h3 class="h4 mb-2">
                                <a href="{{ route('categories.show', $category->category_slug) }}"
                                    class="text-decoration-none text-dark hover-primary">
                                    {{ $category->category_name }}
                                </a>
                            </h3>
                            @if($category->description)
                            <p class="text-muted small mb-2">
                                {{ Str::limit($category->description, 100) }}
                            </p>
                            @endif
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="badge bg-light text-dark border">
                                    <i class="bi bi-diagram-3 me-1"></i>
                                    {{ $category->sub_categories_count }} Sub Categories
                                </span>
                                <a href="{{ route('categories.show', $category->category_slug) }}"
                                    class="btn btn-sm btn-outline-primary-custom">
                                    View All <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Subcategories List -->
                    @if($category->subCategories->count() > 0)
                    <hr class="my-3">
                    <div class="subcategories-list">
                        <h6 class="text-muted small fw-semibold mb-2">
                            <i class="bi bi-list-ul me-1"></i>
                            Sub Categories:
                        </h6>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($category->subCategories->take(8) as $subCategory)
                            <a href="{{ route('products.index', ['subcategory' => $subCategory->sub_category_slug]) }}"
                                class="badge bg-light text-dark text-decoration-none border hover-badge"
                                title="View {{ $subCategory->sub_category_name }} products">
                                {{ $subCategory->sub_category_name }}
                                <i class="bi bi-chevron-right small"></i>
                            </a>
                            @endforeach

                            @if($category->subCategories->count() > 8)
                            <a href="{{ route('categories.show', $category->category_slug) }}"
                                class="badge bg-primary-custom text-white text-decoration-none">
                                +{{ $category->subCategories->count() - 8 }} more
                            </a>
                            @endif
                        </div>
                    </div>
                    @else
                    <div class="alert alert-light mb-0 mt-3">
                        <i class="bi bi-info-circle me-2"></i>
                        <small class="text-muted">No subcategories available yet</small>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <!-- Empty State -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <i class="bi bi-inbox display-1 text-muted mb-3"></i>
                    <h3 class="text-muted">No Categories Available</h3>
                    <p class="text-muted">
                        Categories will be displayed here once they are added.
                    </p>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Call to Action -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card bg-primary-custom text-white border-0">
                <div class="card-body text-center py-5">
                    <h3 class="fw-bold mb-3">Can't find what you're looking for?</h3>
                    <p class="mb-4">
                        Contact our team to help you find the right products and suppliers for your needs.
                    </p>
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="{{ route('contact') }}" class="btn btn-light btn-lg">
                            <i class="bi bi-envelope me-2"></i>
                            Contact Us
                        </a>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-light btn-lg">
                            <i class="bi bi-search me-2"></i>
                            Browse All Products
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('styles')
<style>
    .hover-shadow {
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

    .hover-badge:hover {
        background-color: var(--primary-color) !important;
        color: white !important;
        border-color: var(--primary-color) !important;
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

    .subcategories-list .badge {
        transition: all 0.2s ease;
    }
</style>
@endpush