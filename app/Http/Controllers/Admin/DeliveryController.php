<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AssignDriverRequest;
use App\Models\Delivery;
use App\Models\DeliveryPartnerProfile;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class DeliveryController extends Controller
{
    public function overview(): View
    {
        $liveTracking = Delivery::whereIn('status', ['assigned', 'on_the_way'])
            ->with(['user', 'order.user', 'order.address'])
            ->latest()
            ->get();

        $active_drivers = DeliveryPartnerProfile::whereIn('availability_status', ['available', 'busy'])->count();
        $orders_in_transit = Delivery::whereIn('status', ['assigned', 'on_the_way'])->count();
        $available_drivers = DeliveryPartnerProfile::where('availability_status', 'available')->count();
        $avg_driver_rating = round(DeliveryPartnerProfile::avg('rating'));

        $overview = [
            'active_drivers' => $active_drivers,
            'orders_in_transit' => $orders_in_transit,
            'available_drivers' => $available_drivers,
            'avg_driver_rating' => $avg_driver_rating,
        ];

        return view('admin.deliveries.overview', compact('overview', 'liveTracking'));
    }

    public function partners(): View
    {
        $partners = DeliveryPartnerProfile::whereIn('availability_status', ['available', 'busy'])->with(['user'])->get();

        return view('admin.deliveries.partners', compact('partners'));
    }

    public function partnerDetails(DeliveryPartnerProfile $partner): View
    {
        $partner->load([
            'user.deliveries.order.address',
            'user.deliveries.order.user',
        ]);

        return view('admin.deliveries.partner-details', compact('partner'));
    }

    public function assignments(): View
    {
        $drivers = DeliveryPartnerProfile::where('availability_status', 'available')->with(['user'])->get();

        return view('admin.deliveries.assignments', compact('drivers'));
    }

    public function assignDriver(AssignDriverRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Delivery::updateOrCreate(
            ['order_id' => $validated['order_id']],
            [
                'user_id' => $validated['user_id'],
                'status' => 'assigned',
                'type' => $validated['delivery_speed'],
                'eta' => now()->addMinutes((int) $validated['eta_minutes']),
            ]
        );

        $driver = DeliveryPartnerProfile::where('user_id', $validated['user_id'])->first();

        if ($driver) {
            $driver->availability_status = 'busy';
            $driver->save();
        }

        return back()->with('success', 'Driver assigned to order successfully.');
    }

    public function slaPerformance(): View
    {
        $delivered = Delivery::where('status', 'delivered')->count();

        $deliveredBeforeEta = Delivery::where('status', 'delivered')->whereColumn('eta', '>=', 'updated_at')->count();

        $compliancePercentage = $delivered > 0
          ? round(($deliveredBeforeEta / $delivered) * 100, 1)
          : 10.0;

        $deliveredPriority = Delivery::where('status', 'delivered')->whereIn('type', ['priority', 'express'])->count();

        $deliveredPriorityBeforeEta = Delivery::where('status', 'delivered')->whereIn('type', ['priority', 'express'])->whereColumn('eta', '>=', 'updated_at')->count();

        $priorityCompliancePercentage = $deliveredPriority > 0
          ? round(($deliveredPriorityBeforeEta / $deliveredPriority) * 100, 1)
          : 10.0;

        $slaBreachesToday = Delivery::where('status', 'delivered')->whereColumn('eta', '<', 'updated_at')->whereDate('updated_at', today())->count();

        $sla = [
            'overall_compliance' => $compliancePercentage,
            'priority_compliance' => $priorityCompliancePercentage,
            'sla_breaches_today' => $slaBreachesToday,
        ];

        return view('admin.deliveries.sla-performance', compact('sla'));
    }

    public function history(): View
    {
        $history = Delivery::where('status', 'delivered')->with(['user', 'order.user'])->latest('updated_at')->get();

        return view('admin.deliveries.history', compact('history'));
    }
}
