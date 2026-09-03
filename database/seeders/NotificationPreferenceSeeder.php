<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NotificationPreferenceSeeder extends Seeder
{
    public function run(): void
    {
       $userIds = DB::table('users')->pluck('id');

foreach ($userIds as $userId) {
    DB::table('notification_preference')->insert([
        'user_id'                        => $userId,
        'order_confirmation'              => true,
        'order_shipped'                   => true,
        'delivery_updates'                => fake()->boolean(85),
        'push_notifications'               => fake()->boolean(90),
        'account_security_alerts'          => true,
        'payment_billing_notifications'    => fake()->boolean(80),
        'cart_reminders'                    => fake()->boolean(60),
        'out_of_stock_alerts'               => fake()->boolean(50),
        'sms_notifications'                 => fake()->boolean(40),
        'email_notifications'               => fake()->boolean(85),
        'created_at'                         => now(),
        'updated_at'                         => now(),
    ]);
}
        }
    }

