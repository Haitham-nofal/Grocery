<?php

namespace Database\Factories;

use App\Models\DeliveryPartnerProfile;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DeliveryPartnerProfile>
 */
class DeliveryPartnerProfileFactory extends Factory
{
    protected $model = DeliveryPartnerProfile::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state(function () {
                $role = Role::firstOrCreate(['name' => 'delivery_partner']);

                return ['role_id' => $role->id];
            }),
            'vehicle_type' => fake()->randomElement(['motorcycle', 'car', 'bicycle', 'van']),
            'vehicle_plate_number' => strtoupper(fake()->bothify('???-####')),
            'license_number' => fake()->numerify('DL-########'),
            'national_id' => fake()->numerify('##############'),
            'availability_status' => fake()->randomElement(['available', 'busy', 'offline']),
            'current_zone' => fake()->city(),
            'current_lat' => fake()->latitude(),
            'current_lng' => fake()->longitude(),
            'rating' => fake()->randomFloat(2, 3, 5),
            'completed_trips' => fake()->numberBetween(0, 500),
        ];
    }
}
