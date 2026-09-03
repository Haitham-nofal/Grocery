<?php

namespace App\Http\Controllers;

use App\Models\Product;
use app\traits\ApiJsonTrait;
use Illuminate\Http\Request;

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
            return $this->failedApi("failed to indexing products","products",404);
        }
        return $this->successApi("products returned successfully","products",$products);

    }
}
