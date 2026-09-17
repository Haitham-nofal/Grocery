<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
     
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'address_id' => $this->address_id,
            'coupon_id' => $this->coupon_id,
            'subtotal' => $this->subtotal,
            'tax' => $this->tax,
            'delivery_fee' => $this->delivery_fee,
            'total' => $this->total,
            'status' => $this->status,
            'fulfillment_type' => $this->fulfillment_type,
            'schedule_delivery' => $this->schedule_delivery,
            'delivery_speed' => $this->delivery_speed,
            'created_at' => $this->created_at,
            'address' => $this->whenLoaded('address'),
            'coupon' => $this->whenLoaded('coupon'),
            'items' => $this->whenLoaded('items', fn () => $this->items->map(fn ($item) => [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price,
                'product' => $item->product,
            ])->values()),
        ];
    }
}
