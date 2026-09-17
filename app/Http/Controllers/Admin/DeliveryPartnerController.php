<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreDeliveryPartnerRequest;
use App\Services\Admin\DeliveryPartnerService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class DeliveryPartnerController extends Controller
{
    public function __construct(
        protected DeliveryPartnerService $deliveryPartnerService
    ) {}

    /**
     * Display a listing of all delivery partners.
     */
    public function index(): View
    {
        $users = $this->deliveryPartnerService->getDeliveryPartners();

        return view('admin.users.delivery-partners', compact('users'));
    }

    /**
     * Store a newly created delivery partner.
     */
    public function store(StoreDeliveryPartnerRequest $request): RedirectResponse
    {
        $this->deliveryPartnerService->storeDeliveryPartner($request->validated());

        return redirect()->route('admin.users.delivery-partners')->with('success', 'Delivery Partner added successfully.');
    }
}
