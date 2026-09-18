<?php

namespace App\Http\Resources;

use App\Http\Resources\RatingResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        // return parent::toArray($request);

        return [
            'id'             => $this->id,
            'category'       => [
                'id'      => $this->category_id,
                'name_en' => $this->category->name_en,
                'name_ar' => $this->category->name_ar,
            ],
            'name'           => $this->name,
            'type'           => $this->type,
            'brand'          => $this->brand,
            'description'    => $this->descreption,
            'how_to_use'     => $this->how_to_use,
            'images' => $this->image ? [asset("storage/" . $this->image)] :null,
            'quantity'       => $this->quantity,
            // 'in_stock'       => $this->quantity > 0,
            'price'          => $this->price,
            'discount_price' => $this->discount_price,
            'average_rating' => $this->average_rating,
            'ratings'        => $this->when($request->routeIs('products.show'), fn () => RatingResource::collection($this->ratings)),

        ];
    }
}
