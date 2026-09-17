<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $customerRoleId = DB::table('roles')->where('name', 'customer')->value('id');
        $adminRoleId = DB::table('roles')->where('name', 'admin')->value('id');

        // One admin account
        DB::table('users')->insert([
            'name' => 'Admin User',
            'avatar' => 'https://i.pravatar.cc/300?u=admin@grocery.test',
            'email' => 'admin@grocery.test',
            'phone' => '01000000000',
            'password' => Hash::make('password'),
            'role_id' => $adminRoleId,
            'mfa_enabled' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
        DB::table('users')->insert([
            'name' => 'Admin User',
            'email' => 'xooahmedoox21@gmail.com',
            'phone' => '0100000000',
            'password' => Hash::make('password'),
            'role_id' => $adminRoleId,
            'mfa_enabled' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // 25 customers
        for ($i = 1; $i <= 25; $i++) {
            DB::table('users')->insert([
                'name' => fake()->name(),
                'avatar' => 'https://i.pravatar.cc/300?u='.fake()->uuid(),
                'email' => fake()->unique()->safeEmail(),
                'phone' => '010'.fake()->unique()->numerify('########'),
                'password' => Hash::make('password'),
                'role_id' => $customerRoleId,
                'mfa_enabled' => false,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }
    }
}
