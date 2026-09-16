<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Traits\ApiResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    use ApiResponse,AuthorizesRequests;

    public function index(Request $request)
    {
        $orders = $request->user()
            ->orders()
            ->with([
                'items:id,order_id,product_id,quantity',
                'items.product:id,name,price',
            ])
            ->latest()
            ->paginate(10);

        return $this->success(OrderResource::collection($orders), 'orders indexed successfully');

    }

    public function show(Request $request, Order $order)
    {
        $this->authorize('view', $order);

        return $this->success($order->load('items:id,order_id,product_id,quantity',
            'items.product:id,name,price'), 'order showed successfully');
    }
}
