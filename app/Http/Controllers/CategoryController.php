<?php

namespace App\Http\Controllers;

use App\Models\Category;
use app\traits\ApiJsonTrait;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    use ApiJsonTrait;
    public function index(){
        $categories=Category::all();
        if($categories->isEmpty()){
          return $this->failedApi("failed to index categories","categories",404);

        }
          return $this->successApi("all categories indexed successfully","categories",$categories,200) ;
    }

}
