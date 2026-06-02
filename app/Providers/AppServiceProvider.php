<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Spatie\Health\Checks\Checks\CacheCheck;
use Spatie\Health\Checks\Checks\DatabaseCheck;
use Spatie\Health\Checks\Checks\EnvironmentCheck;
use Spatie\Health\Checks\Checks\OptimizedAppCheck;
use Spatie\Health\Checks\Checks\QueueCheck;
use Spatie\Health\Facades\Health;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        $this->registerGates();
        $this->registerHealthChecks();
    }

    private function registerGates(): void
    {
        Gate::define('viewPulse', function ($user) {
            return $user->hasRole('Administrator');
        });

        Gate::define('viewLogViewer', function ($user) {
            return $user->hasRole('Administrator');
        });
    }

    private function registerHealthChecks(): void
    {
        Health::checks([
            DatabaseCheck::new(),
            CacheCheck::new(),
            EnvironmentCheck::new(),
            OptimizedAppCheck::new(),
            QueueCheck::new(),
        ]);
    }
}
