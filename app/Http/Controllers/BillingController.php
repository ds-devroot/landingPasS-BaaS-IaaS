<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Carbon;

class BillingController extends Controller
{
    /**
     * Display a listing of plans.
     */
    public function index()
    {
        return Inertia::render('Billing/Index', [
            'plans' => Plan::where('is_active', true)->get(),
            'currentSubscription' => auth()->user()->activeSubscription()->with('plan')->first(),
        ]);
    }

    /**
     * Handle plan subscription (Mock).
     */
    public function subscribe(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:plans,id',
        ]);

        $user = auth()->user();
        $plan = Plan::findOrFail($request->plan_id);

        // Deactivate old subscriptions
        $user->subscriptions()->update(['status' => 'cancelled']);

        // Create new subscription
        $subscription = Subscription::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'starts_at' => now(),
            'ends_at' => $plan->interval === 'month' ? now()->addMonth() : now()->addYear(),
            'status' => 'active',
        ]);

        // Create mock transaction
        Transaction::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'amount' => $plan->price,
            'currency' => 'IDR',
            'payment_method' => 'mock_gateway',
            'payment_status' => 'completed',
            'transaction_reference' => 'TXN-' . strtoupper(bin2hex(random_bytes(6))),
        ]);

        return redirect()->route('profile.edit')->with('status', 'subscription-updated');
    }
}
