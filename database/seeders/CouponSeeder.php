<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        $coupons = [
            ['code' => 'WELCOME10', 'discount_type' => 'percentage', 'discount_value' => 10],
            ['code' => 'SAVE20',    'discount_type' => 'percentage', 'discount_value' => 20],
            ['code' => 'FLAT50',    'discount_type' => 'fixed',      'discount_value' => 50],
            ['code' => 'FREESHIP',  'discount_type' => 'fixed',      'discount_value' => 30],
            ['code' => 'RAMADAN15', 'discount_type' => 'percentage', 'discount_value' => 15],
        ];

        foreach ($coupons as $coupon) {
            DB::table('coupons')->insert([
                'code'           => $coupon['code'],
                'discount_type'  => $coupon['discount_type'],
                'discount_value' => $coupon['discount_value'],
                'expires_at'     => Carbon::now()->addDays(fake()->numberBetween(10, 90)),
            ]);
        }
    }
}
