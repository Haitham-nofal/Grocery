<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        $types = ['card', 'wallet', 'cash_on_delivery'];
        $userIds = DB::table('users')->pluck('id');

        foreach ($userIds as $userId) {
            $methodCount = fake()->numberBetween(1, 2);

            for ($i = 0; $i < $methodCount; $i++) {
                $type = fake()->randomElement($types);

                DB::table('payment_methods')->insert([
                    'user_id'      => $userId,
                    'type'         => $type,
                    'stripe_token' => 'tok_' . fake()->regexify('[A-Za-z0-9]{24}'),
                    'last_four'    => fake()->numerify('####'),
                    'is_default'   => $i === 0,
                ]);
            }
        }
    }
}
