<?php

namespace App\Listeners;

use App\Notifications\AdminAuthActivity;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Notification;

class LogSuccessfulLogin
{
    public function handle(Login $event): void
    {
        $user = $event->user;
        $request = request();

        activity('auth')
            ->causedBy($user)
            ->withProperties([
                'ip' => $request?->ip(),
                'user_agent' => $request?->userAgent(),
                'guard' => $event->guard,
            ])
            ->log('logged in');

        if ($adminEmail = config('app.admin_email')) {
            Notification::route('mail', $adminEmail)->notify(new AdminAuthActivity(
                action: 'login',
                userName: $user->name ?? 'Unknown',
                userEmail: $user->email ?? 'unknown',
                time: now()->format('Y-m-d H:i:s'),
                ip: $request?->ip(),
                userAgent: $request?->userAgent(),
            ));
        }
    }
}
