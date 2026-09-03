<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class productResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'category_id' =>$this->category_id
            , 'name' =>$this->name
            , 'descreption' =>$this->descreption
            , 'how_to_use'=>$this->how_to_use
            , 'image'=>$this->image
            , 'quantity'=>$this->quantity
            , 'price'=>$this->price
            , 'discount_price'=>$this->discount_price
        ];
    }
}
