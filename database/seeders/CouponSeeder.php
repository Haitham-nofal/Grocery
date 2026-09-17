<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        $coupons = [
            [
                'prefix' => 'WELCOME10',
                'discount_type' => 'percentage',
                'discount_value' => 10,
            ],
            [
                'prefix' => 'SAVE20',
                'discount_type' => 'percentage',
                'discount_value' => 20,
            ],
            [
                'prefix' => 'FLAT50',
                'discount_type' => 'fixed',
                'discount_value' => 50,
            ],
        ];

        User::query()
            ->select('id')
            ->each(function ($user) use ($coupons) {

                foreach ($coupons as $coupon) {

                    DB::table('coupons')->insert([
                        'user_id' => $user->id,

                        'code' => $coupon['prefix'] . '-' . $user->id,

                        'discount_type' => $coupon['discount_type'],

                        'discount_value' => $coupon['discount_value'],

                        'expires_at' => Carbon::now()
                            ->addDays(fake()->numberBetween(10, 90)),
                    ]);
                }
            });
    }
}