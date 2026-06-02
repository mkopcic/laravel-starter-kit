<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Free',
                'slug' => 'free',
                'stripe_price_id' => null,
                'price' => 0.00,
                'billing_period' => 'monthly',
                'max_seats' => 1,
                'api_access' => false,
                'priority_support' => false,
                'whitelabel' => false,
                'is_active' => true,
                'description' => 'Get started for free',
                'features' => ['1 seat', 'Basic features', 'Community support'],
                'sort_order' => 1,
            ],
            [
                'name' => 'Pro',
                'slug' => 'pro',
                'stripe_price_id' => null,
                'price' => 9.99,
                'billing_period' => 'monthly',
                'max_seats' => 5,
                'api_access' => false,
                'priority_support' => true,
                'whitelabel' => false,
                'is_active' => true,
                'description' => 'For growing teams',
                'features' => ['5 seats', 'All features', 'Priority support', 'Advanced reporting'],
                'sort_order' => 2,
            ],
            [
                'name' => 'Enterprise',
                'slug' => 'enterprise',
                'stripe_price_id' => null,
                'price' => 29.99,
                'billing_period' => 'monthly',
                'max_seats' => null,
                'api_access' => true,
                'priority_support' => true,
                'whitelabel' => true,
                'is_active' => true,
                'description' => 'For large organisations',
                'features' => ['Unlimited seats', 'API access', 'Whitelabel', 'SLA', 'Dedicated support'],
                'sort_order' => 3,
            ],
        ];

        foreach ($plans as $plan) {
            Plan::updateOrCreate(['slug' => $plan['slug']], $plan);
        }
    }
}
