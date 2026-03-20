<?php

namespace App\View\Composers;

use App\Models\Cart;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class MiniCartComposer
{
    /**
     * Bind data to the view.
     */
    public function compose(View $view): void
    {
        $cart = $this->getCart();

        if (!$cart || $cart->isEmpty()) {
            $view->with([
                'cartCount' => 0,
                'cartItems' => collect(),
                'cartSubtotal' => 0,
                'remainingItemsCount' => 0
            ]);
            return;
        }

        // Get last 3 items for mini cart
        $items = $cart->items()
            ->with(['product', 'inventory.consignment'])
            ->latest()
            ->take(3)
            ->get();

        $view->with([
            'cartCount' => $cart->getTotalItemsCount(),
            'cartItems' => $items,
            'cartSubtotal' => $cart->calculateSubtotal(),
            'remainingItemsCount' => max(0, $cart->getTotalItemsCount() - 3)
        ]);
    }

    /**
     * Get or create cart
     */
    protected function getCart(): ?Cart
    {
        // Check trader guard first (for public site users)
        if (Auth::guard('trader')->check()) {
            return Cart::where('user_id', Auth::guard('trader')->id())
                ->active()
                ->with('items')
                ->first();
        }

        // Check default guard (web) as fallback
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
}
