<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SubscriptionCancelled extends Notification implements ShouldQueue
{
    use Queueable;

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your subscription has been cancelled')
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('Your subscription has been cancelled.')
            ->line('You will retain access until the end of your current billing period.')
            ->action('Reactivate Subscription', route('subscription.pricing'))
            ->line('We hope to see you again soon.');
    }

    public function toArray(object $notifiable): array
    {
        return [];
    }
}
