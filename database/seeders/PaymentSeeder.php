<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = ['pending', 'paid', 'failed', 'refunded'];
        $methods  = ['card', 'wallet', 'cash_on_delivery'];

        $orders = DB::table('order')->get(['id', 'user_id']);

        foreach ($orders as $order) {
            $paymentMethodId = DB::table('payment_methods')
                ->where('user_id', $order->user_id)
                ->inRandomOrder()
                ->value('id');

            DB::table('payments')->insert([
                'payment_method_id' => $paymentMethodId, // may be null -> paid with cash_on_delivery
                'method'            => fake()->randomElement($methods),
                'transaction_id'    => strtoupper(fake()->bothify('TXN-########')),
                'status'            => fake()->randomElement($statuses),
                'otp_verified'      => fake()->boolean(80),
                'order_id'          => $order->id,
            ]);
        }
    }
}
