<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProductViewSeeder extends Seeder
{
    public function run(): void
    {
        $productIds = DB::table('products')->pluck('id');
        $userIds    = DB::table('users')->pluck('id');

        // simulate ~400 browsing events
        for ($i = 0; $i < 400; $i++) {
            DB::table('product_views')->insert([
                'product_id' => fake()->randomElement($productIds->all()),
                'viewed_at'  => Carbon::now()->subMinutes(fake()->numberBetween(0, 43200)), // up to 30 days back
                'user_id'    => fake()->randomElement($userIds->all()),
            ]);
        }
    }
}
