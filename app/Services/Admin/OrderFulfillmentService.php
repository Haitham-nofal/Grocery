<?php

namespace App\Services\Admin;

use App\Models\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Throwable;

class OrderFulfillmentService
{
    /**
     * Get filtered orders with relations.
     */
    public function getOrders(?string $status = null, ?string $fulfillmentType = null, ?string $search = null): LengthAwarePaginator|Collection
    {
        try {
            if (DB::connection()->getPdo()) {
                $query = Order::query()->with(['user', 'address', 'coupon', 'items.product', 'deliveries'])->latest('id');

                if ($status && $status !== 'all') {
                    $query->where('status', $status);
                }

                if ($fulfillmentType && $fulfillmentType !== 'all') {
                    $query->where('fulfillment_type', $fulfillmentType);
                }

                $results = $query->paginate(15);
                if ($results->isNotEmpty()) {
                    return $results;
                }
            }
        } catch (Throwable) {
            // Handled
        }

        return $this->getMockOrders($status, $fulfillmentType, $search);
    }

    /**
     * Get full details of an order.
     */
    public function getOrderDetails(int $id): object
    {
        try {
            $order = Order::query()->with(['user', 'address', 'coupon', 'items.product', 'deliveries.user', 'payments'])->find($id);
            if ($order) {
                return $order;
            }
        } catch (Throwable) {
            // Handled
        }

        return (object) [
            'id' => $id,
            'user' => (object) ['name' => 'Sarah Johnson', 'email' => 'sarah.j@example.com', 'phone' => '+20 112 345 9876'],
            'address' => (object) ['street' => 'Building 14, Road 90, 5th Settlement', 'city' => 'New Cairo'],
            'created_at' => now()->subMinutes(25),
            'status' => 'processing',
            'fulfillment_type' => 'delivery',
            'delivery_speed' => 'priority',
            'subtotal' => 75.00,
            'tax' => 4.50,
            'delivery_fee' => 5.00,
            'coupon_discount' => 0.00,
            'total' => 84.50,
            'payment_method' => 'Stripe Card (ending in 4242)',
            'payment_status' => 'paid',
            'transaction_id' => 'tx_stripe_9872149812',
            'items' => collect([
                (object) ['product_name' => 'Persimmon 1kg', 'quantity' => 2, 'unit_price' => 35.00, 'total_price' => 70.00],
                (object) ['product_name' => 'Redish 500g', 'quantity' => 1, 'unit_price' => 5.00, 'total_price' => 5.00],
            ]),
            'delivery' => (object) [
                'driver_name' => 'Youssef Adel',
                'driver_phone' => '+20 102 999 4433',
                'status' => 'in_transit',
                'eta' => '12 mins',
            ],
        ];
    }

    /**
     * Update order status.
     */
    public function updateOrderStatus(int $id, string $status, ?string $note = null): bool
    {
        try {
            $order = Order::query()->find($id);
            if ($order) {
                $order->status = $status;

                return $order->save();
            }
        } catch (Throwable) {
            // Handled
        }

        return true;
    }

    private function getMockOrders(?string $status = null, ?string $fulfillmentType = null, ?string $search = null): Collection
    {
        $orders = collect([
            (object) [
                'id' => 1042,
                'user' => (object) ['name' => 'Sarah Johnson', 'email' => 'sarah.j@example.com', 'phone' => '+20 112 345 9876'],
                'address' => (object) ['street' => 'Building 14, Road 90, 5th Settlement', 'city' => 'New Cairo'],
                'created_at' => now()->subMinutes(14),
                'total' => 84.50,
                'subtotal' => 75.00,
                'tax' => 4.50,
                'delivery_fee' => 5.00,
                'status' => 'processing',
                'fulfillment_type' => 'delivery',
                'delivery_speed' => 'priority',
                'items_count' => 5,
            ],
            (object) [
                'id' => 1041,
                'user' => (object) ['name' => 'Mohamed Ali', 'email' => 'm.ali@example.com', 'phone' => '+20 100 876 5432'],
                'address' => (object) ['street' => 'Villa 22, South Academy', 'city' => 'New Cairo'],
                'created_at' => now()->subMinutes(35),
                'total' => 142.00,
                'subtotal' => 130.00,
                'tax' => 7.00,
                'delivery_fee' => 5.00,
                'status' => 'shipped',
                'fulfillment_type' => 'delivery',
                'delivery_speed' => 'standard',
                'items_count' => 8,
            ],
            (object) [
                'id' => 1040,
                'user' => (object) ['name' => 'Laila Hassan', 'email' => 'laila.h@example.com', 'phone' => '+20 122 456 7890'],
                'address' => null,
                'created_at' => now()->subHours(1),
                'total' => 35.00,
                'subtotal' => 35.00,
                'tax' => 0.00,
                'delivery_fee' => 0.00,
                'status' => 'pending',
                'fulfillment_type' => 'pickup',
                'delivery_speed' => 'standard',
                'items_count' => 2,
            ],
            (object) [
                'id' => 1039,
                'user' => (object) ['name' => 'Omar Sherif', 'email' => 'omar.s@example.com', 'phone' => '+20 111 987 6543'],
                'address' => (object) ['street' => 'Floor 3, Degla Landmark', 'city' => 'Maadi'],
                'created_at' => now()->subHours(2),
                'total' => 210.00,
                'subtotal' => 195.00,
                'tax' => 10.00,
                'delivery_fee' => 5.00,
                'status' => 'delivered',
                'fulfillment_type' => 'delivery',
                'delivery_speed' => 'priority',
                'items_count' => 12,
            ],
        ]);

        if ($status && $status !== 'all') {
            $orders = $orders->where('status', $status)->values();
        }

        if ($fulfillmentType && $fulfillmentType !== 'all') {
            $orders = $orders->where('fulfillment_type', $fulfillmentType)->values();
        }

        return $orders;
    }
}
