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
            'id' => $this->id, 'user_id' => $this->user_id, 'address_id' => $this->address_id, 'coupon_id' => $this->coupon_id, 'subtotal' => $this->subtotal, 'tax' => $this->tax, 'delivery_fee' => $this->delivery_fee, 'total' => $this->total, 'status' => $this->status, 'fulfillment_type' => $this->fulfillment_type, 'schedule_delivery' => $this->schedule_delivery, 'delivery_speed' => $this->delivery_speed,
        ];
    }
}
