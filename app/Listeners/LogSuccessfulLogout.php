<?php

namespace App\Listeners;

use App\Notifications\AdminAuthActivity;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Notification;

class LogSuccessfulLogout
{
    public function handle(Logout $event): void
    {
        $user = $event->user;

        if (! $user) {
            return;
        }

        $request = request();

        activity('auth')
            ->causedBy($user)
            ->withProperties([
                'ip' => $request?->ip(),
                'user_agent' => $request?->userAgent(),
                'guard' => $event->guard,
            ])
            ->log('logged out');

        if ($adminEmail = config('app.admin_email')) {
            Notification::route('mail', $adminEmail)->notify(new AdminAuthActivity(
                action: 'logout',
                userName: $user->name ?? 'Unknown',
                userEmail: $user->email ?? 'unknown',
                time: now()->format('Y-m-d H:i:s'),
                ip: $request?->ip(),
                userAgent: $request?->userAgent(),
            ));
        }
    }
}
