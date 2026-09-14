<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Coupon;
use App\Models\Order;
use App\Services\Coupon\CouponServices;
use App\Traits\ApiJsonTrait;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Auth;

class PointsController extends Controller
{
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

    $result = $this->couponService->calculateCoupons($user);

    return $this->success(
     [   $result['message'],
        
            'orders_counted' => $result['orders_counted'],
            'points' => $result['points'],
        ]
    );
}
}
