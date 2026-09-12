<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CouponRequest;
use App\Http\Resources\CouponResource;
use App\Models\Coupon;
use App\Services\Coupon\CouponServices;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class CouponController extends Controller
{
    use ApiResponse;

    public function __construct(
        private CouponServices $couponService
    ) {}

    public function index(): JsonResponse
    {
        $coupons = $this->couponService->getAllCoupons();
  
       
      if ($coupons->isEmpty()) {
        return $this->error("Failed to create coupons", 500);
    }

    return $this->success(
        [
             'Coupons created successfully',
             CouponResource::collection($coupons)
        ],
        200
    );
    }

    public function store(CouponRequest $request): JsonResponse
    {
       
        $coupon = $this->couponService->createCoupon(
            $request->validated()
        );
        if (!$coupon) {
            return $this->error("Failed to create coupons", 500);
        }

        return $this->success(
            [
                'Coupon created successfully.',
                new CouponResource($coupon)
            ],
            201
        );
    }

    public function show(Coupon $coupon): JsonResponse
    {
        $coupon = $this->couponService->getCoupon($coupon);

        if (!$coupon) {
            return $this->error("Failed to retrieved coupons", 500);
        }

        return $this->success(
            [
                'Coupon retrieved successfully.',
                new CouponResource($coupon),
                200
            ]
        );
    }

    public function update(
        CouponRequest $request,
        Coupon $coupon
    ): JsonResponse {
        $coupon = $this->couponService->updateCoupon(
            $coupon,
            $request->validated()
        );
        if (!$coupon) {
            return $this->error("Failed to updated coupons", 500);
        }
        return $this->success(
            [
                'Coupon updated successfully.',
                new CouponResource($coupon)
            ],
            200
        );
    }

    public function destroy(Coupon $coupon): JsonResponse
    {
        $this->couponService->deleteCoupon($coupon);

        return $this->success(
            'Coupon deleted successfully.',
            200
        );
    }
}
