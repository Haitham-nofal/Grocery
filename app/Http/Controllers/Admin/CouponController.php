<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCouponRequest;
use App\Services\Admin\PromotionService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class CouponController extends Controller
{
    public function __construct(
        protected PromotionService $promotionService
    ) {}

    public function index(): View
    {
        $coupons = $this->promotionService->getCoupons();

        return view('admin.coupons.index', compact('coupons'));
    }

    public function create(): View
    {
        return view('admin.coupons.create');
    }

    public function store(StoreCouponRequest $request): RedirectResponse
    {
        $this->promotionService->storeCoupon($request->validated());

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon created successfully.');
    }

    public function show(int $id): View
    {
        $coupon = $this->promotionService->getCouponDetails($id);

        return view('admin.coupons.show', compact('coupon'));
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->promotionService->deleteCoupon($id);

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon removed successfully.');
    }

    public function promotions(): View
    {
        $promotions = $this->promotionService->getPromotions();

        return view('admin.coupons.promotions', compact('promotions'));
    }
}
