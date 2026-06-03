<?php

namespace App\Listeners;

use App\Models\User;
use App\Notifications\AdminNewUser;
use App\Notifications\NewUserRegistered;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Notification;

class SendNewUserNotifications
{
    public function handle(Registered $event): void
    {
        $user = $event->user;

        if ($user instanceof User) {
            $user->notify(new NewUserRegistered);
        }

        if ($adminEmail = config('app.admin_email')) {
            Notification::route('mail', $adminEmail)
                ->notify(new AdminNewUser($user->name, $user->email));
        }
    }
}
