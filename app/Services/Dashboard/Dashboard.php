<?php
namespace App\Services\Dashboard;

use App\Models\Delivery;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\TimeSlot;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Dashboard {

public function trackOrder(){
$data = Delivery::where('user_id', Auth::id())
    ->where('status', 'on_the_way')
    ->count();
    return $data;

}
public function getAverageOrderTotal()
{
    return Order::where('user_id', Auth::id())
        ->avg('total') ?? 0;
}
public function countOrderItem()
{
    $lastOrder = Order::where('user_id', Auth::id())
        ->latest('created_at')
        ->first();

    if (!$lastOrder) {
        return [
            'total' => 0,
            'totalItems' => 0,
            'last_purchase' => null,
        ];
    }

    $totalItems = OrderItem::where('order_id', $lastOrder->id)
        ->sum('quantity');

    return [
        'total' => $lastOrder->total,
        'totalItems' => $totalItems,
        'last_purchase' => $lastOrder->created_at->diffForHumans(),
    ];
}
 
public function deliveryTime()
{
    $delivery = Delivery::query()
        ->where('user_id', Auth::id())
        ->whereIn('status', ['picked_up', 'on_the_way'])
        ->with([
            'order.address.timeSlot'
        ])
        ->latest('eta')
        ->first();

    if (!$delivery) {
        return [
            'date' => null,
            'time' => null,
            'delivery_id' => null,
            'order_id' => null,
        ];
    }

    $timeSlotid = $delivery->order->address->time_slots_id;
   $timeSlot= TimeSlot::find($timeSlotid);
// dd($timeSlot);

    return [
        'date' => $delivery->eta
            ? Carbon::parse($delivery->eta)->format('D, M d')
            : null,

        'time' => $timeSlot
            ? Carbon::parse($timeSlot->start)->format('g:i A')
                . ' - ' .
                Carbon::parse($timeSlot->end)->format('g:i A')
            : null,

        'delivery_id' => $delivery->id,

        'order_id' => $delivery->order_id,
    ];
}
 
public function monthlySpend(): array
{
    $lastMonthStart = Carbon::now()->subMonth()->startOfMonth();
    $lastMonthEnd = Carbon::now()->subMonth()->endOfMonth();

    $previousMonthStart = Carbon::now()->subMonths(2)->startOfMonth();
    $previousMonthEnd = Carbon::now()->subMonths(2)->endOfMonth();

    $lastMonthSpend = Order::where('user_id', Auth::id())
        ->whereBetween('created_at', [
            $lastMonthStart,
            $lastMonthEnd,
        ])
        ->sum('total');

    $previousMonthSpend = Order::where('user_id', Auth::id())
        ->whereBetween('created_at', [
            $previousMonthStart,
            $previousMonthEnd,
        ])
        ->sum('total');

    if ($previousMonthSpend > 0) {
        $percentage = (
            ($lastMonthSpend - $previousMonthSpend)
            / $previousMonthSpend
        ) * 100;
    } else {
        $percentage = $lastMonthSpend > 0 ? 100 : 0;
    }

    return [
        'monthly_spend' => round($lastMonthSpend, 2),
        'previous_month_spend' => round($previousMonthSpend, 2),
        'percentage' => round($percentage, 2),
    ];
}

public function monthlyOrdersStats(): array
{
    $startOfMonth = Carbon::now()->startOfMonth();
    $endOfMonth = Carbon::now()->endOfMonth();

    $orders = Order::where('user_id', Auth::id())
        ->whereBetween('created_at', [
            $startOfMonth,
            $endOfMonth,
        ])
        ->orderBy('created_at')
        ->get(['id', 'created_at']);

    $ordersCount = $orders->count();

    $averageDaysBetweenOrders = null;

    if ($ordersCount > 1) {
        $totalHours = 0;

        for ($i = 1; $i < $ordersCount; $i++) {
            $previousOrder = Carbon::parse($orders[$i - 1]->created_at);
            $currentOrder = Carbon::parse($orders[$i]->created_at);

            $totalHours += $previousOrder->diffInHours($currentOrder);
        }

        $averageDaysBetweenOrders = round(
            $totalHours / 24 / ($ordersCount - 1),
            1
        );
    }

    return [
        'orders_count' => $ordersCount,
        'average_days_between_orders' => $averageDaysBetweenOrders,
    ];
}


 public function getTotalSaving(): float
    {
        $startOfMonth = now()->startOfMonth();
        $endOfMonth = now()->endOfMonth();

        $orders = Order::query()
            ->where('user_id', Auth::id())
            ->whereBetween('created_at', [
                $startOfMonth,
                $endOfMonth,
            ])
            ->with('coupon')
            ->get();

        $totalSaving = $orders->sum(function ($order) {

            if (!$order->coupon) {
                return 0;
            }

            // نفس الـ Checkout:
            // subtotal + tax = amount before coupon
            $amountBeforeCoupon =
                (float) $order->subtotal +
                (float) $order->tax;

            if ($order->coupon->discount_type === 'percentage') {
                $discount =
                    ($amountBeforeCoupon * (float) $order->coupon->discount_value)
                    / 100;
            } else {
                $discount = (float) $order->coupon->discount_value;
            }

            // نفس الـ Checkout:
            // discount cannot be greater than amount before coupon
            return min($discount, $amountBeforeCoupon);
        });

        return round($totalSaving, 2);
    }

 

public function getAverageOrderValue(): float
{
    $orders = Order::query()
        ->where('user_id', Auth::id())
        ->latest('created_at')
        ->limit(8)
        ->get(['total']);

    if ($orders->isEmpty()) {
        return 0;
    }

    return round($orders->avg('total'), 2);
}


 
    public function     getCategoryPurchasePercentage(): array
    {
        $userId = Auth::id();

        // إجمالي عدد الأوردرات للـ user
        $totalOrders = Order::where('user_id', $userId)->count();

        // مفيش orders
        if ($totalOrders === 0) {
            return [];
        }

        $categories = DB::table('categories')
            ->join('products', 'products.category_id', '=', 'categories.id')
            ->join('order_items', 'order_items.product_id', '=', 'products.id')
            ->join('order as orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.user_id', $userId)
            ->select(
                'categories.id',
                'categories.name_en',
                'categories.name_ar',
                DB::raw('COUNT(DISTINCT orders.id) as orders_count')
            )
            ->groupBy(
                'categories.id',
                'categories.name_en',
                'categories.name_ar'
            )
            ->orderByDesc('orders_count')->limit(4)
            ->get();

        return $categories->map(function ($category) use ($totalOrders) {

            $percentage = ($category->orders_count / $totalOrders) * 100;

            return [
                'category_id' => $category->id,

                'category' => app()->getLocale() === 'ar'
                    ? $category->name_ar
                    : $category->name_en,

                'orders_count' => (int) $category->orders_count,

                'percentage' => round($percentage, 1),
            ];
        })->values()->toArray();
    
        
}

public function getTopPurchases(int $limit = 4): array
{
    $userId = Auth::id();

    return DB::table('order_items')
        ->join('order as orders', 'orders.id', '=', 'order_items.order_id')
        ->join('products', 'products.id', '=', 'order_items.product_id')
        ->where('orders.user_id', $userId)
        ->select(
            'products.id',
            'products.name',
            'products.image',
            DB::raw('SUM(order_items.quantity) as purchase_count')
        )
        ->groupBy(
            'products.id',
            'products.name',
            'products.image'
        )
        ->orderByDesc('purchase_count')
        ->limit($limit)
        ->get()
        ->map(function ($product) {
            return (object) [
                'id' => $product->id,
                'name' => $product->name,
                'image' => $product->image,
                'purchase_count' => (int) $product->purchase_count,
            ];
        })
        ->values()
        ->all();
}   

public function getRecentOrder(): array
{
    $orders = Order::query()
        ->where('user_id', Auth::id())
        ->withCount('items')
        ->with([
            'deliveries' => function ($query) {
                $query->latest('created_at');
            }
        ])
        ->latest('created_at')
        ->limit(3)
        ->get();

    return $orders->map(function ($order) {

        $delivery = $order->deliveries->first();

        return (object) [
            'id' => $order->id,
            'status' => $order->status,
            'items_count' => $order->items_count,
            'total' => (float) $order->total,
            'delivery_time' => $delivery?->eta,
        ];
    })->values()->all();
}
}
