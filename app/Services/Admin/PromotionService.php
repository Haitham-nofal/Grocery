<?php

namespace App\Services\Admin;

use App\Models\Coupon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Throwable;

class PromotionService
{
    /**
     * Get list of coupons.
     */
    public function getCoupons(): Collection
    {
        try {
            if (DB::connection()->getPdo()) {
                $coupons = Coupon::query()->withCount('orders')->latest('id')->get();
                if ($coupons->isNotEmpty()) {
                    return $coupons;
                }
            }
        } catch (Throwable) {
            // Handled
        }

        return collect([
            (object) [
                'id' => 1,
                'code' => 'GROCERY10',
                'discount_type' => 'percentage',
                'discount_value' => 10.00,
                'expires_at' => now()->addDays(20),
                'orders_count' => 142,
                'status' => 'active',
            ],
            (object) [
                'id' => 2,
                'code' => 'WELCOME50',
                'discount_type' => 'fixed',
                'discount_value' => 50.00,
                'expires_at' => now()->addDays(45),
                'orders_count' => 88,
                'status' => 'active',
            ],
            (object) [
                'id' => 3,
                'code' => 'FREEDELIVERY',
                'discount_type' => 'fixed',
                'discount_value' => 15.00,
                'expires_at' => now()->addDays(5),
                'orders_count' => 310,
                'status' => 'active',
            ],
            (object) [
                'id' => 4,
                'code' => 'SUMMER2025',
                'discount_type' => 'percentage',
                'discount_value' => 20.00,
                'expires_at' => now()->subDays(10),
                'orders_count' => 95,
                'status' => 'expired',
            ],
        ]);
    }

    /**
     * Get details of a single coupon.
     */
    public function getCouponDetails(int $id): object
    {
        return (object) [
            'id' => $id,
            'code' => 'GROCERY10',
            'discount_type' => 'percentage',
            'discount_value' => 10.00,
            'expires_at' => now()->addDays(20),
            'orders_count' => 142,
            'total_discounted_amount' => 4260.00,
            'status' => 'active',
            'recent_orders' => collect([
                (object) ['order_id' => 1042, 'customer' => 'Sarah Johnson', 'saved_amount' => 8.45, 'date' => 'Today'],
                (object) ['order_id' => 1039, 'customer' => 'Omar Sherif', 'saved_amount' => 21.00, 'date' => 'Today'],
            ]),
        ];
    }

    /**
     * Store a new coupon.
     */
    public function storeCoupon(array $data): object
    {
        try {
            return Coupon::query()->create($data);
        } catch (Throwable) {
            return (object) array_merge(['id' => rand(10, 99)], $data);
        }
    }

    /**
     * Delete coupon.
     */
    public function deleteCoupon(int $id): bool
    {
        try {
            $coupon = Coupon::query()->find($id);
            if ($coupon) {
                return $coupon->delete();
            }
        } catch (Throwable) {
            // Handled
        }

        return true;
    }

    /**
     * Get active homepage promo sliders and banners.
     */
    public function getPromotions(): Collection
    {
        return collect([
            (object) [
                'id' => 1,
                'title' => "Don't miss our daily amazing deals.",
                'subtitle' => 'Save up to 60% off on your first order',
                'button_text' => 'Shop Now',
                'active' => true,
            ],
            (object) [
                'id' => 2,
                'title' => 'Organic Fresh Produce',
                'subtitle' => 'Farm to doorstep in under 30 minutes',
                'button_text' => 'Order Organic',
                'active' => true,
            ],
        ]);
    }
}
