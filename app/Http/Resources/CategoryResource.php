<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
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
            "name_en"=>$this->name_en,
            "name_ar"=>$this->name_ar,
            "image" => $this->image
    ? asset("storage/" . $this->image)
    : "https://tse2.mm.bing.net/th/id/OIP.f1y5xFEf6daZ5cF4r26K9gHaEo?r=0&w=1600&h=1000&rs=1&pid=ImgDetMain&o=7&rm=3",
            "parent_id"=>$this->parent_id,
        ];
    }
}
