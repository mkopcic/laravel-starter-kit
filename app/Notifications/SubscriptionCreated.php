<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SubscriptionCreated extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $planName,
        public string $price
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Subscription activated — ' . $this->planName)
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('Your **' . $this->planName . '** subscription is now active.')
            ->line('**Price:** €' . $this->price . '/month')
            ->action('Manage Subscription', route('subscription.manage'))
            ->line('Thank you for subscribing!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'plan_name' => $this->planName,
            'price' => $this->price,
        ];
    }
}
