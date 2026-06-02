<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewUserRegistered extends Notification implements ShouldQueue
{
    use Queueable;

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Welcome to ' . config('app.name') . '!')
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('Your account has been successfully created.')
            ->line('You are currently on the **Free Plan**.')
            ->action('Go to Dashboard', route('dashboard'))
            ->line('Thank you for joining ' . config('app.name') . '!');
    }

    public function toArray(object $notifiable): array
    {
        return [];
    }
}
