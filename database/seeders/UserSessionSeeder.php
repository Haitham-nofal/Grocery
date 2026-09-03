<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class UserSessionSeeder extends Seeder
{
    public function run(): void
    {
        $devices = ['iPhone 14 Pro', 'Samsung Galaxy S23', 'iPad Air', 'Chrome on Windows', 'Safari on macOS'];

        $userIds = DB::table('users')->pluck('id');

        foreach ($userIds as $userId) {
            $sessionCount = fake()->numberBetween(1, 3);

            for ($i = 0; $i < $sessionCount; $i++) {
                DB::table('user_sessions')->insert([
                    'device_name' => fake()->randomElement($devices),
                    'ip_address'  => fake()->ipv4(),
                    'is_current'  => $i === 0,
                    'last_active' => Carbon::now()->subMinutes(fake()->numberBetween(0, 10000)),
                    'user_id'     => $userId,
                ]);
            }
        }
    }
}
