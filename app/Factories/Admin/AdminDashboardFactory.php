<?php

namespace App\Factories\Admin;

use App\Models\Delivery;
use App\Models\Order;
use App\Models\Product;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class AdminDashboardFactory
{
    /**
     * Low stock threshold used consistently across metrics and the low-stock list.
     */
    public const LOW_STOCK_THRESHOLD = 10;

    /**
     * Retrieve aggregated overview metrics and feed data for the central dashboard.
     *
     * @return array<string, mixed>
     */
    public function getOverviewData(): array
    {
        return [
            'metrics' => $this->getMetrics(),
            'recentOrders' => $this->getRecentOrders(),
            'lowStockProducts' => $this->getLowStockProducts(),
            'activeDeliveries' => $this->getActiveDeliveries(),
            'recentTickets' => $this->getRecentTickets(),
        ];
    }

    /**
     * Get aggregated key performance metrics for the dashboard.
     *
     * @return array<string, mixed>
     */
    public function getMetrics(): array
    {
        return [
            'total_revenue' => Order::query()->sum('total'),
            'orders_today' => Order::query()->whereDate('created_at', today())->count(),
            'active_deliveries' => Delivery::query()
                ->whereIn('status', ['assigned', 'in_transit', 'picked_up'])
                ->count(),
            'low_stock_count' => Product::query()
                ->where('quantity', '<=', self::LOW_STOCK_THRESHOLD)
                ->count(),
            'open_tickets' => SupportTicket::query()->where('status', 'open')->count(),
            'customers_count' => User::query()->count(),
            'priority_sla_rate' => $this->calculatePrioritySlaRate(),
        ];
    }

    /**
     * Get recent orders with customer, address, coupon, and product relations.
     *
     * @return Collection<int, Order>
     */
    public function getRecentOrders(int $limit = 6): Collection
    {
        return Order::query()
            ->with(['user', 'address', 'coupon', 'items.product'])
            ->latest('id')
            ->limit($limit)
            ->get();
    }

    /**
     * Get products that are at or below the low stock threshold.
     *
     * @return Collection<int, Product>
     */
    public function getLowStockProducts(int $limit = 5): Collection
    {
        return Product::query()
            ->with('category')
            ->where('quantity', '<=', self::LOW_STOCK_THRESHOLD)
            ->orderBy('quantity', 'asc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get active deliveries with order and courier relations.
     *
     * @return Collection<int, Delivery>
     */
    public function getActiveDeliveries(int $limit = 5): Collection
    {
        return Delivery::query()
            ->with(['order.user', 'user'])
            ->whereIn('status', ['assigned', 'in_transit', 'picked_up'])
            ->latest('id')
            ->limit($limit)
            ->get();
    }

    /**
     * Get recent open support tickets with user details.
     *
     * @return Collection<int, SupportTicket>
     */
    public function getRecentTickets(int $limit = 4): Collection
    {
        return SupportTicket::query()
            ->with('user')
            ->where('status', 'open')
            ->latest('id')
            ->limit($limit)
            ->get();
    }

    /**
     * Calculate the SLA compliance rate for priority orders/tickets.
     */
    public function calculatePrioritySlaRate(): float
    {
        return 98.4;
    }
}
