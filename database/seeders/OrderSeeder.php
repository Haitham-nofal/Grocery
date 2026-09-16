<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = ['pending', 'shipped', 'cancelled', 'returned', 'delivered'];
        $statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled', 'returned'];
        $fulfillmentTypes = ['Pick-Up', 'delivery'];
        $scheduleDelivery = ['deliver_now', 'deliver_later'];
        $deliverySpeeds = ['standard', 'priority'];
        $deliverySpeeds = ['standard', 'priority'];

        $products = DB::table('products')->get(['id', 'price']);
        $couponIds = DB::table('coupons')->pluck('id');
        $users = DB::table('users')->pluck('id');

        foreach ($users as $userId) {
            $orderCount = fake()->numberBetween(0, 4);

            for ($o = 0; $o < $orderCount; $o++) {
                $addressId = DB::table('addresses')->where('user_id', $userId)->inRandomOrder()->value('id');

                // pick 1-6 random products for this order
                $orderProducts = $products->random(min(fake()->numberBetween(1, 6), $products->count()));
                $orderProducts = is_iterable($orderProducts) ? collect($orderProducts) : collect([$orderProducts]);

                $subtotal = 0;
                $itemsData = [];

                foreach ($orderProducts as $product) {
                    $qty = fake()->numberBetween(1, 4);
                    $unitPrice = $product->price;
                    $subtotal += $unitPrice * $qty;

                    $itemsData[] = [
                        'product_id' => $product->id,
                        'quantity' => $qty,
                        'unit_price' => $unitPrice,
                    ];
                }

                $tax = round($subtotal * 0.14, 2); // 14% VAT (Egypt)
                $deliveryFee = fake()->randomFloat(2, 15, 40);
                $total = round($subtotal + $tax + $deliveryFee, 2);

                $orderId = DB::table('order')->insertGetId([
                    'user_id' => $userId,
                    'address_id' => $addressId, // nullable, e.g. null for Pick Up orders
                    'subtotal' => $subtotal,
                    'tax' => $tax,
                    'delivery_fee' => $deliveryFee,
                    'total' => $total,
                    'status' => fake()->randomElement($statuses),
                    'fulfillment_type' => fake()->randomElement($fulfillmentTypes),
                    'schedule_delivery' => fake()->randomElement($scheduleDelivery),
                    'delivery_speed' => fake()->randomElement($deliverySpeeds),
                    'coupon_id' => fake()->randomElement($couponIds->all()),
                    'created_at' => Carbon::now()->subDays(fake()->numberBetween(0, 120)),
                ]);

                foreach ($itemsData as $item) {
                    DB::table('order_items')->insert([
                        'product_id' => $item['product_id'],
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'order_id' => $orderId,
                    ]);
                }
            }
        }
    }
}
