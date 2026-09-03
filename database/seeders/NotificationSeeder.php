<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            ['type' => 'order',    'title' => 'Order Confirmed',   'body' => 'Your order has been confirmed and is being prepared.'],
            ['type' => 'order',    'title' => 'Order Delivered',   'body' => 'Your order has been delivered. Enjoy!'],
            ['type' => 'promo',    'title' => 'Special Offer',     'body' => 'Get 20% off on fruits & vegetables this week only.'],
            ['type' => 'security', 'title' => 'New Login Detected','body' => 'We noticed a new login to your account.'],
            ['type' => 'cart',     'title' => 'Items in Your Cart','body' => 'You left some items in your cart. Complete your order now!'],
        ];

        $userIds = DB::table('users')->pluck('id');

        foreach ($userIds as $userId) {
            $count = fake()->numberBetween(1, 6);

            for ($i = 0; $i < $count; $i++) {
                $template = fake()->randomElement($templates);

                DB::table('notifications')->insert([
                    'title'     => $template['title'],
                    'body'      => $template['body'],
                    'type'      => $template['type'],
                    'read'      => fake()->boolean(60),
                   'created_at' => Carbon::now()->subDays(fake()->numberBetween(0, 60)),
                    'user_id'   => $userId,
                ]);
            }
        }
    }
}
