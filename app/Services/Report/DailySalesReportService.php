<?php

namespace App\Services\Report;

use App\Models\Order;
use Carbon\Carbon;

class DailySalesReportService
{
    public function getReport(?Carbon $date = null): array
    {
        $date ??= now();

        $orders = Order::query()
            ->with([
                'user:id,name,email',
                'items.product:id,name',
            ])
            ->whereDate('created_at', $date)
            ->get();

        $salesOrders = $orders->where('status', 'shipped');

        $totalSales = $salesOrders->sum('total');

        $totalItems = $salesOrders
            ->flatMap->items
            ->sum('quantity');

        $products = $salesOrders
            ->flatMap->items
            ->groupBy('product_id')
            ->map(function ($items) {
                return [
                    'product' => $items->first()->product?->name,
                    'quantity' => $items->sum('quantity'),
                    'sales' => $items->sum(
                        fn ($item) => $item->quantity * $item->unit_price
                    ),
                ];
            })
            ->sortByDesc('quantity')
            ->values();

        return [
            'date' => $date->format('Y-m-d'),

            'total_orders' => $orders->count(),

            'shipped_orders' => $salesOrders->count(),

            'pending_orders' => $orders
                ->where('status', 'pending')
                ->count(),

            'canceled_orders' => $orders
                ->where('status', 'canceled')
                ->count(),

            'returned_orders' => $orders
                ->where('status', 'returned')
                ->count(),

            'total_sales' => $totalSales,

            'total_items' => $totalItems,

            'products' => $products->toArray(),
        ];
    }
}
