@extends('buyer.layouts.app')

@section('title', 'My Favorites')

@section('content')
    <div class="container-fluid">
        <h2 class="mb-4"><i class="fas fa-heart text-danger"></i> My Favorites</h2>

        <!-- Favorite Products -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="m-0">Favorite Products ({{ $favoriteProducts->count() }})</h5>
            </div>
            <div class="card-body">
                @forelse ($favoriteProducts as $favorite)
                    @php
                        $product = $favorite->favoritable;
                    @endphp
                    <div class="d-flex border-bottom pb-3 mb-3 align-items-center">
                        <img src="{{ $product->primary_image_url ?? asset('images/default-product.png') }}"
                            alt="{{ $product->name }}" class="me-3"
                            style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;">
                        <div class="flex-grow-1">
                            <h6 class="mb-1">{{ $product->name }}</h6>
                            <p class="text-muted mb-1 small">
                                <i class="fas fa-box"></i> {{ $product->category->name ?? 'N/A' }} |
                                <i class="fas fa-store"></i> {{ $product->trader->name ?? 'N/A' }}
                            </p>
                            <p class="mb-0">
                                <strong class="text-success">₹{{ number_format($product->price, 2) }}</strong>
                                <span class="text-muted small">/ {{ $product->unit }}</span>
                            </p>
                        </div>
                        <div class="text-end">
                            <button class="btn btn-sm btn-outline-danger remove-favorite" data-type="product"
                                data-id="{{ $product->id }}">
                                <i class="fas fa-heart-broken"></i> Remove
                            </button>
                            <a href="{{ route('product.show', $product->id) }}" class="btn btn-sm btn-primary ms-2">
                                <i class="fas fa-eye"></i> View
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-heart fa-3x mb-3 opacity-50"></i>
                        <p>No favorite products yet</p>
                        <a href="{{ route('home') }}" class="btn btn-primary btn-sm">
                            Browse Products
                        </a>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Favorite Sellers -->
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h5 class="m-0">Favorite Sellers ({{ $favoriteSellers->count() }})</h5>
            </div>
            <div class="card-body">
                @forelse ($favoriteSellers as $favorite)
                    @php
                        $seller = $favorite->favoritable;
                    @endphp
                    <div class="d-flex border-bottom pb-3 mb-3 align-items-center">
                        <img src="{{ $seller->profile_image_url ?? asset('images/default-avatar.png') }}"
                            alt="{{ $seller->name }}" class="rounded-circle me-3"
                            style="width: 60px; height: 60px; object-fit: cover;">
                        <div class="flex-grow-1">
                            <h6 class="mb-1">{{ $seller->name }}</h6>
                            <p class="text-muted mb-0 small">
                                    <i class="fas fa-building"></i> Verified Seller
                                @endif
                            </p>
                        </div>
                        <div class="text-end">
                            <button class="btn btn-sm btn-outline-danger remove-favorite" data-type="seller"
                                data-id="{{ $seller->id }}">
                                <i class="fas fa-heart-broken"></i> Remove
                            </button>
                            <a href="{{ route('trader.public-profile', $seller->id) }}"
                                class="btn btn-sm btn-success ms-2">
                                <i class="fas fa-store"></i> View Shop
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-store fa-3x mb-3 opacity-50"></i>
                        <p>No favorite sellers yet</p>
                        <a href="{{ route('home') }}" class="btn btn-success btn-sm">
                            Browse Sellers
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {
                $('.remove-favorite').on('click', function() {
                    const btn = $(this);
                    const type = btn.data('type');
                    const id = btn.data('id');

                    if (!confirm('Remove from favorites?')) return;

                    $.ajax({
                        url: '{{ route('buyer.favorites.toggle') }}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            type: type,
                            id: id
                        },
                        success: function(response) {
                            if (response.success) {
                                btn.closest('.d-flex').fadeOut(300, function() {
                                    $(this).remove();
                                    location.reload();
                                });
                            }
                        },
                        error: function() {
                            alert('Error removing favorite. Please try again.');
                        }
                    });
                });
            });
        </script>
    @endpush
@endsection
