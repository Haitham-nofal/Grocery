<?php

namespace App\Http\Resources;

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
        return[
            "id"=>$this->id,
            // "name_en"=>$this->name_en,
            // "name_ar"=>$this->name_ar,
            "name"=>$this->name,
            "image"=> asset("storage/".$this->image),
            "price"=>$this->price,
            "discount_price"=>$this->discount,
            "descreption"=>$this->descreption,
            "how_to_use"=>$this->how_to_use,
            "quantity"=>$this->quantity,
            "category_id"=>$this->category_id,
        ];
    }
}
