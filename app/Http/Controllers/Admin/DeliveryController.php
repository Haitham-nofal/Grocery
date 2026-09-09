<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AssignDriverRequest;
use App\Services\Admin\DeliveryManagementService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class DeliveryController extends Controller
{
    public function __construct(
        protected DeliveryManagementService $deliveryService
    ) {}

    public function overview(): View
    {
        $overview = $this->deliveryService->getDeliveryOverview();
        $liveTracking = $this->deliveryService->getLiveTracking();

        return view('admin.deliveries.overview', compact('overview', 'liveTracking'));
    }

    public function partners(): View
    {
        $partners = $this->deliveryService->getDeliveryPartners();

        return view('admin.deliveries.partners', compact('partners'));
    }

    public function partnerDetails(int $id): View
    {
        $partner = $this->deliveryService->getPartnerDetails($id);

        return view('admin.deliveries.partner-details', compact('partner'));
    }

    public function liveTracking(): View
    {
        $deliveries = $this->deliveryService->getLiveTracking();

        return view('admin.deliveries.live-tracking', compact('deliveries'));
    }

    public function assignments(): View
    {
        $drivers = $this->deliveryService->getDeliveryPartners()->where('status', 'available')->values();
        $deliveries = $this->deliveryService->getLiveTracking();

        return view('admin.deliveries.assignments', compact('drivers', 'deliveries'));
    }

    public function assignDriver(AssignDriverRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $this->deliveryService->assignDriverToOrder(
            $validated['order_id'],
            $validated['driver_id'],
            $validated['delivery_speed'] ?? 'standard',
            $validated['eta_minutes'] ?? 30
        );

        return back()->with('success', 'Driver assigned to order successfully.');
    }

    public function slaPerformance(): View
    {
        $sla = $this->deliveryService->getSlaPerformance();

        return view('admin.deliveries.sla-performance', compact('sla'));
    }

    public function history(): View
    {
        $history = $this->deliveryService->getDeliveryHistory();

        return view('admin.deliveries.history', compact('history'));
    }
}
