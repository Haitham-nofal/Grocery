<?php

namespace Database\Factories;

use App\Models\Role;
use App\Models\SupportAgentProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SupportAgentProfile>
 */
class SupportAgentProfileFactory extends Factory
{
    protected $model = SupportAgentProfile::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state(function () {
                $role = Role::firstOrCreate(['name' => 'support_agent']);

                return ['role_id' => $role->id];
            }),
            'department' => fake()->randomElement(['general', 'complaints', 'orders', 'billing']),
            'max_concurrent_chats' => fake()->numberBetween(2, 5),
            'status' => fake()->randomElement(['available', 'busy', 'away', 'offline']),
            'shift_start' => '09:00:00',
            'shift_end' => '17:00:00',
            'internal_extension' => fake()->numerify('EXT-####'),
        ];
    }
}
