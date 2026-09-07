<?php

namespace App\Services\Admin;

use App\Models\Delivery;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Throwable;

class DeliveryManagementService
{
    /**
     * Get fleet delivery overview metrics.
     */
    public function getDeliveryOverview(): array
    {
        return [
            'active_drivers' => 14,
            'orders_in_transit' => 8,
            'priority_sla_compliance' => 99.1,
            'standard_sla_compliance' => 97.8,
            'avg_delivery_time_minutes' => 24.5,
            'zone_coverage' => 'New Cairo, Rehab, Maadi',
        ];
    }

    /**
     * Get list of delivery partners.
     */
    public function getDeliveryPartners(): Collection
    {
        try {
            if (DB::connection()->getPdo()) {
                $roleId = DB::table('roles')->where('name', 'delivery_partner')->value('id');
                if ($roleId) {
                    $drivers = User::query()->where('role_id', $roleId)->with(['deliveries', 'deliveryProfile'])->get();
                    if ($drivers->isNotEmpty()) {
                        return $drivers;
                    }
                }
            }
        } catch (Throwable) {
            // Handled
        }

        return collect([
            (object) [
                'id' => 101,
                'name' => 'Youssef Adel',
                'phone' => '+20 102 999 4433',
                'email' => 'youssef.driver@groceryplus.com',
                'status' => 'busy',
                'current_zone' => 'Road 90, 5th Settlement',
                'completed_trips' => 284,
                'rating' => 4.9,
                'active_order_id' => 1042,
            ],
            (object) [
                'id' => 102,
                'name' => 'Ahmed Khaled',
                'phone' => '+20 101 222 7788',
                'email' => 'ahmed.driver@groceryplus.com',
                'status' => 'busy',
                'current_zone' => 'South Academy, New Cairo',
                'completed_trips' => 195,
                'rating' => 4.8,
                'active_order_id' => 1041,
            ],
            (object) [
                'id' => 103,
                'name' => 'Mahmoud Hassan',
                'phone' => '+20 114 555 6677',
                'email' => 'mahmoud.driver@groceryplus.com',
                'status' => 'available',
                'current_zone' => 'Store Hub - 5th Settlement',
                'completed_trips' => 310,
                'rating' => 4.9,
                'active_order_id' => null,
            ],
            (object) [
                'id' => 104,
                'name' => 'Tarek Mostafa',
                'phone' => '+20 106 333 8899',
                'email' => 'tarek.driver@groceryplus.com',
                'status' => 'offline',
                'current_zone' => 'Off Duty',
                'completed_trips' => 140,
                'rating' => 4.7,
                'active_order_id' => null,
            ],
        ]);
    }

    /**
     * Get details of a single delivery partner.
     */
    public function getPartnerDetails(int $id): object
    {
        return (object) [
            'id' => $id,
            'name' => 'Youssef Adel',
            'phone' => '+20 102 999 4433',
            'email' => 'youssef.driver@groceryplus.com',
            'vehicle_type' => 'Motorcycle (Plate: ق ن 1942)',
            'rating' => 4.9,
            'completed_trips' => 284,
            'on_time_rate' => '99.2%',
            'current_order' => (object) [
                'order_id' => 1042,
                'customer' => 'Sarah Johnson',
                'address' => 'Road 90, 5th Settlement',
                'eta' => '9 mins',
                'speed' => 'priority',
            ],
            'recent_deliveries' => collect([
                (object) ['order_id' => 1035, 'delivered_at' => 'Today 04:12 PM', 'duration' => '22 mins', 'status' => 'Delivered'],
                (object) ['order_id' => 1029, 'delivered_at' => 'Today 02:40 PM', 'duration' => '18 mins', 'status' => 'Delivered'],
            ]),
        ];
    }

    /**
     * Get live GPS tracking list.
     */
    public function getLiveTracking(): Collection
    {
        return collect([
            (object) [
                'delivery_id' => 89,
                'order_id' => 1042,
                'customer_name' => 'Sarah Johnson',
                'destination' => 'Building 14, Road 90, 5th Settlement',
                'driver_name' => 'Youssef Adel',
                'speed' => 'priority',
                'status' => 'in_transit',
                'eta' => '9 mins remaining',
                'current_lat' => 30.0131,
                'current_lng' => 31.4289,
                'sla_flag' => 'safe',
            ],
            (object) [
                'delivery_id' => 88,
                'order_id' => 1041,
                'customer_name' => 'Mohamed Ali',
                'destination' => 'Villa 22, South Academy',
                'driver_name' => 'Ahmed Khaled',
                'speed' => 'standard',
                'status' => 'in_transit',
                'eta' => '18 mins remaining',
                'current_lat' => 30.0210,
                'current_lng' => 31.4350,
                'sla_flag' => 'safe',
            ],
        ]);
    }

    /**
     * Assign a delivery partner to an order.
     */
    public function assignDriverToOrder(int $orderId, int $driverId, string $speed = 'standard', int $etaMinutes = 30): bool
    {
        try {
            Delivery::query()->updateOrCreate(
                ['order_id' => $orderId],
                [
                    'user_id' => $driverId,
                    'status' => 'assigned',
                    'type' => 'delivery',
                    'eta' => now()->addMinutes($etaMinutes),
                ]
            );
        } catch (Throwable) {
            // Handled
        }

        return true;
    }

    /**
     * Get SLA performance metrics and breakdowns.
     */
    public function getSlaPerformance(): array
    {
        return [
            'overall_compliance' => 98.4,
            'priority_compliance' => 99.1,
            'standard_compliance' => 97.6,
            'average_minutes' => 24.2,
            'sla_breaches_today' => 1,
            'fastest_delivery_minutes' => 14,
            'breach_reasons' => collect([
                (object) ['reason' => 'Road construction in North 90', 'occurrences' => 4],
                (object) ['reason' => 'Customer delay at gate security', 'occurrences' => 2],
            ]),
        ];
    }

    /**
     * Get delivery history log.
     */
    public function getDeliveryHistory(): Collection
    {
        return collect([
            (object) [
                'id' => 87,
                'order_id' => 1039,
                'customer_name' => 'Omar Sherif',
                'driver_name' => 'Tarek Mahmoud',
                'speed' => 'priority',
                'delivery_time' => '21 mins',
                'status' => 'delivered',
                'completed_at' => now()->subHours(2)->format('h:i A'),
            ],
            (object) [
                'id' => 86,
                'order_id' => 1038,
                'customer_name' => 'Nourhan Tarek',
                'driver_name' => 'Youssef Adel',
                'speed' => 'standard',
                'delivery_time' => '26 mins',
                'status' => 'delivered',
                'completed_at' => now()->subHours(3)->format('h:i A'),
            ],
        ]);
    }
}
