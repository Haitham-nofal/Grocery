<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PasswordResetOtpNotification extends Notification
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
            ->subject('Your Password Reset Verification Code')
            ->greeting('Password Reset Request')
            ->line("Your 4-digit verification code is: {$this->otp}")
            ->line('This code expires in 10 minutes and can only be used once.')
            ->line('If you did not request a password reset, you can safely ignore this email.');
    }
}
