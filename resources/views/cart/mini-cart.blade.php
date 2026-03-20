<!-- Mini Cart Dropdown Component -->
<div class="dropdown">
    <a class="nav-link position-relative" href="#" role="button" id="miniCartDropdown" data-bs-toggle="dropdown"
        aria-expanded="false">
        <i class="bi bi-list-check" style="font-size: 1.5rem;"></i>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-count-badge"
            style="display: {{ isset($cartCount) && $cartCount > 0 ? 'inline-block' : 'none' }};">
            {{ isset($cartCount) ? $cartCount : 0 }}
        </span>
    </a>

    <div class="dropdown-menu dropdown-menu-end shadow-lg p-0" aria-labelledby="miniCartDropdown"
        style="min-width: 350px; max-width: 400px;">
        <div class="mini-cart-container">
            <!-- Header -->
            <div class="mini-cart-header bg-primary-custom text-white p-3">
                <h6 class="mb-0"><i class="bi bi-list-check me-2"></i>PREFERENCE LIST
                    ({{ isset($cartCount) ? $cartCount : 0 }} items)</h6>
            </div>

            <!-- Cart Items -->
            @if (isset($cartCount) && isset($cartItems) && $cartCount > 0 && $cartItems->isNotEmpty())
                <div class="mini-cart-items" style="max-height: 350px; overflow-y: auto;">
                    @foreach ($cartItems as $item)
                        <div class="mini-cart-item p-3 border-bottom" data-item-id="{{ $item->id }}">
                            <div class="row align-items-center">
                                <!-- Product Image -->
                                <div class="col-3">
                                    @if ($item->product->image_primary)
                                        <img src="{{ asset('storage/' . $item->product->image_primary) }}"
                                            alt="{{ $item->product->product_name }}" class="img-fluid rounded"
                                            style="max-height: 60px; object-fit: cover;">
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                            style="height: 60px;">
                                            <i class="bi bi-image text-muted"></i>
                                        </div>
                                    @endif
                                </div>

                                <!-- Product Details -->
                                <div class="col-7">
                                    <h6 class="mb-0 small fw-semibold text-truncate">
                                        <a href="{{ route('products.show', ['id' => $item->product->id, 'slug' => $item->product->slug]) }}"
                                            class="text-dark text-decoration-none hover-primary">
                                            {{ Str::limit($item->product->product_name, 30) }}
                                        </a>
                                    </h6>
                                    <small class="text-muted d-block">{{ $item->inventory_display_name }}</small>
                                    <small class="text-muted">Qty: {{ $item->quantity }}</small>
                                    <div class="fw-bold text-primary-custom mt-1">
                                        ₹{{ number_format($item->subtotal, 2) }}</div>
                                </div>

                                <!-- Remove Button -->
                                <div class="col-2 text-end">
                                    <button class="btn btn-sm btn-link text-danger mini-cart-remove"
                                        data-item-id="{{ $item->id }}" title="Remove">
                                        <i class="bi bi-x-circle"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    @if (isset($remainingItemsCount) && $remainingItemsCount > 0)
                        <div class="p-2 text-center bg-light">
                            <small class="text-muted">+ {{ $remainingItemsCount }} more items</small>
                        </div>
                    @endif
                </div>

                <!-- Cart Summary & Actions -->
                <div class="mini-cart-footer p-3 bg-light">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="fw-semibold">Subtotal:</span>
                        <span class="fw-bold text-primary-custom">₹<span
                                id="mini-cart-subtotal">{{ isset($cartSubtotal) ? number_format($cartSubtotal, 2) : '0.00' }}</span></span>
                    </div>
                    <div class="d-grid gap-2">
                        <a href="{{ route('cart.index') }}" class="btn btn-outline-primary-custom btn-sm">
                            <i class="bi bi-list-check me-1"></i> View Preference List
                        </a>
                        <a href="{{ route('checkout.index') }}" class="btn btn-primary-custom btn-sm">
                            <i class="bi bi-check-circle me-1"></i> Checkout
                        </a>
                    </div>
                </div>
            @else
                <!-- Empty Cart -->
                <div class="text-center p-4">
                    <i class="bi bi-clipboard-x text-muted" style="font-size: 3rem;"></i>
                    <p class="text-muted mt-2 mb-3">Your preference list is empty</p>
                    <a href="{{ route('products.index') }}" class="btn btn-primary-custom btn-sm">
                        <i class="bi bi-shop me-1"></i> Start Browsing
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .mini-cart-item {
        transition: background-color 0.2s ease;
    }

    .mini-cart-item:hover {
        background-color: #f8f9fa;
    }

    .mini-cart-remove {
        padding: 0;
        text-decoration: none;
    }

    .mini-cart-remove:hover {
        color: #dc3545 !important;
    }

    .dropdown-menu {
        border: none;
        border-radius: 0.5rem;
    }

    @media (max-width: 576px) {
        .dropdown-menu {
            min-width: 280px !important;
            left: auto !important;
            right: 0 !important;
        }
    }
</style>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Remove item from mini cart
            document.querySelectorAll('.mini-cart-remove').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    const itemId = this.dataset.itemId;

                    if (confirm('Remove this item from preference list?')) {
                        removeMiniCartItem(itemId);
                    }
                });
            });

            function removeMiniCartItem(itemId) {
                axios.delete(`/api/cart/remove/${itemId}`)
                    .then(response => {
                        if (response.data.success) {
                            // Remove item from mini cart
                            const item = document.querySelector(`.mini-cart-item[data-item-id="${itemId}"]`);
                            if (item) {
                                item.remove();
                            }

                            // Update cart count
                            updateCartCount(response.data.cart_count);

                            // Update mini cart subtotal
                            document.getElementById('mini-cart-subtotal').textContent = response.data
                                .cart_subtotal;

                            // Reload if cart is empty
                            if (response.data.is_empty) {
                                location.reload();
                            }
                        }
                    })
                    .catch(error => {
                        console.error('Failed to remove item:', error);
                        alert('Failed to remove item. Please try again.');
                    });
            }

            function updateCartCount(count) {
                const badge = document.querySelector('.cart-count-badge');
                if (badge) {
                    badge.textContent = count;
                    badge.style.display = count > 0 ? 'inline-block' : 'none';
                }
            }

            // Refresh mini cart on dropdown show
            document.getElementById('miniCartDropdown')?.addEventListener('shown.bs.dropdown', function() {
                refreshMiniCart();
            });

            function refreshMiniCart() {
                axios.get('/api/cart/mini')
                    .then(response => {
                        if (response.data.success) {
                            // You can update the mini cart content here if needed
                            updateCartCount(response.data.cart_count);
                        }
                    })
                    .catch(error => {
                        console.error('Failed to refresh mini cart:', error);
                    });
            }
        });
    </script>
@endpush
