<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Coupon\CouponServices;
use App\Traits\ApiJsonTrait;
use App\Traits\ApiResponse;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PointsController extends Controller
{
    use ApiResponse;
    use ApiResponse;

    public function __construct(
        private CouponServices $couponService
    ) {}

    /**
     * Handle the incoming request.
     */
    public function calculate()
    {
        $user = Auth::user();
    public function calculate()
    {
        $user = Auth::user();

        $result = $this->couponService->calculateCoupons($user);
        return $this->success(
         $result,
         

        );
    }
        $result = $this->couponService->calculateCoupons($user);

        return $this->success(
            $result,

        );
    }
}
