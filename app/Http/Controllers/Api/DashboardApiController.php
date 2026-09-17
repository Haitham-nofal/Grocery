<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DashboardResource;
use App\Services\Coupon\CouponServices;
use App\Services\Dashboard\Dashboard;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Auth;

class DashboardApiController extends Controller
{
    use ApiResponse;
    public function __construct(
        public Dashboard $dashboard,
        public CouponServices $couponServices
    ) {
    }
public function index()
{
    $user = Auth::user();

    $trackOrder = $this->dashboard->trackOrder();

    $loyaltyPoints = $this->couponServices->calculateCoupons($user);

    $averageOrderTotal = $this->dashboard->getAverageOrderTotal();

    $lastOrder = $this->dashboard->countOrderItem();

    $deliveryTime = $this->dashboard->deliveryTime();

    $monthlySpend = $this->dashboard->monthlySpend();

    $monthlyOrders = $this->dashboard->monthlyOrdersStats();

    $totalSaving = $this->dashboard->getTotalSaving();

    $averageOrderValue = $this->dashboard->getAverageOrderValue();

    $categoryPurchasePercentage =
        $this->dashboard->getCategoryPurchasePercentage();

    $topPurchases = $this->dashboard->getTopPurchases();

    $recentOrders = $this->dashboard->getRecentOrder();

    return $this->success(
        new DashboardResource([
            'track_order' => $trackOrder,
            'loyalty_points' => $loyaltyPoints,
            'average_order_total' => round((float) $averageOrderTotal, 2),
            'last_order' => $lastOrder,
            'delivery_time' => $deliveryTime,
            'monthly_spend' => $monthlySpend,
            'monthly_orders' => $monthlyOrders,
            'total_saving' => $totalSaving,
            'average_order_value' => $averageOrderValue,
            'category_purchase_percentage' => $categoryPurchasePercentage,
            'top_purchases' => $topPurchases,
            'recent_orders' => $recentOrders,
        ]),
        'Dashboard data retrieved successfully'
    );
}
}