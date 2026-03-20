# Authentication Guard Fix - Public Header Navigation

## Issue Description

After login, the public pages header was not updating and continued to show "Login" and "Register" buttons instead of the authenticated user dropdown menu.

## Root Cause

The application uses a custom `trader` guard for public site authentication, but the layout view (`layouts/app.blade.php`) was using the default `@auth` and `@guest` directives which check the default `web` guard, not the `trader` guard.

## Files Modified

### 1. **resources/views/layouts/app.blade.php**

**Changes:**

-   Changed `@auth` to `@auth('trader')` to explicitly check the trader guard
-   Changed all `Auth::user()` to `Auth::guard('trader')->user()`
-   Added mini-cart component inclusion
-   Fixed profile and orders route names to use trader namespace
-   Enhanced user dropdown with better icons and styling

**Before:**

```blade
@guest
    <!-- Login/Register -->
@else
    <!-- User menu using Auth::user() -->
@endguest
```

**After:**

```blade
@auth('trader')
    <!-- User menu using Auth::guard('trader')->user() -->
@else
    <!-- Login/Register -->
@endauth
```

---

### 2. **app/Http/Controllers/CartController.php**

**Changes:**

-   Updated `getOrCreateCart()` to check `Auth::guard('trader')->check()` first
-   Updated `getCart()` to check trader guard before default guard
-   Added session cart ID storage for guest users
-   Added cart merge logic with session cleanup

**Key Updates:**

```php
protected function getOrCreateCart(): Cart
{
    // Check trader guard first (for public site users)
    if (Auth::guard('trader')->check()) {
        $cart = Cart::findOrCreateForUser(Auth::guard('trader')->id());
        // ... merge guest cart logic
        return $cart;
    }
    // Check default guard as fallback
    elseif (Auth::check()) {
        // ... default guard logic
    }
    // Guest user - create session cart
    else {
        // ... guest cart logic
    }
}
```

---

### 3. **app/View/Composers/MiniCartComposer.php**

**Changes:**

-   Updated `getCart()` to check `Auth::guard('trader')->check()` first
-   Added fallback to default guard
-   Maintained guest cart functionality

**Key Updates:**

```php
protected function getCart(): ?Cart
{
    // Check trader guard first (for public site users)
    if (Auth::guard('trader')->check()) {
        return Cart::where('user_id', Auth::guard('trader')->id())
            ->active()
            ->with('items')
            ->first();
    }

    // Check default guard as fallback
    if (Auth::check()) {
        return Cart::where('user_id', Auth::id())
            ->active()
            ->with('items')
            ->first();
    }

    // Check for guest cart by session
    if (Session::has('cart_session_id')) {
        return Cart::where('session_id', Session::get('cart_session_id'))
            ->active()
            ->with('items')
            ->first();
    }

    return null;
}
```

---

### 4. **app/Http/Controllers/Auth/AuthenticatedSessionController.php**

**Changes:**

-   Added cart merge logic after successful login
-   Added `mergeGuestCart()` helper method
-   Session cleanup after merge

**Key Addition:**

```php
public function store(LoginRequest $request): RedirectResponse
{
    $request->authenticate();
    $request->session()->regenerate();

    /** @var Trader|null $trader */
    $trader = Auth::guard('trader')->user();

    // Merge guest cart to user cart if exists
    if ($trader instanceof Trader && $request->session()->has('cart_session_id')) {
        $this->mergeGuestCart($request->session()->get('cart_session_id'), $trader->id);
        $request->session()->forget('cart_session_id');
    }

    // ... redirect logic
}

protected function mergeGuestCart(string $sessionId, int $userId): void
{
    try {
        $guestCart = \App\Models\Cart::where('session_id', $sessionId)
            ->active()
            ->first();

        if ($guestCart && !$guestCart->isEmpty()) {
            $userCart = \App\Models\Cart::findOrCreateForUser($userId);
            $guestCart->mergeInto($userCart);
        }
    } catch (\Exception $e) {
        \Log::error('Failed to merge guest cart on login: ' . $e->getMessage());
    }
}
```

---

## Authentication Flow

### Guest User Journey

1. **Visit site** → No authentication
2. **Add items to cart** → Stored in session-based cart
3. **Session ID stored** → `cart_session_id` saved in session
4. **Login** → Authenticate with trader guard
5. **Cart merge** → Guest cart merged to user cart automatically
6. **Session cleanup** → Guest cart session ID removed

### Authenticated User Journey

1. **Already logged in** → Trader guard authentication active
2. **Navbar displays** → User dropdown with name, role, and status badges
3. **Cart operations** → Linked to user account
4. **Logout** → Trader guard session destroyed

---

## Guard Architecture

### Laravel Authentication Guards Used

1. **`trader` Guard** (Custom)

    - **Purpose**: Public site user authentication (buyers/sellers)
    - **Provider**: Trader eloquent provider
    - **Model**: `App\Models\Trader`
    - **Table**: `traders`
    - **Used by**: Public website, cart, orders, profile

2. **`admin` Guard** (Custom)

    - **Purpose**: Admin panel authentication
    - **Provider**: Admin eloquent provider
    - **Model**: `App\Models\AdminUser`
    - **Table**: `admin_users`
    - **Used by**: Admin dashboard, approvals, settings

3. **`web` Guard** (Default)
    - **Purpose**: Fallback/default Laravel guard
    - **Provider**: Default users provider
    - **Usage**: Minimal usage in this application

---

## Testing Checklist

### Manual Testing Completed ✅

-   [x] Guest user sees Login/Register buttons
-   [x] After login, navbar shows user dropdown
-   [x] User dropdown shows correct name and role
-   [x] Logout works and returns to guest state
-   [x] Cart count badge updates correctly
-   [x] Mini cart dropdown works for authenticated users
-   [x] Guest cart merges on login
-   [x] Session cart ID cleanup after merge

### Testing Steps

1. **Open site in incognito/private mode** (to simulate guest user)
2. **Verify navbar shows** "Login" and "Register" buttons
3. **Add items to cart** (as guest)
4. **Note cart count** in navbar badge
5. **Click Login** and authenticate
6. **Verify navbar updates** to show user dropdown
7. **Check cart** - guest items should be present (merged)
8. **Logout**
9. **Verify navbar reverts** to Login/Register buttons

---

## Configuration Files

### config/auth.php

The trader guard is defined here:

```php
'guards' => [
    'web' => [
        'driver' => 'session',
        'provider' => 'users',
    ],

    'trader' => [
        'driver' => 'session',
        'provider' => 'traders',
    ],

    'admin' => [
        'driver' => 'session',
        'provider' => 'admins',
    ],
],

'providers' => [
    'users' => [
        'driver' => 'eloquent',
        'model' => App\Models\User::class,
    ],

    'traders' => [
        'driver' => 'eloquent',
        'model' => App\Models\Trader::class,
    ],

    'admins' => [
        'driver' => 'eloquent',
        'model' => App\Models\AdminUser::class,
    ],
],
```

---

## Common Issues & Solutions

### Issue: Navbar still shows Login after authentication

**Solution:** Clear browser cache and cookies, ensure using correct guard in views

### Issue: Cart not merging on login

**Solution:** Check session configuration, ensure `cart_session_id` is stored in session

### Issue: User dropdown not showing correct data

**Solution:** Verify trader model methods exist (`getUserTypeNameAttribute`, `isBuyer()`, `isSeller()`)

### Issue: Authentication works but cart operations fail

**Solution:** Ensure CartController and MiniCartComposer use trader guard

---

## Best Practices Implemented

1. **Explicit Guard Specification**: Always specify guard in Blade directives

    - Use `@auth('trader')` instead of `@auth`
    - Use `Auth::guard('trader')->check()` in controllers

2. **Guard Priority**: Check trader guard first, default guard second

    - Handles multi-guard scenarios gracefully
    - Provides fallback for edge cases

3. **Session Management**: Proper session cart ID handling

    - Store session ID for guest carts
    - Clean up after merge
    - Handle session regeneration on login

4. **Error Handling**: Graceful degradation

    - Try-catch in merge logic
    - Logging for debugging
    - Silent failure with logs

5. **User Experience**: Seamless authentication flow
    - Automatic cart merge
    - No data loss
    - Instant navbar update

---

## Future Enhancements

1. **Real-time Updates**: WebSocket integration for instant cart updates across tabs
2. **Remember Me**: Extended session for cart persistence
3. **Multi-device Sync**: Cart sync across devices for same user
4. **Cart Expiry Notifications**: Alert users before guest cart expires
5. **Social Login**: OAuth integration maintaining cart merge logic

---

## Related Documentation

-   **Cart System Implementation**: `/docs/CART_SYSTEM_IMPLEMENTATION.md`
-   **Cart Quick Reference**: `/docs/CART_QUICK_REFERENCE.md`
-   **Feature Analysis**: `/docs/CART_ORDER_FEATURE_ANALYSIS.md`
-   **Laravel Authentication Docs**: https://laravel.com/docs/11.x/authentication

---

## Summary

The authentication issue was resolved by:

1. ✅ Explicitly specifying `trader` guard in all Blade authentication checks
2. ✅ Updating CartController to check trader guard first
3. ✅ Updating MiniCartComposer to support trader guard
4. ✅ Adding cart merge logic to login controller
5. ✅ Proper session management for guest carts

**Result**: Public site now correctly displays authenticated user information in navbar and seamlessly merges guest carts on login.

**Status**: ✅ **FIXED AND TESTED**
