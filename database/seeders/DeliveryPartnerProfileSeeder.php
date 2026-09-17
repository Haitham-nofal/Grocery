<?php

namespace Database\Seeders;

use App\Models\DeliveryPartnerProfile;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DeliveryPartnerProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role = Role::firstOrCreate(['name' => 'delivery_partner']);

        $drivers = [
            [
                'name' => 'Ahmed Hassan',
                'email' => 'ahmed.driver@grocery.test',
                'phone' => '01011112233',
                'vehicle_type' => 'motorcycle',
                'vehicle_plate_number' => 'ABC-1234',
                'license_number' => 'DL-1002001',
                'national_id' => '29501011234567',
                'availability_status' => 'available',
                'current_zone' => 'New Cairo - 5th Settlement',
                'current_lat' => 30.0131,
                'current_lng' => 31.4289,
                'rating' => 4.95,
                'completed_trips' => 312,
            ],
            [
                'name' => 'Mahmoud Saeed',
                'email' => 'mahmoud.driver@grocery.test',
                'phone' => '01022223344',
                'vehicle_type' => 'car',
                'vehicle_plate_number' => 'XYZ-5678',
                'license_number' => 'DL-1002002',
                'national_id' => '29602021234568',
                'availability_status' => 'busy',
                'current_zone' => 'Nasr City',
                'current_lat' => 30.0626,
                'current_lng' => 31.3468,
                'rating' => 4.80,
                'completed_trips' => 195,
            ],
            [
                'name' => 'Tarek Mostafa',
                'email' => 'tarek.driver@grocery.test',
                'phone' => '01033334455',
                'vehicle_type' => 'motorcycle',
                'vehicle_plate_number' => 'QWE-9012',
                'license_number' => 'DL-1002003',
                'national_id' => '29703031234569',
                'availability_status' => 'available',
                'current_zone' => 'Maadi - Degla',
                'current_lat' => 29.9602,
                'current_lng' => 31.2844,
                'rating' => 4.90,
                'completed_trips' => 420,
            ],
            [
                'name' => 'Omar Khaled',
                'email' => 'omar.driver@grocery.test',
                'phone' => '01044445566',
                'vehicle_type' => 'van',
                'vehicle_plate_number' => 'VAN-3456',
                'license_number' => 'DL-1002004',
                'national_id' => '29404041234570',
                'availability_status' => 'offline',
                'current_zone' => 'Sheikh Zayed',
                'current_lat' => 30.0444,
                'current_lng' => 30.9833,
                'rating' => 4.75,
                'completed_trips' => 88,
            ],
            [
                'name' => 'Kareem Nabil',
                'email' => 'kareem.driver@grocery.test',
                'phone' => '01055556677',
                'vehicle_type' => 'motorcycle',
                'vehicle_plate_number' => 'KRM-7890',
                'license_number' => 'DL-1002005',
                'national_id' => '29805051234571',
                'availability_status' => 'available',
                'current_zone' => 'Heliopolis - Korba',
                'current_lat' => 30.0890,
                'current_lng' => 31.3285,
                'rating' => 5.00,
                'completed_trips' => 510,
            ],
        ];

        foreach ($drivers as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'phone' => $data['phone'],
                    'password' => Hash::make('password'),
                    'mfa_enabled' => false,
                ]

            );
            $user->assignRole('delivery_partner');
            DeliveryPartnerProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'vehicle_type' => $data['vehicle_type'],
                    'vehicle_plate_number' => $data['vehicle_plate_number'],
                    'license_number' => $data['license_number'],
                    'national_id' => $data['national_id'],
                    'availability_status' => $data['availability_status'],
                    'current_zone' => $data['current_zone'],
                    'current_lat' => $data['current_lat'],
                    'current_lng' => $data['current_lng'],
                    'rating' => $data['rating'],
                    'completed_trips' => $data['completed_trips'],
                ]
            );
        }
    }
}
