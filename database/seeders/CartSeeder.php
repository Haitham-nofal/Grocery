<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CartSeeder extends Seeder
{
    public function run(): void
    {
        $productIds = DB::table('products')->pluck('id');
        // give roughly 60% of users an active cart
        $userIds = DB::table('users')->inRandomOrder()->pluck('id')
            ->take((int) (DB::table('users')->count() * 0.6));

        foreach ($userIds as $userId) {
            $cartId = DB::table('cart')->insertGetId([
               'created_at' => Carbon::now()->subDays(fake()->numberBetween(0, 15)),
                'user_id'   => $userId,
            ]);

            $itemCount = fake()->numberBetween(1, 5);
            $randomProducts = $productIds->random(min($itemCount, $productIds->count()));

            foreach ((is_iterable($randomProducts) ? $randomProducts : [$randomProducts]) as $productId) {
                DB::table('cart_items')->insert([
                    'product_id' => $productId,
                    'quantity'   => fake()->numberBetween(1, 5),
                    'cart_id'    => $cartId,
                ]);
            }
        }
    }
}
