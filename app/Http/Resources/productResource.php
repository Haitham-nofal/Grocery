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
            'category_id'    => $this->category_id,
            'name'           => $this->name,
            'description'    => $this->descreption,
            'how_to_use'     => $this->how_to_use,
            'image'          => $this->image,
            'quantity'       => $this->quantity,
            'price'          => $this->price,
            'discount_price' => $this->discount_price,
            'average_rating' => $this->average_rating,
            'ratings'        => RatingResource::collection($this->ratings),

        ];
    }
}
