<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FavoriteResource extends JsonResource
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

            'product' => [
                'id' => $this->product?->id,
                'name' => $this->product?->name,
                'description' => $this->product?->descreption,
                'image' => $this->product?->image,
                'price' => $this->product?->price,
                'discount_price' => $this->product?->discount_price,
            ],

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
