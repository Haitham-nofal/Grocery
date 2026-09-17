<?php

namespace Database\Seeders;

use App\Models\TimeSlot;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TimeSlotsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
  TimeSlot::create([
    'name' => 'Morning',
    'start' => '08:00:00',
    'end' => '12:00:00',
    'default'=>true
]);

TimeSlot::create([
    'name' => 'Afternoon',
    'start' => '12:00:00',
    'end' => '17:00:00',
    'default'=>false
]);

TimeSlot::create([
    'name' => 'Evening',
    'start' => '17:00:00',
    'end' => '22:00:00',
    'default'=>false
]);
    }
}
