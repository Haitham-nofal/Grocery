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
    : "https://www.bing.com/images/search?view=detailV2&ccid=xZw8ULbh&id=248430F54C76D4F927EC9A27BDA23268E34AA359&thid=OIP.xZw8ULbhaqeov4Y4Yhdw5wHaLH&mediaurl=https%3a%2f%2fwww.cairo24.com%2fUpload%2flibfiles%2f151%2f1%2f668.jpg&cdnurl=https%3a%2f%2fth.bing.com%2fth%2fid%2fR.c59c3c50b6e16aa7a8bf8638621770e7%3frik%3dWaNK42gyor0nmg%26pid%3dImgRaw%26r%3d0&exph=1104&expw=736&q=%d8%b5%d9%88%d8%a4%d9%87+%d9%82%d8%b7%d9%87&mode=overlay&FORM=IQFRBA&ck=F4F8A699B8C64B7B1D2F2ADECE311EFB&selectedIndex=0&idpp=serp",
            "parent_id"=>$this->parent_id,
        ];
    }
}
