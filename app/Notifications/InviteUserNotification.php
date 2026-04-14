<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InviteUserNotification extends Notification
{
    use Queueable;

    public function __construct(private readonly string $rawToken)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = route('invite.accept.show', ['token' => $this->rawToken]);

        return (new MailMessage)
            ->subject('You are invited')
            ->line('You have been invited to manage the website.')
            ->action('Accept invitation', $url)
            ->line('If you did not expect this email, you can ignore it.');
    }
}

