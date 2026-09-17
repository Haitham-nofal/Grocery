<?php

namespace App\Services\Coupon;

use App\Models\Coupon;
use App\Models\User;

class CouponServices
{
    public function getAllCoupons()
    {
        return Coupon::latest('expires_at')->limit(3)->get();
    }

    public function createCoupon(array $data): Coupon
    {
        return Coupon::create($data);
    }

    public function getCoupon(Coupon $coupon): Coupon
    {
        return $coupon;
    }

    public function updateCoupon(Coupon $coupon, array $data): Coupon
    {
        $coupon->update($data);

        return $coupon->fresh();
    }

    public function deleteCoupon(Coupon $coupon): void
    {
        $coupon->delete();
    }

    public function calculateCoupons(User $user): array
    {
        $totalOrders = $user->orders()->count();

        $maxOrders = 8;
        $pointsPerOrder = 1500;

        if ($totalOrders > $maxOrders) {
            return [
                'message' => 'You have reached the maximum number of orders allowed for points.',
                'orders_counted' => $maxOrders,
                'points' => $maxOrders * $pointsPerOrder,
            ];
        }

        return [
            'message' => 'Points calculated successfully.',
            'orders_counted' => $totalOrders,
            'points' => $totalOrders * $pointsPerOrder,
        ];
    }
}
