<?php

namespace App\Services\Admin;

use App\Models\Coupon;
use App\Models\Promotion;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class PromotionService
{
    /**
     * Get all coupons with their order counts, newest first.
     *
     * @throws \RuntimeException
     */
    public function getCoupons(): Collection
    {
        try {
            return Coupon::query()
                ->withCount('orders')
                ->latest('id')
                ->get();
        } catch (Throwable $e) {
            Log::error('PromotionService::getCoupons failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            throw new \RuntimeException('Unable to retrieve coupons.', previous: $e);
        }
    }

    /**
     * Get a single coupon with its orders count.
     *
     * @throws ModelNotFoundException
     * @throws \RuntimeException
     */
    public function getCouponDetails(int $id): Coupon
    {
        try {
            return Coupon::query()
                ->withCount('orders')
                ->findOrFail($id);
        } catch (ModelNotFoundException $e) {
            throw $e;
        } catch (Throwable $e) {
            Log::error('PromotionService::getCouponDetails failed', [
                'coupon_id' => $id,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            throw new \RuntimeException("Unable to retrieve coupon #{$id}.", previous: $e);
        }
    }

    /**
     * Store a new coupon inside a DB transaction.
     *
     * @param  array<string, mixed>  $data  Already validated via StoreCouponRequest.
     *
     * @throws \RuntimeException
     */
    public function storeCoupon(array $data): Coupon
    {
        try {
            return DB::transaction(function () use ($data): Coupon {
                /** @var Coupon $coupon */
                $coupon = Coupon::query()->create($data);

                return $coupon;
            });
        } catch (Throwable $e) {
            Log::error('PromotionService::storeCoupon failed', [
                'data' => $data,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            throw new \RuntimeException('Unable to create coupon.', previous: $e);
        }
    }

    /**
     * Delete a coupon by ID.
     *
     * @throws ModelNotFoundException When coupon does not exist.
     * @throws \RuntimeException On unexpected DB error.
     */
    public function deleteCoupon(int $id): bool
    {
        try {
            $coupon = Coupon::query()->findOrFail($id);

            return (bool) $coupon->delete();
        } catch (ModelNotFoundException $e) {
            throw $e;
        } catch (Throwable $e) {
            Log::error('PromotionService::deleteCoupon failed', [
                'coupon_id' => $id,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            throw new \RuntimeException("Unable to delete coupon #{$id}.", previous: $e);
        }
    }

    /**
     * Get active homepage promo sliders/banners, ordered by sort_order.
     *
     * @throws \RuntimeException
     */
    public function getPromotions(): Collection
    {
        try {
            return Promotion::active()->get();
        } catch (Throwable $e) {
            Log::error('PromotionService::getPromotions failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            throw new \RuntimeException('Unable to retrieve promotions.', previous: $e);
        }
    }
}
