<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminNewUser extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $userName,
        public string $userEmail
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('[' . config('app.name') . '] New user registered')
            ->line('A new user has registered.')
            ->line('**Name:** ' . $this->userName)
            ->line('**Email:** ' . $this->userEmail)
            ->action('View Users', route('admin.users'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'user_name' => $this->userName,
            'user_email' => $this->userEmail,
        ];
    }
}
