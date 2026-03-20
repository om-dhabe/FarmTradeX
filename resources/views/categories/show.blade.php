@extends('layouts.app')

@section('title', $category->category_name . ' - Products & Subcategories | FarmTradeX')
@section('description', 'Browse ' . $category->category_name . ' products and subcategories. ' . ($category->description
?? 'Quality agricultural commodities at FarmTradeX.'))

@section('content')
<div class="container py-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('categories.index') }}">Categories</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $category->category_name }}</li>
        </ol>
    </nav>

    <!-- Category Header -->
    <div class="row mb-5">
        <div class="col-lg-8 mx-auto text-center">
            @if($category->image)
            <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->category_name }}"
                class="rounded-3 mb-4" style="max-width: 150px; height: 150px; object-fit: cover;">
            @else
            <div class="bg-primary-custom bg-opacity-10 rounded-3 d-inline-flex align-items-center justify-content-center mb-4"
                style="width: 150px; height: 150px;">
                <i class="bi bi-box-seam text-primary-custom" style="font-size: 4rem;"></i>
            </div>
            @endif

            <h1 class="display-4 fw-bold mb-3">{{ $category->category_name }}</h1>

            @if($category->description)
            <p class="lead text-muted mb-4">{{ $category->description }}</p>
            @endif

            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <span class="badge bg-primary-custom fs-6">
                    <i class="bi bi-diagram-3 me-1"></i>
                    {{ $category->subCategories->count() }} Subcategories
                </span>
            </div>
        </div>
    </div>

    @if($category->subCategories->count() > 0)
    <!-- Subcategories Grid -->
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="h4 mb-4">
                <i class="bi bi-list-ul me-2"></i>
                All Subcategories
            </h3>
        </div>
    </div>

    <div class="row g-4">
        @foreach($category->subCategories as $subCategory)
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 hover-shadow transition-all">
                <div class="card-body">
                    <div class="d-flex align-items-start">
                        <!-- Subcategory Image -->
                        <div class="flex-shrink-0 me-3">
                            @if($subCategory->image)
                            <img src="{{ asset('storage/' . $subCategory->image) }}"
                                alt="{{ $subCategory->sub_category_name }}" class="rounded"
                                style="width: 60px; height: 60px; object-fit: cover;">
                            @else
                            <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                style="width: 60px; height: 60px;">
                                <i class="bi bi-box text-muted" style="font-size: 1.5rem;"></i>
                            </div>
                            @endif
                        </div>

                        <!-- Subcategory Info -->
                        <div class="flex-grow-1">
                            <h5 class="card-title mb-2">
                                <a href="{{ route('products.index', ['subcategory' => $subCategory->sub_category_slug]) }}"
                                    class="text-decoration-none text-dark hover-primary">
                                    {{ $subCategory->sub_category_name }}
                                </a>
                            </h5>
                            @if($subCategory->description)
                            <p class="card-text text-muted small mb-2">
                                {{ Str::limit($subCategory->description, 80) }}
                            </p>
                            @endif

                            <div class="d-flex align-items-center gap-2 flex-wrap mt-2">
                                @if($subCategory->gst_percentage)
                                <span class="badge bg-light text-dark border small">
                                    GST: {{ $subCategory->gst_percentage }}%
                                </span>
                                @endif
                                <a href="{{ route('products.index', ['subcategory' => $subCategory->sub_category_slug]) }}"
                                    class="btn btn-sm btn-outline-primary-custom">
                                    View Products <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <!-- Empty State -->
    <div class="row">
        <div class="col-12">
            <div class="alert alert-light text-center py-5">
                <i class="bi bi-inbox display-1 text-muted mb-3 d-block"></i>
                <h4 class="text-muted">No Subcategories Found</h4>
                <p class="text-muted">
                    Subcategories for this category will be displayed here once they are added.
                </p>
            </div>
        </div>
    </div>
    @endif

    <!-- Related Actions -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card border-0 bg-light">
                <div class="card-body text-center py-4">
                    <h5 class="mb-3">Looking for something specific?</h5>
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-2"></i>
                            Back to Categories
                        </a>
                        <a href="{{ route('products.index') }}" class="btn btn-primary-custom">
                            <i class="bi bi-search me-2"></i>
                            Search All Products
                        </a>
                        <a href="{{ route('contact') }}" class="btn btn-outline-primary-custom">
                            <i class="bi bi-envelope me-2"></i>
                            Contact Us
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
        transform: translateY(-3px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }

    .transition-all {
        transition: all 0.3s ease;
    }

    .hover-primary:hover {
        color: var(--primary-color) !important;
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
</style>
@endpush