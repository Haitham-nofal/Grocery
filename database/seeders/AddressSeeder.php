<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AddressSeeder extends Seeder
{
    public function run(): void
    {
        $labels = ['Home', 'Work', 'Other'];
        $cities = ['Cairo', 'Giza', 'Alexandria', 'Tanta', 'Mansoura', 'Zagazig'];

        $userIds = DB::table('users')->pluck('id');

        foreach ($userIds as $userId) {
            $addressCount = fake()->numberBetween(1, 3);

            for ($i = 0; $i < $addressCount; $i++) {
                DB::table('addresses')->insert([
                    'user_id' => $userId,
                    'label' => $labels[$i] ?? fake()->randomElement($labels),
                    'address' => fake()->streetAddress(),
                    'city' => fake()->randomElement($cities),
                    'provenance' => fake()->randomElement($cities),
                    'postal_code' => fake()->postcode(),
                    'is_default' => $i === 0,
                    'time_slots_id' => 1,

                ]);
            }
        }
    }
}
