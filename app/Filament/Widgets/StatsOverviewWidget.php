<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseStatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Laravel\Cashier\Subscription;

class StatsOverviewWidget extends BaseStatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('Total Users', User::count())
                ->description('Registered accounts')
                ->color('primary'),

            Stat::make('Active Subscriptions', Subscription::where('stripe_status', 'active')->count())
                ->description('Paying customers')
                ->color('success'),

            Stat::make('New Users (30d)', User::where('created_at', '>=', now()->subDays(30))->count())
                ->description('Last 30 days')
                ->color('info'),
        ];
    }
}
