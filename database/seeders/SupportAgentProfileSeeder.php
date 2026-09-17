<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\SupportAgentProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SupportAgentProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role = Role::firstOrCreate(['name' => 'support_agent']);

        $agents = [
            [
                'name' => 'Nourhan Samir',
                'email' => 'nourhan.support@grocery.test',
                'phone' => '01066667788',
                'department' => 'complaints',
                'max_concurrent_chats' => 4,
                'status' => 'available',
                'shift_start' => '09:00:00',
                'shift_end' => '17:00:00',
                'internal_extension' => 'EXT-201',
            ],
            [
                'name' => 'Sara El-Sayed',
                'email' => 'sara.support@grocery.test',
                'phone' => '01077778899',
                'department' => 'orders',
                'max_concurrent_chats' => 5,
                'status' => 'busy',
                'shift_start' => '08:00:00',
                'shift_end' => '16:00:00',
                'internal_extension' => 'EXT-202',
            ],
            [
                'name' => 'Hazem Mansour',
                'email' => 'hazem.support@grocery.test',
                'phone' => '01088889900',
                'department' => 'billing',
                'max_concurrent_chats' => 3,
                'status' => 'away',
                'shift_start' => '12:00:00',
                'shift_end' => '20:00:00',
                'internal_extension' => 'EXT-203',
            ],
            [
                'name' => 'Dina Fikry',
                'email' => 'dina.support@grocery.test',
                'phone' => '01099990011',
                'department' => 'general',
                'max_concurrent_chats' => 4,
                'status' => 'available',
                'shift_start' => '16:00:00',
                'shift_end' => '00:00:00',
                'internal_extension' => 'EXT-204',
            ],
        ];

        foreach ($agents as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'phone' => $data['phone'],
                    'password' => Hash::make('password'),

                    'mfa_enabled' => false,
                ]
            );
            $user->assignRole('support_agent');

            SupportAgentProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'department' => $data['department'],
                    'max_concurrent_chats' => $data['max_concurrent_chats'],
                    'status' => $data['status'],
                    'shift_start' => $data['shift_start'],
                    'shift_end' => $data['shift_end'],
                    'internal_extension' => $data['internal_extension'],
                ]
            );
        }
    }
}
