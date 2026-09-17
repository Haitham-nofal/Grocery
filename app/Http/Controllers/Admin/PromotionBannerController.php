<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Admin\ManagePromotionImageAction;
use App\Factories\Admin\PromotionBannerFactory;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePromotionBannerRequest;
use App\Http\Requests\Admin\UpdatePromotionBannerRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class PromotionBannerController extends Controller
{
    public function __construct(
        protected PromotionBannerFactory $promotionFactory,
        protected ManagePromotionImageAction $imageAction
    ) {}

    /**
     * Display a listing of promotional banners.
     */
    public function index(): View
    {
        $promotions = $this->promotionFactory->all();

        return view('admin.coupons.promotions', compact('promotions'));
    }

    /**
     * Show the form for creating a new promotional banner.
     */
    public function create(): View
    {
        return view('admin.promotions.create');
    }

    /**
     * Store a newly created promotional banner in storage.
     */
    public function store(StorePromotionBannerRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->imageAction->upload($request->file('image'));
        }
        unset($data['image']);

        $this->promotionFactory->create($data);

        return redirect()->route('admin.promotions.index')->with('success', 'Promotional banner created successfully.');
    }

    /**
     * Show the form for editing the specified promotional banner.
     */
    public function edit(int $id): View
    {
        $promotion = $this->promotionFactory->find($id);

        return view('admin.promotions.edit', compact('promotion'));
    }

    /**
     * Update the specified promotional banner in storage.
     */
    public function update(UpdatePromotionBannerRequest $request, int $id): RedirectResponse
    {
        $promotion = $this->promotionFactory->find($id);
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->imageAction->replace($promotion->image_path, $request->file('image'));
        }
        unset($data['image']);

        $this->promotionFactory->update($promotion, $data);

        return redirect()->route('admin.promotions.index')->with('success', 'Promotional banner updated successfully.');
    }

    /**
     * Remove the specified promotional banner from storage.
     */
    public function destroy(int $id): RedirectResponse
    {
        $promotion = $this->promotionFactory->find($id);

        $this->imageAction->delete($promotion->image_path);
        $this->promotionFactory->delete($promotion);

        return redirect()->route('admin.promotions.index')->with('success', 'Promotional banner deleted successfully.');
    }
}
