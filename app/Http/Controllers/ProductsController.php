<?php

namespace App\Http\Controllers;

use App\Models\Product;


use Illuminate\Http\Request;
use App\Http\Resources\productResource;

use App\Traits\ApiResponse;

 
use App\Http\Resources\ProductResource;

use Illuminate\Support\Facades\Request;


class ProductsController extends Controller
{
    use ApiResponse;
    
    public function index(Request $request){
        $query = Product::query();
        if($request->filled("search")){
            $query->where("name",'like',"%{$request->search}%");
        };
        $products = $query->paginate(10)->withQueryString();
        if($products->isEmpty()){
            return $this->error("failed to indexing products",404);
        }

        return $this->success(productResource::collection($products),"products returned successfully");

        return $this->successApiTrait("products returned successfully",ProductResource::collection($products));


    }
}
