<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PreferredDeliveryTimeSeeder extends Seeder
{
    public function run(): void
    {
        $times = ['morning', 'afternoon', 'evening'];
        $userIds = DB::table('users')->pluck('id');

        foreach ($userIds as $userId) {
            // not every user has set a preference
            if (!fake()->boolean(70)) {
                continue;
            }

            DB::table('preferred_delivery_time')->insert([
                'user_id'        => $userId,
                'preferred_time' => fake()->randomElement($times),
            ]);
        }
    }
}
