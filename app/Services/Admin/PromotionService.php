<?php

namespace App\Services\Admin;

use App\Models\Coupon;
use Illuminate\Support\Collection;

class PromotionService
{
    public function getCoupons(): Collection
    {
        return Coupon::query()->withCount('orders')->latest('id')->get();
    }

    public function getCouponDetails(int $id): Coupon
    {
        $coupon = Coupon::query()
            ->withCount('orders')
            ->findOrFail($id);

        $coupon->setRelation(
            'recent_orders',
            $coupon->orders()->latest('id')->limit(10)->get()
        );

        return $coupon;
    }

    public function storeCoupon(array $data): Coupon
    {
        return Coupon::query()->create($data);
    }

    public function deleteCoupon(int $id): bool
    {
        return Coupon::query()->findOrFail($id)->delete();
    }
}
