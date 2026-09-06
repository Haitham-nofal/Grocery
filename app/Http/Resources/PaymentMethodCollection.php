<?php

namespace App\Http\Resources;

use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class PaymentMethodCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return $this->collection->map(fn (PaymentMethod $paymentMethod) => [
            'type' => $paymentMethod->type,
            'last_four' => $paymentMethod->last_four,
            'is_default' => $paymentMethod->is_default,
        ])->all();
    }
}
