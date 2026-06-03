<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminAuthActivity extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $action,
        public string $userName,
        public string $userEmail,
        public string $time,
        public ?string $ip = null,
        public ?string $userAgent = null,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $label = $this->action === 'login' ? 'signed in' : 'signed out';

        return (new MailMessage)
            ->subject('['.config('app.name').'] '.$this->userName.' '.$label)
            ->view('emails.admin-auth-activity', [
                'action' => $this->action,
                'userName' => $this->userName,
                'userEmail' => $this->userEmail,
                'time' => $this->time,
                'ip' => $this->ip,
                'userAgent' => $this->userAgent,
            ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'action' => $this->action,
            'user_email' => $this->userEmail,
        ];
    }
}
