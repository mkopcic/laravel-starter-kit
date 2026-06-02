<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminNewSubscription extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $userName,
        public string $userEmail,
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
            ->subject('[' . config('app.name') . '] New subscription')
            ->line('A new subscription has been activated.')
            ->line('**User:** ' . $this->userName . ' (' . $this->userEmail . ')')
            ->line('**Plan:** ' . $this->planName)
            ->line('**Price:** €' . $this->price . '/month')
            ->action('View Subscriptions', route('admin.users'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'user_name' => $this->userName,
            'user_email' => $this->userEmail,
            'plan_name' => $this->planName,
            'price' => $this->price,
        ];
    }
}
