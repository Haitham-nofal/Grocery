<?php

namespace App\Services\Admin;

use App\Models\Delivery;
use App\Models\Order;
use App\Models\Product;
use App\Models\SupportTicket;
use App\Models\User;

class AdminDashboardService
{
    /**
     * Retrieve aggregated overview metrics and feed data for the central dashboard.
     *
     * @return array<string, mixed>
     */
    public function getOverviewData(): array
    {
        $metrics = [
            'total_revenue' => 128450.00,
            'orders_today' => 48,
            'active_deliveries' => 12,
            'low_stock_count' => 6,
            'open_tickets' => 4,
            'customers_count' => 1240,
            'priority_sla_rate' => 98.4,
        ];

        $recentOrders = collect();
        $lowStockProducts = collect();
        $activeDeliveries = collect();
        $recentTickets = collect();

        $totalRevenue = Order::query()->sum('total');
        $ordersToday = Order::query()->whereDate('created_at', today())->count();
        $activeDeliveriesCount = Delivery::query()->whereIn('status', ['assigned', 'in_transit', 'picked_up'])->count();
        $lowStockCount = Product::query()->where('quantity', '<=', 10)->count();
        $openTicketsCount = SupportTicket::query()->where('status', 'open')->count();
        $customersCount = User::query()->count();

        $recentOrders = Order::query()
            ->with(['user', 'address', 'coupon', 'items.product'])
            ->latest('id')
            ->limit(6)
            ->get();

        $lowStockProducts = Product::query()
            ->with('category')
            ->where('quantity', '<=', 15)
            ->orderBy('quantity', 'asc')
            ->limit(5)
            ->get();

        $activeDeliveries = Delivery::query()
            ->with(['order.user', 'user'])
            ->whereIn('status', ['assigned', 'in_transit', 'picked_up'])
            ->latest('id')
            ->limit(5)
            ->get();

        $recentTickets = SupportTicket::query()
            ->with('user')
            ->where('status', 'open')
            ->latest('id')
            ->limit(4)
            ->get();

        return [
            'metrics' => $metrics,
            'recentOrders' => $recentOrders,
            'lowStockProducts' => $lowStockProducts,
            'activeDeliveries' => $activeDeliveries,
            'recentTickets' => $recentTickets,
        ];
    }
}
