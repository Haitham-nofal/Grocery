<?php

namespace App\Listeners;

use App\Events\UserRegistered;
use App\Models\NotificationPreference;
use App\Models\Setting;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class CreateDefaultSetting
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        
    }

    /**
     * Handle the event.
     */
    public function handle(UserRegistered $event): void
    {
        Setting::firstOrCreate(
            [
                'user_id' => $event->user->id,
            ],
            [
                'language' => 'en',
                'mode' => 'light',
                'order_updated' => true,
                'promotional_email' => true,
                'nutrition_insights' => true,
                'price_alerts' => true,
            ]
        );

        NotificationPreference::firstOrCreate(
            [
                'user_id' => $event->user->id,
            ],
            [
                'order_confirmation' => true,
                'order_shipped' => true,
                'delivery_updates' => true,
                'push_notifications' => true,
                'account_security_alerts' => true,
                'payment_billing_notifications' => true,
                'cart_reminders' => true,
                'out_of_stock_alerts' => true,
                'sms_notifications' => false,
                'email_notifications' => true,
            ]
        );
        }
}
