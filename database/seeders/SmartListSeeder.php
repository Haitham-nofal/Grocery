<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SmartListSeeder extends Seeder
{
    public function run(): void
    {
        $listNames = ['Weekly Groceries', 'Monthly Essentials', 'Party Shopping', 'Breakfast Items', 'Ramadan List'];
        $productIds = DB::table('products')->pluck('id');

        $userIds = DB::table('users')->inRandomOrder()->pluck('id')
            ->take((int) (DB::table('users')->count() * 0.4));

        foreach ($userIds as $userId) {
            $listId = DB::table('smart_lists')->insertGetId([
                'user_id' => $userId,
                'name'    => fake()->randomElement($listNames),
            ]);

            $itemCount = fake()->numberBetween(2, 6);
            $randomProducts = $productIds->random(min($itemCount, $productIds->count()));

            foreach ((is_iterable($randomProducts) ? $randomProducts : [$randomProducts]) as $productId) {
                DB::table('smart_list_items')->insert([
                    'product_id'    => $productId,
                    'quantity'      => fake()->numberBetween(1, 4),
                    'smart_list_id' => $listId,
                ]);
            }
        }
    }
}
