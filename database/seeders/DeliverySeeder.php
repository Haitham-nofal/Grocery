<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DeliverySeeder extends Seeder
{
    public function run(): void
    {
        $types = ['standard', 'express'];
        $statuses = ['assigned', 'picked_up', 'on_the_way', 'delivered', 'failed'];

        $orders = DB::table('order')
            ->where('fulfillment_type', 'delivery')
            ->get(['id', 'user_id']);

        foreach ($orders as $order) {
            DB::table('deliveries')->insert([
                'order_id' => $order->id,
                'user_id' => $order->user_id,
                'type' => fake()->randomElement($types),
                'status' => fake()->randomElement($statuses),
                'eta' => Carbon::now()->addMinutes(fake()->numberBetween(15, 90)),
                'current_lat' => fake()->latitude(29.9, 31.5),
                'current_lng' => fake()->longitude(30.5, 31.5),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }
    }
}
