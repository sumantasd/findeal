<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminResetPasswordNotification extends Notification
{
    use Queueable;

    public string $resetUrl;

    public function __construct(string $resetUrl)
    {
        $this->resetUrl = $resetUrl;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('FINDEAL Security – Administrator Password Reset Request')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('You are receiving this email because we received an administrator password reset request for your FINDEAL account.')
            ->action('Reset Administrator Password', $this->resetUrl)
            ->line('This password reset link will expire in 60 minutes.')
            ->line('If you did not request a password reset, no further action is required. Your account remains completely secure.')
            ->salutation('Regards, FINDEAL Security Team');
    }
}

