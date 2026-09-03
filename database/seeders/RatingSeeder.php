<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RatingSeeder extends Seeder
{
    public function run(): void
    {
        $comments = [
            'Great quality, will buy again!',
            'Fresh and delivered on time.',
            'Good product but packaging could be better.',
            'Exactly as described.',
            'Not bad, average quality.',
            'Excellent value for money.',
        ];

        $productIds = DB::table('products')->pluck('id');
        $userIds    = DB::table('users')->pluck('id');

        // seed roughly 150 ratings spread across random products/users
        for ($i = 0; $i < 150; $i++) {
            DB::table('ratings')->insert([
              'comment'    => fake()->randomElement($comments),
                'stars'      => fake()->numberBetween(1, 5),
                'product_id' => fake()->randomElement($productIds->all()),
                'user_id'    => fake()->randomElement($userIds->all()),
            ]);
        }
    }
}
