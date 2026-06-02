<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Notifications\AdminNewSubscription;
use App\Notifications\SubscriptionCreated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class SubscriptionController extends Controller
{
    public function checkout(Request $request)
    {
        $request->validate(['plan_id' => 'required|exists:plans,id']);

        $plan = Plan::findOrFail($request->plan_id);

        if ($plan->isFree()) {
            return redirect()->route('subscription.manage')->with('error', 'Free plan does not require checkout.');
        }

        if (! $plan->stripe_price_id) {
            return redirect()->route('subscription.pricing')->with('error', 'This plan is not yet available for purchase.');
        }

        return $request->user()
            ->newSubscription('default', $plan->stripe_price_id)
            ->checkout([
                'success_url' => route('subscription.success'),
                'cancel_url' => route('subscription.cancel'),
            ]);
    }

    public function success(Request $request)
    {
        $sessionId = $request->query('session_id');

        if ($sessionId && ! $request->user()->subscribed('default')) {
            $stripe = new \Stripe\StripeClient(config('cashier.secret'));
            $session = $stripe->checkout->sessions->retrieve($sessionId);

            if ($session->status === 'complete') {
                $subscription = $stripe->subscriptions->retrieve($session->subscription);

                $request->user()->subscriptions()->create([
                    'type' => 'default',
                    'stripe_id' => $subscription->id,
                    'stripe_status' => $subscription->status,
                    'stripe_price' => $subscription->items->data[0]->price->id,
                    'quantity' => $subscription->items->data[0]->quantity,
                    'trial_ends_at' => $subscription->trial_end ? now()->createFromTimestamp($subscription->trial_end) : null,
                    'ends_at' => null,
                ]);

                $plan = Plan::where('stripe_price_id', $subscription->items->data[0]->price->id)->first();

                if ($plan) {
                    $request->user()->notify(new SubscriptionCreated($plan->name, number_format($plan->price, 2)));

                    Notification::route('mail', config('app.admin_email'))
                        ->notify(new AdminNewSubscription(
                            $request->user()->name,
                            $request->user()->email,
                            $plan->name,
                            number_format($plan->price, 2)
                        ));
                }
            }
        }

        return redirect()->route('subscription.manage')->with('success', 'Subscription activated successfully!');
    }

    public function cancel(Request $request)
    {
        return redirect()->route('subscription.pricing')->with('info', 'Checkout cancelled.');
    }

    public function resume(Request $request)
    {
        $request->user()->subscription('default')->resume();

        return redirect()->route('subscription.manage')->with('success', 'Subscription resumed successfully!');
    }

    public function billingPortal(Request $request)
    {
        return $request->user()->redirectToBillingPortal(route('subscription.manage'));
    }
}
