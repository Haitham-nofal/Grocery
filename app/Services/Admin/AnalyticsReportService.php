<?php

namespace App\Services\Admin;

class AnalyticsReportService
{
    /**
     * Get sales and revenue reports.
     */
    public function getSalesReports(?string $period = 'monthly'): array
    {
        return [
            'total_sales' => 128450.00,
            'total_orders' => 1480,
            'avg_order_value' => 86.79,
            'payment_breakdown' => [
                'stripe_cards' => 89500.00,
                'cash_on_delivery' => 38950.00,
            ],
            'monthly_trend' => collect([
                (object) ['month' => 'Jan', 'revenue' => 18400],
                (object) ['month' => 'Feb', 'revenue' => 22100],
                (object) ['month' => 'Mar', 'revenue' => 28500],
                (object) ['month' => 'Apr', 'revenue' => 31400],
                (object) ['month' => 'May', 'revenue' => 28050],
            ]),
        ];
    }

    /**
     * Get orders reports and funnel.
     */
    public function getOrdersReports(): array
    {
        return [
            'placed' => 1520,
            'delivered' => 1430,
            'cancelled' => 90,
            'completion_rate' => 94.1,
            'fulfillment_split' => [
                'delivery' => 88,
                'pickup' => 12,
            ],
        ];
    }

    /**
     * Get inventory and stock velocity reports.
     */
    public function getInventoryReports(): array
    {
        return [
            'total_skus' => 145,
            'in_stock' => 132,
            'low_stock' => 9,
            'out_of_stock' => 4,
            'fastest_moving' => collect([
                (object) ['name' => 'Organic Fresh Milk 1L', 'units_sold' => 480],
                (object) ['name' => 'Tomatos 200g', 'units_sold' => 410],
                (object) ['name' => 'Persimmon 1kg', 'units_sold' => 320],
            ]),
        ];
    }

    /**
     * Get SLA and delivery speed reports.
     */
    public function getDeliverySlaReports(): array
    {
        return [
            'on_time_deliveries' => 1408,
            'delayed_deliveries' => 22,
            'compliance_rate' => 98.4,
            'priority_avg_minutes' => 22.4,
            'standard_avg_minutes' => 38.6,
        ];
    }

    /**
     * Get customer acquisition and retention reports.
     */
    public function getCustomerReports(): array
    {
        return [
            'total_customers' => 1240,
            'repeat_customers' => 740,
            'retention_rate' => 59.6,
            'gold_members' => 142,
            'smart_lists_active' => 380,
        ];
    }
}
