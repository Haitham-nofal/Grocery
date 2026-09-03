<?php

namespace App\Http\Controllers;

use App\Models\Category;
use app\traits\ApiJsonTrait;
use App\Http\Resources\categoryResource;
class CategoryController extends Controller
{
    use ApiJsonTrait;
    public function index(){
        $categories=Category::all();
        if($categories->isEmpty()){
          return $this->errorApiTrait("failed to index categories",404);

        }
          return $this->successApiTrait("all categories indexed successfully",categoryResource::collection($categories),200) ;
    }

}
