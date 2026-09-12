<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Traits\ApiJsonTrait;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

 

class ProductsController extends Controller
{
    use ApiResponse;
    
    public function index(Request $request){

        $query = Product::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        $products = $query->paginate(10)->withQueryString();


        if ($products->isEmpty()) {
            return $this->error('No products found',  404);
        }




        return $this->success(
            'Products retrieved successfully',
            ProductResource::collection($products)->response()->getData(true)
        );
    
}
    }