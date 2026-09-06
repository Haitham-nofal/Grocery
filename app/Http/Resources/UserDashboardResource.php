<?php

namespace App\Http\Resources;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserDashboardResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'user_id' => $this['user']->id,
            'current_cart' => $this['current_cart']->map(fn (Order $order) => $this->orderData($order))->values(),
            'active_orders' => $this['active_orders']->map(fn (Order $order) => $this->orderData($order))->values(),
            'credits' => (float) $this['credits'],
        ];
    }

    /**
     * @return array{id: int, status: string, total: string, items: array<int, string>}
     */
    private function orderData(Order $order): array
    {
        return [
            'id' => $order->id,
            'status' => $order->status,
            'total' => $order->total,
            'items' => $order->products->pluck('name')->values()->all(),
        ];
    }
}
