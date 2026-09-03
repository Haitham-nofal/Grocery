<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DeliveryPartnerSeeder extends Seeder
{
    public function run(): void
    {
        $vehicleTypes = ['motorbike', 'car', 'bicycle', 'van'];
        $statuses     = ['available', 'busy', 'offline'];

        for ($i = 0; $i < 10; $i++) {
            DB::table('delivery_partners')->insert([
                'name'         => fake()->name(),
                'phone'        => '011' . fake()->unique()->numerify('########'),
                'vehicle_type' => fake()->randomElement($vehicleTypes),
                'status'       => fake()->randomElement($statuses),
            ]);
        }
    }
}
