<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Spatie\Health\ResultStores\ResultStore;

class HealthOverviewWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 10;

    protected int|string|array $columnSpan = 'full';

    protected function getStats(): array
    {
        $results = app(ResultStore::class)->latestResults();

        if (! $results) {
            return [
                Stat::make('Health', 'No data yet')
                    ->description('Run php artisan health:check')
                    ->color('gray'),
            ];
        }

        return $results->storedCheckResults->map(function ($result) {
            $color = match ($result->status) {
                'ok' => 'success',
                'warning' => 'warning',
                'crashed', 'failed' => 'danger',
                default => 'gray',
            };

            return Stat::make($result->label, ucfirst($result->status))
                ->description($result->shortSummary ?? '')
                ->color($color);
        })->toArray();
    }
}
