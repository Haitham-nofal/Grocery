<?php

namespace App\Http\Controllers;

use App\Models\Category;

use App\Http\Resources\CategoryResource;
use App\Traits\ApiJsonTrait;

class CategoryController extends Controller
{
    use ApiJsonTrait;
    public function index(){
        $categories=Category::all();
        if($categories->isEmpty()){
          return $this->errorApiTrait("failed to index categories",404);

        }
          return $this->successApiTrait("all categories indexed successfully",CategoryResource::collection($categories),200) ;
    }

}
