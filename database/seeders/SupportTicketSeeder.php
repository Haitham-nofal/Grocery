<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SupportTicketSeeder extends Seeder
{
    public function run(): void
    {
        $channels = ['chat', 'email', 'phone'];
        $statuses = ['open', 'in_progress', 'resolved', 'closed'];
        $subjects = [
            'Order not delivered',
            'Wrong item received',
            'Refund request',
            'Payment issue',
            'Product quality complaint',
            'Account access issue',
        ];

        // pull orders together with their owning user
        $orders = DB::table('order')->inRandomOrder()->limit(60)->get(['id', 'user_id']);

        foreach ($orders as $order) {
            // not every order has a support ticket
            if (!fake()->boolean(40)) {
                continue;
            }

            DB::table('support_tickets')->insert([
                'user_id'   => $order->user_id,
                'order_id'  => $order->id,
                'channel'   => fake()->randomElement($channels),
                'status'    => fake()->randomElement($statuses),
                'subject'   => fake()->randomElement($subjects),
              'created_at' => Carbon::now()->subDays(fake()->numberBetween(0, 45)),
            ]);
        }
    }
}
