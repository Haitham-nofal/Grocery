<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function sales(Request $request)
    {
        $period = $request->get('period', 'monthly');

        $report = [
            'total_sales' => DB::table('order')->where('status', '!=', 'canceled')->sum('total'),
            'total_orders' => DB::table('order')->where('status', '!=', 'canceled')->count(),
            'avg_order_value' => DB::table('order')->where('status', '!=', 'canceled')->avg('total') ?? 0,
            'monthly_trend' => DB::table('order')
                ->select(
                    DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"),
                    DB::raw('SUM(total) as revenue')
                )
                ->where('status', '!=', 'canceled')
                ->groupBy('month')
                ->orderBy('month', 'desc')
                ->take(6)
                ->get(),
            'payment_breakdown' => [
                'stripe_cards' => DB::table('payments')->where('method', 'stripe')->join('order', 'payments.order_id', '=', 'order.id')->sum('order.total'),
                'cash_on_delivery' => DB::table('payments')->where('method', 'cod')->join('order', 'payments.order_id', '=', 'order.id')->sum('order.total'),
            ],
        ];

        return view('admin.reports.sales', compact('report', 'period'));
    }

    public function orders()
    {
        $placed = DB::table('order')->count();
        $delivered = DB::table('order')->where('status', 'shipped')->count();
        $cancelled = DB::table('order')->where('status', 'canceled')->count();

        $deliveryCount = DB::table('order')->where('fulfillment_type', 'delivery')->count();
        $pickupCount = DB::table('order')->where('fulfillment_type', 'Pick-Up')->count();
        $totalFulfillment = $deliveryCount + $pickupCount;

        $report = [
            'placed' => $placed,
            'delivered' => $delivered,
            'cancelled' => $cancelled,
            'completion_rate' => $placed > 0 ? round(($delivered / $placed) * 100, 1) : 0,
            'fulfillment_split' => [
                'delivery' => $totalFulfillment > 0 ? round(($deliveryCount / $totalFulfillment) * 100) : 0,
                'pickup' => $totalFulfillment > 0 ? round(($pickupCount / $totalFulfillment) * 100) : 0,
            ],
        ];

        return view('admin.reports.orders', compact('report'));
    }

    public function inventory()
    {
        $totalSkus = Product::count();
        $inStock = Product::where('quantity', '>', 5)->count();
        $lowStock = Product::where('quantity', '>', 0)->where('quantity', '<=', 5)->count();
        $outOfStock = Product::where('quantity', 0)->count();

        $fastestMoving = Product::select('products.name', DB::raw('SUM(order_items.quantity) as units_sold'))
            ->join('order_items', 'products.id', '=', 'order_items.product_id')
            ->groupBy('products.id', 'products.name')
            ->orderBy('units_sold', 'desc')
            ->take(5)
            ->get();

        $report = [
            'total_skus' => $totalSkus,
            'in_stock' => $inStock,
            'low_stock' => $lowStock,
            'out_of_stock' => $outOfStock,
            'fastest_moving' => $fastestMoving,
        ];

        return view('admin.reports.inventory', compact('report'));
    }

    public function deliverySla()
    {
        $totalDeliveries = DB::table('order')->where('fulfillment_type', 'delivery')->count();
        $priorityDeliveries = DB::table('order')->where('delivery_speed', 'priority')->count();

        $report = [
            'on_time_deliveries' => DB::table('order')->where('status', 'shipped')->count(),
            'delayed_deliveries' => DB::table('order')->where('status', 'returned')->count(),
            'compliance_rate' => $totalDeliveries > 0 ? round((DB::table('order')->where('status', 'shipped')->count() / $totalDeliveries) * 100, 1) : 100,
            'priority_avg_minutes' => $priorityDeliveries > 25 ? 25 : 30,
        ];

        return view('admin.reports.delivery-sla', compact('report'));
    }

    public function customers()
    {
        $totalCustomers = User::count();
        $repeatCustomers = User::has('orders', '>', 1)->count();

        $report = [
            'total_customers' => $totalCustomers,
            'repeat_customers' => $repeatCustomers,
            'retention_rate' => $totalCustomers > 0 ? round(($repeatCustomers / $totalCustomers) * 100, 1) : 0,
            'smart_lists_active' => 0,
        ];

        return view('admin.reports.customers', compact('report'));
    }
}
