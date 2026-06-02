<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\User;
use App\Notifications\AdminNewSubscription;
use App\Notifications\SubscriptionCancelled;
use App\Notifications\SubscriptionCreated;
use Illuminate\Support\Facades\Notification;
use Laravel\Cashier\Http\Controllers\WebhookController as CashierWebhookController;

class WebhookController extends CashierWebhookController
{
    public function handleCustomerSubscriptionCreated(array $payload): void
    {
        parent::handleCustomerSubscriptionCreated($payload);

        $stripeCustomerId = $payload['data']['object']['customer'] ?? null;
        $stripePriceId = $payload['data']['object']['items']['data'][0]['price']['id'] ?? null;

        if (! $stripeCustomerId || ! $stripePriceId) {
            return;
        }

        $user = User::where('stripe_id', $stripeCustomerId)->first();
        $plan = Plan::where('stripe_price_id', $stripePriceId)->first();

        if ($user && $plan) {
            $user->notify(new SubscriptionCreated($plan->name, number_format($plan->price, 2)));

            Notification::route('mail', config('app.admin_email'))
                ->notify(new AdminNewSubscription(
                    $user->name,
                    $user->email,
                    $plan->name,
                    number_format($plan->price, 2)
                ));
        }
    }

    public function handleCustomerSubscriptionDeleted(array $payload): void
    {
        parent::handleCustomerSubscriptionDeleted($payload);

        $stripeCustomerId = $payload['data']['object']['customer'] ?? null;

        if (! $stripeCustomerId) {
            return;
        }

        $user = User::where('stripe_id', $stripeCustomerId)->first();
        $user?->notify(new SubscriptionCancelled);
    }
}
