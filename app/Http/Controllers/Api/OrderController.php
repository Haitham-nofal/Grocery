<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    use ApiResponse,AuthorizesRequests;
    public function index(Request $request){
            // $user = $request->user();
            $user = User::find(1); // Hardcoded
            
            $orders = $user
    ->orders()
    ->with([
        'items:id,order_id,product_id,quantity',
        'items.product:id,name,price',
    ])
    ->latest()
    ->paginate(10);



        return $this->success( OrderResource::collection($orders),'orders indexed successfully');

    }
    public function show(Request $request, Order $order){
        $user = User::find(1); // Hardcoded
        // $this->authorize('view',$order); // commented out for testing
        
        return $this->success($order->load(   'items:id,order_id,product_id,quantity',
        'items.product:id,name,price'),'order showed successfully');
    }

public function orderHistory(Request $request)
{
    // $user = $request->user();
    $user = User::find(1); // Hardcoded for testing

    $query = $user->orders()
        ->with([
            'items:id,order_id,product_id,quantity,unit_price',
            'items.product:id,name,price,image',
            'address',
            'coupon',
        ])
        ->latest();

    if ($request->filled('status') && $request->status !== 'all') {
        $query->where('status', $request->status);
    }

    if ($request->filled('date_range')) {
        match ($request->date_range) {
            '30_days' => $query->where('created_at', '>=', Carbon::now()->subDays(30)),
            '2_months' => $query->where('created_at', '>=', Carbon::now()->subMonths(2)),
            '6_months' => $query->where('created_at', '>=', Carbon::now()->subMonths(6)),
            default => null,
        };
    }

    $orders = $query->paginate(10);

    return $this->success(OrderResource::collection($orders), 'Orders retrieved successfully');
}

public function reorder(Request $request, Order $order)
{
    // $user = $request->user();
    $user = User::find(1); // Hardcoded for testing

   if ($order->user_id !== $user->id) {
        return $this->error('Unauthorized action.', 403);
    }

    return DB::transaction(function () use ($user, $order) {
        $cart = Cart::firstOrCreate(['user_id' => $user->id]);

        foreach ($order->items as $item) {
            $existingItem = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $item->product_id)
                ->first();

            if ($existingItem) {
                $existingItem->quantity += $item->quantity;
                $existingItem->save();
            } else {
                CartItem::create([
                    'cart_id' => $cart->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                ]);
            }
        }

        return $this->success(null, 'Order items added to cart successfully', 200);
    });
}


}
