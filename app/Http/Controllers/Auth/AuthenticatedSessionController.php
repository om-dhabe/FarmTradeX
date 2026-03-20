<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use App\Models\Trader;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Authenticate using the trader guard
        $request->authenticate();

        $request->session()->regenerate();

        /** @var Trader|null $trader */
        $trader = Auth::guard('trader')->user();

        // Merge guest cart to user cart if exists
        if ($trader instanceof Trader && $request->session()->has('cart_session_id')) {
            $this->mergeGuestCart($request->session()->get('cart_session_id'), $trader->id);
            $request->session()->forget('cart_session_id');
        }

        // Redirect based on trader role (buyer/seller/both)
        if ($trader instanceof Trader) {
            // All traders use the unified dashboard now
            return redirect()->intended(route('dashboard', absolute: false));
        }

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Merge guest cart to authenticated user cart
     */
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
            Log::error('Failed to merge guest cart on login: ' . $e->getMessage());
        }
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Logout the trader guard session
        Auth::guard('trader')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
