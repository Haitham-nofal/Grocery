<?php

namespace App\Http\Controllers;

use App\Models\Product;

use Illuminate\Http\Request;
use App\Http\Resources\ProductResource;
use App\Traits\ApiJsonTrait;

class ProductsController extends Controller
{
    use ApiJsonTrait;
    
    public function index(Request $request){
        $query = Product::query();
        if($request->filled("search")){
            $query->where("name",'like',"%{$request->search}%");
        };
        $products = $query->paginate(10)->withQueryString();
        if($products->isEmpty()){
            return $this->errorApiTrait("failed to indexing products",404);
        }
        return $this->successApiTrait("products returned successfully",ProductResource::collection($products));

    }
}
