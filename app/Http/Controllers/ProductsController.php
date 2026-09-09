<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Traits\ApiJsonTrait;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    use ApiJsonTrait;

    public function index(Request $request)
    {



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
            return $this->errorApiTrait('No products found', null, 404);
        }




        return $this->successApiTrait(
            'Products retrieved successfully',
            ProductResource::collection($products)->response()->getData(true)
        );
    }
}
