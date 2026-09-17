<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RegistrationOtpNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public readonly string $otp,
        public readonly string $channel = 'email',
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        if ($this->channel === 'email' && ! empty($notifiable->email)) {
            return ['mail'];
        }

        return [];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your Registration Verification Code')
            ->greeting('Welcome to Grocery App!')
            ->line("Your 4-digit verification code is: {$this->otp}")
            ->line('This code expires in 10 minutes and can only be used once.')
            ->line('If you did not create an account, you can safely ignore this email.');
    }
}
