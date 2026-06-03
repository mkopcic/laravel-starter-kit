<?php

namespace App\Providers;

use App\Listeners\LogSuccessfulLogin;
use App\Listeners\LogSuccessfulLogout;
use App\Listeners\SendNewUserNotifications;
use App\Settings\MonitoringSettings;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Event;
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
        $this->registerEventListeners();
    }

    private function registerEventListeners(): void
    {
        Event::listen(Registered::class, SendNewUserNotifications::class);
        Event::listen(Login::class, LogSuccessfulLogin::class);
        Event::listen(Logout::class, LogSuccessfulLogout::class);
    }

    private function registerGates(): void
    {
        Gate::define('viewPulse', function ($user) {
            return $user->hasRole('Administrator')
                && app(MonitoringSettings::class)->pulse;
        });

        Gate::define('viewLogViewer', function ($user) {
            return $user->hasRole('Administrator')
                && app(MonitoringSettings::class)->logViewer;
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
