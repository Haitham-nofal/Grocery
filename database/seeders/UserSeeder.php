<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. إنشاء حساب الآدمن وتعيين دور admin له
        $admin = User::create([
            'name' => 'Admin User',
            'avatar' => 'https://i.pravatar.cc/300?u=admin@grocery.test',
            'email' => 'admin@grocery.test',
            'phone' => '01000000000',
            'password' => Hash::make('password'),
            'mfa_enabled' => false,
        ]);
        $admin->assignRole('admin');
        // 2. إنشاء 25 عميل وتعيين دور customer لهم
        for ($i = 1; $i <= 25; $i++) {
            $customer = User::create([
                'name' => fake()->name(),
                'avatar' => 'https://i.pravatar.cc/300?u='.fake()->uuid(),
                'email' => fake()->unique()->safeEmail(),
                'phone' => '010'.fake()->unique()->numerify('########'),
                'password' => Hash::make('password'),
                'mfa_enabled' => false,
            ]);
            $customer->assignRole('customer');
        }
    }
}
