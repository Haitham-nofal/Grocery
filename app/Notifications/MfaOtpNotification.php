<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MfaOtpNotification extends Notification
{
    public function __construct(public readonly string $otp) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your login verification code')
            ->greeting('Login verification')
            ->line("Your verification code is: {$this->otp}")
            ->line('This code expires in 3 minutes and can only be used once.')
            ->line('If you did not request this code, you can safely ignore this email.');
    }
}
