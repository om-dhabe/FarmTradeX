<?php

namespace App\Http\Middleware;

use App\Models\Trader;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PreventBuyerFromAddingProducts
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if user is authenticated via trader guard
        if (Auth::guard('trader')->check()) {
            $trader = Auth::guard('trader')->user();

            // Check if the trader is a buyer (TYPE_BUYER)
            if ($trader->user_type == Trader::TYPE_BUYER) {
                $errorMessage = 'Access denied! Buyers cannot add products. To become a seller and add your products, please contact our admin team for account upgrade assistance.';

                // If it's an AJAX request, return JSON error
                if ($request->expectsJson() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $errorMessage,
                        'error' => 'Permission denied',
                        'contact_info' => [
                            'action' => 'Contact Admin',
                            'message' => 'Need to sell products? Contact admin to upgrade your account.'
                        ]
                    ], 403);
                }

                // For regular requests, try multiple redirect options
                try {
                    return redirect()->route('trader.dashboard')->with('error', $errorMessage);
                } catch (\Exception $e) {
                    // If trader.dashboard doesn't work, try alternatives
                    try {
                        return redirect('/trader/dashboard')->with('error', $errorMessage);
                    } catch (\Exception $e) {
                        return redirect('/dashboard')->with('error', $errorMessage);
                    }
                }
            }
        }

        return $next($request);
    }
}
