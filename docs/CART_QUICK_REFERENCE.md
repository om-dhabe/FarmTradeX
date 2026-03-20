# Cart System Quick Reference

## For Frontend Developers

### Adding "Add to Cart" Button to Product Pages

```html
<!-- Simple button -->
<button
    class="btn btn-primary-custom add-to-cart-btn"
    data-product-id="{{ $product->id }}"
    data-inventory-id="{{ $inventory->id }}"
    data-quantity="1"
>
    <i class="bi bi-cart-plus me-2"></i> Add to Cart
</button>

<!-- With custom quantity -->
<button
    class="btn btn-primary-custom add-to-cart-btn"
    data-product-id="{{ $product->id }}"
    data-inventory-id="{{ $inventory->id }}"
    data-quantity="{{ $quantity }}"
    data-notes="Special handling required"
>
    <i class="bi bi-cart-plus me-2"></i> Add {{ $quantity }} to Cart
</button>
```

### Including Cart JavaScript

```blade
<!-- In your layout file (app.blade.php) -->
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/cart.js') }}"></script>
```

### Adding Mini Cart to Navbar

```blade
<!-- In your navbar -->
<ul class="navbar-nav">
    <!-- Other nav items -->

    <!-- Cart Dropdown -->
    <li class="nav-item">
        @include('cart.mini-cart')
    </li>
</ul>
```

### Manual Cart Operations (JavaScript)

```javascript
// Add item to cart
await window.cartManager.addToCart({
    product_id: 1,
    inventory_id: 5,
    quantity: 10,
    notes: "Urgent delivery",
});

// Update quantity
await window.cartManager.updateQuantity(itemId, 20);

// Remove item
await window.cartManager.removeItem(itemId);

// Clear cart with confirmation
if (await window.cartManager.confirm("Clear Cart?", "Remove all items?")) {
    await window.cartManager.clearCart();
}

// Get cart count
const { count } = await window.cartManager.getCartCount();
console.log("Cart has", count, "items");

// Validate stock before checkout
const { valid, errors } = await window.cartManager.validateStock();
if (!valid) {
    console.log("Validation errors:", errors);
}
```

### Cart Count Badge (Already in Mini Cart)

The cart count badge automatically updates on all cart operations. No additional code needed.

---

## For Backend Developers

### Using Cart in Controllers

```php
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

// Get or create user cart
$cart = Cart::findOrCreateForUser(Auth::id());

// Get or create guest cart
$sessionId = Session::getId();
$cart = Cart::findOrCreateBySession($sessionId);

// Get cart with items
$cart = Cart::with('items.product')->findOrFail($cartId);

// Calculate totals
$subtotal = $cart->calculateSubtotal();
$tax = $cart->calculateTax();
$total = $cart->calculateTotal();

// Validate stock
$errors = $cart->validateStock();
if (!empty($errors)) {
    // Handle out of stock items
}

// Clear cart
$cart->clear();

// Get items grouped by trader
$itemsByTrader = $cart->itemsGroupedByTrader();
```

### Merging Guest Cart on Login

```php
// In your LoginController or authentication logic
use App\Models\Cart;
use Illuminate\Support\Facades\Session;

// After successful login
if (Session::has('cart_session_id')) {
    $guestCart = Cart::where('session_id', Session::get('cart_session_id'))
        ->active()
        ->first();

    if ($guestCart && !$guestCart->isEmpty()) {
        $userCart = Cart::findOrCreateForUser(Auth::id());
        $guestCart->mergeInto($userCart);
        Session::forget('cart_session_id');
    }
}
```

### Cart Cleanup (Add to Console Kernel)

```php
// app/Console/Kernel.php

protected function schedule(Schedule $schedule)
{
    // Clean up expired guest carts daily
    $schedule->call(function () {
        \App\Models\Cart::cleanupExpired();
    })->daily();
}
```

### Adding Cart Items Manually

```php
use App\Models\CartItem;

// Add item to cart
$cartItem = CartItem::create([
    'cart_id' => $cart->id,
    'product_id' => $product->id,
    'inventory_id' => $inventory->id,
    'quantity' => 10,
    'price_at_addition' => $inventory->cost_per_uom,
    'notes' => 'Special handling required'
]);

// Update quantity
$cartItem->updateQuantity(20);

// Check stock
if ($cartItem->isInStock()) {
    // Proceed
}

// Get item details
$subtotal = $cartItem->subtotal;
$tax = $cartItem->tax_amount;
$total = $cartItem->total;
$displayName = $cartItem->inventory_display_name;
```

---

## For Blade Template Developers

### Displaying Cart Count

```blade
<!-- In navbar -->
<span class="badge bg-danger cart-count-badge">
    {{ $cartCount ?? 0 }}
</span>
```

### Checking if Cart Has Items

```blade
@if($cart && !$cart->isEmpty())
    <!-- Show cart items -->
@else
    <!-- Show empty state -->
@endif
```

### Looping Through Cart Items

```blade
@foreach($cart->items as $item)
    <div class="cart-item">
        <h6>{{ $item->product->product_name }}</h6>
        <p>{{ $item->inventory_display_name }}</p>
        <p>Quantity: {{ $item->quantity }}</p>
        <p>Price: ₹{{ number_format($item->price_at_addition, 2) }}</p>
        <p>Subtotal: ₹{{ number_format($item->subtotal, 2) }}</p>
    </div>
@endforeach
```

### Displaying Grouped Items (by Trader)

```blade
@foreach($itemsGrouped as $traderId => $items)
    @php
        $trader = $items->first()->product->trader;
    @endphp

    <div class="trader-group">
        <h5>{{ $trader->business_name }}</h5>

        @foreach($items as $item)
            <div class="cart-item">
                <!-- Item details -->
            </div>
        @endforeach
    </div>
@endforeach
```

### Cart Summary

```blade
<div class="cart-summary">
    <div>Subtotal: ₹{{ number_format($cart->calculateSubtotal(), 2) }}</div>
    <div>Tax: ₹{{ number_format($cart->calculateTax(), 2) }}</div>
    <div>Total: ₹{{ number_format($cart->calculateTotal(), 2) }}</div>
    <div>Items: {{ $cart->getTotalItemsCount() }}</div>
</div>
```

---

## API Endpoints Reference

### Add to Cart

```
POST /api/cart/add
Content-Type: application/json

{
    "product_id": 1,
    "inventory_id": 5,
    "quantity": 10,
    "notes": "Optional notes"
}

Response:
{
    "success": true,
    "message": "Item added to cart",
    "cart_count": 3,
    "cart_subtotal": "5000.00",
    "cart_tax": "250.00",
    "cart_total": "5250.00"
}
```

### Update Quantity

```
PUT /api/cart/update/{itemId}
Content-Type: application/json

{
    "quantity": 20
}

Response:
{
    "success": true,
    "message": "Cart updated",
    "cart_count": 3,
    "item_subtotal": "10000.00",
    "cart_subtotal": "15000.00",
    "cart_tax": "750.00",
    "cart_total": "15750.00"
}
```

### Remove Item

```
DELETE /api/cart/remove/{itemId}

Response:
{
    "success": true,
    "message": "Item removed from cart",
    "cart_count": 2,
    "cart_subtotal": "5000.00",
    "cart_tax": "250.00",
    "cart_total": "5250.00",
    "is_empty": false
}
```

### Clear Cart

```
DELETE /api/cart/clear

Response:
{
    "success": true,
    "message": "Cart cleared"
}
```

### Get Cart Count

```
GET /api/cart/count

Response:
{
    "success": true,
    "count": 5
}
```

### Validate Stock

```
GET /api/cart/validate

Response:
{
    "success": true,
    "valid": false,
    "errors": [
        {
            "product": "Wheat Grade A",
            "message": "Only 50 units available (requested 100)"
        }
    ]
}
```

### Mini Cart Data

```
GET /api/cart/mini

Response:
{
    "success": true,
    "cart_count": 5,
    "items": [
        {
            "id": 1,
            "product_name": "Wheat Grade A",
            "product_slug": "wheat-grade-a",
            "image": "http://example.com/storage/products/wheat.jpg",
            "inventory_display_name": "Sack • 50 kg",
            "quantity": 10,
            "price": 500.00,
            "subtotal": 5000.00
        }
    ],
    "remaining_count": 2,
    "subtotal": 15000.00,
    "tax": 750.00,
    "total": 15750.00
}
```

---

## Common Issues & Solutions

### Cart count not updating

**Solution**: Ensure `cart.js` is loaded and `window.cartManager` is initialized

### Mini cart not showing

**Solution**: Verify ViewComposer is registered in AppServiceProvider

### "Cart not found" error

**Solution**: Check if session is properly configured and working

### Guest cart not merging on login

**Solution**: Implement merge logic in LoginController (see backend section)

### Items duplicate instead of updating quantity

**Solution**: Database unique constraint should prevent this. Check migration ran correctly.

### Cart cleared unexpectedly

**Solution**: Check session lifetime in config/session.php (guest carts expire after 30 days)

---

## Testing Commands

```bash
# Run migrations
php artisan migrate

# Check cart routes
php artisan route:list | grep cart

# Clear application cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Test in tinker
php artisan tinker
>>> $cart = \App\Models\Cart::findOrCreateForUser(1);
>>> $cart->items;
>>> $cart->calculateTotal();
```

---

## Performance Tips

1. **Use eager loading** when fetching cart with items:

    ```php
    $cart->items()->with(['product', 'inventory'])->get();
    ```

2. **Cache cart count** for frequently accessed pages:

    ```php
    Cache::remember('cart_count_' . Auth::id(), 60, function() {
        return $cart->getTotalItemsCount();
    });
    ```

3. **Cleanup expired carts** regularly:

    ```bash
    php artisan schedule:run
    ```

4. **Optimize database queries**:
    - Use `select()` to fetch only needed columns
    - Add indexes on frequently queried fields
    - Use database transactions for cart operations

---

## Security Best Practices

1. ✅ Always validate user owns the cart before operations
2. ✅ Validate stock before adding/updating items
3. ✅ Use CSRF protection on all forms
4. ✅ Sanitize user input (notes field)
5. ✅ Lock prices at addition time
6. ✅ Rate limit cart operations (future enhancement)
7. ✅ Log suspicious cart activities

---

## Support & Documentation

-   **Full Implementation**: `/docs/CART_SYSTEM_IMPLEMENTATION.md`
-   **Feature Analysis**: `/docs/CART_ORDER_FEATURE_ANALYSIS.md`
-   **Models**: `/app/Models/Cart.php`, `/app/Models/CartItem.php`
-   **Controller**: `/app/Http/Controllers/CartController.php`
-   **Views**: `/resources/views/cart/`
-   **JavaScript**: `/public/js/cart.js`

For questions or issues, refer to the full implementation documentation.
