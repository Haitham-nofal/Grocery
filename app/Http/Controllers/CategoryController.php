<?php

namespace App\Http\Controllers;

use App\Models\Category;


use App\Http\Resources\categoryResource;

use App\Traits\ApiResponse;

use App\Http\Resources\CategoryResource;


class CategoryController extends Controller
{
    use ApiResponse;
    public function index(){
        $categories=Category::paginate(10);
        if($categories->isEmpty()){
          return $this->error("failed to index categories",404);

        }
checkout
          return $this->success(categoryResource::collection($categories),"all categories indexed successfully") ;

          return $this->successApiTrait("all categories indexed successfully",CategoryResource::collection($categories),200) ;

    }

}
