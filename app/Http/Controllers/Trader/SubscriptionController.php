<?php

namespace App\Http\Controllers\Trader;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SubscriptionController extends Controller
{
    /**
     * Display subscription plans
     */
    public function plans()
    {
        $trader = Auth::guard('trader')->user();

        // Get all active plans
        $plans = SubscriptionPlan::active()
            ->orderBy('price', 'asc')
            ->get();

        // Get trader's current subscription
        $currentSubscription = Subscription::where('trader_id', $trader->id)
            ->active()
            ->with('plan')
            ->first();

        return view('trader.subscriptions.plans', compact('plans', 'currentSubscription'));
    }

    /**
     * Show checkout page for a plan
     */
    public function checkout($planId)
    {
        $trader = Auth::guard('trader')->user();

        // Get the plan
        $plan = SubscriptionPlan::active()->findOrFail($planId);

        // Check if trader already has an active subscription
        $activeSubscription = Subscription::where('trader_id', $trader->id)
            ->active()
            ->first();

        if ($activeSubscription) {
            return redirect()->route('trader.subscriptions.status')
                ->with('info', 'You already have an active subscription. Please wait for it to expire or cancel it first.');
        }

        return view('trader.subscriptions.checkout', compact('plan'));
    }

    /**
     * Process subscription purchase
     */
    public function purchase(Request $request, $planId)
    {
        $request->validate([
            'payment_method' => 'required|in:online,offline',
            'payment_reference' => 'required_if:payment_method,offline|string|max:255',
        ]);

        $trader = Auth::guard('trader')->user();
        $plan = SubscriptionPlan::active()->findOrFail($planId);

        // Check if trader already has an active subscription
        $activeSubscription = Subscription::where('trader_id', $trader->id)
            ->active()
            ->first();

        if ($activeSubscription) {
            return back()->with('error', 'You already have an active subscription.');
        }

        DB::beginTransaction();
        try {
            // Create subscription
            $subscription = Subscription::create([
                'trader_id' => $trader->id,
                'subscription_plan_id' => $plan->id,
                'starts_at' => now(),
                'expires_at' => now()->addDays($plan->duration_days),
                'status' => $request->payment_method === 'online' ? 'active' : 'pending',
                'amount_paid' => $plan->price,
                'payment_reference' => $request->payment_reference ?? 'ONLINE-' . time(),
            ]);

            DB::commit();

            if ($request->payment_method === 'online') {
                // In production, integrate with payment gateway here
                return redirect()->route('trader.subscriptions.status')
                    ->with('success', 'Subscription activated successfully!');
            } else {
                return redirect()->route('trader.subscriptions.status')
                    ->with('info', 'Subscription created. Please complete the payment. Admin will activate after verification.');
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to create subscription: ' . $e->getMessage());
        }
    }

    /**
     * Show current subscription status
     */
    public function status()
    {
        $trader = Auth::guard('trader')->user();

        // Get current subscription
        $currentSubscription = Subscription::where('trader_id', $trader->id)
            ->with('plan')
            ->orderBy('created_at', 'desc')
            ->first();

        // Get subscription history
        $subscriptionHistory = Subscription::where('trader_id', $trader->id)
            ->with('plan')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('trader.subscriptions.status', compact('currentSubscription', 'subscriptionHistory'));
    }

    /**
     * Renew subscription
     */
    public function renew(Request $request)
    {
        $trader = Auth::guard('trader')->user();

        $currentSubscription = Subscription::where('trader_id', $trader->id)
            ->with('plan')
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$currentSubscription) {
            return redirect()->route('trader.subscriptions.plans')
                ->with('info', 'Please select a subscription plan.');
        }

        // Redirect to checkout with the same plan
        return redirect()->route('trader.subscriptions.checkout', $currentSubscription->plan->id);
    }

    /**
     * Cancel subscription
     */
    public function cancel(Request $request)
    {
        $request->validate([
            'cancellation_reason' => 'required|string|max:500',
        ]);

        $trader = Auth::guard('trader')->user();

        $subscription = Subscription::where('trader_id', $trader->id)
            ->active()
            ->first();

        if (!$subscription) {
            return back()->with('error', 'No active subscription found.');
        }

        DB::beginTransaction();
        try {
            $subscription->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancellation_reason' => $request->cancellation_reason,
            ]);

            DB::commit();

            return redirect()->route('trader.subscriptions.status')
                ->with('success', 'Subscription cancelled successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to cancel subscription: ' . $e->getMessage());
        }
    }

    /**
     * Show subscription details
     */
    public function show($id)
    {
        $trader = Auth::guard('trader')->user();

        $subscription = Subscription::where('trader_id', $trader->id)
            ->with('plan')
            ->findOrFail($id);

        return view('trader.subscriptions.show', compact('subscription'));
    }
}
