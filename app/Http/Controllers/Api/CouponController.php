<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CouponRequest;
use App\Models\Coupon;
use App\Services\Coupon\CouponServices;
use App\Traits\ApiJsonTrait;
use Illuminate\Http\JsonResponse;

class CouponController extends Controller
{
    use ApiJsonTrait;

    public function __construct(
        private CouponServices $couponService
    ) {}

    public function index(): JsonResponse
    {
        $coupons = $this->couponService->getAllCoupons();

        return $this->successApiTrait(
            'Coupons retrieved successfully.',
            $coupons
        );
    }

    public function store(CouponRequest $request): JsonResponse
    {
        $coupon = $this->couponService->createCoupon(
            $request->validated()
        );

        return $this->successApiTrait(
            'Coupon created successfully.',
            $coupon,
            201
        );
    }

    public function show(Coupon $coupon): JsonResponse
    {
        $coupon = $this->couponService->getCoupon($coupon);

        return $this->successApiTrait(
            'Coupon retrieved successfully.',
            $coupon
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

        return $this->successApiTrait(
            'Coupon updated successfully.',
            $coupon
        );
    }

    public function destroy(Coupon $coupon): JsonResponse
    {
        $this->couponService->deleteCoupon($coupon);

        return $this->successApiTrait(
            'Coupon deleted successfully.',
            null
        );
    }

  
}