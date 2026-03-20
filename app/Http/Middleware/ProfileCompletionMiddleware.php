<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ProfileCompletionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip middleware for non-authenticated users
        if (!auth('trader')->check()) {
            return $next($request);
        }

        $user = auth('trader')->user();

        // Skip if not a trader (could be admin or other user type)
        if (!$user instanceof \App\Models\Trader) {
            return $next($request);
        }

        // Refresh user data to get latest status from database
        $user->refresh();

        // Skip for logout routes
        if ($request->routeIs('logout')) {
            return $next($request);
        }

        // Skip for profile completion routes - let the controller handle approved users
        if ($request->routeIs('trader.profile-completion.*')) {
            return $next($request);
        }

        // Skip for API routes or AJAX requests that don't need redirect
        if ($request->expectsJson() || $request->ajax()) {
            return $next($request);
        }

        // If user can access dashboard, let them through (no restrictions)
        if ($user->canAccessDashboard()) {
            return $next($request);
        }

        // Check if user needs profile completion
        if ($user->needsProfileCompletion()) {
            // Redirect to profile completion page
            return redirect()->route('trader.profile-completion.show')
                ->with('message', 'Please complete your profile to access dashboard features.');
        }

        // Check if user is pending approval
        if ($user->isProfilePendingApproval()) {
            // Allow access only to profile status page
            if (!$request->routeIs('trader.profile-completion.status')) {
                return redirect()->route('trader.profile-completion.status')
                    ->with('message', 'Your profile is under review. Please wait for admin approval.');
            }
        }

        return $next($request);
    }
}
