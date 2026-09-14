<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Resources\ProductResource;
use App\Traits\ApiResponse;
use App\Models\OrderItem;
use App\Models\Product;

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

  public function show(Product $product) {
    $product->load('ratings.user');

    return $this->success(new ProductResource($product));
  }

  public function boughtTogether(Product $product) {
    $orderIds = $product->orders()->pluck('order_id');

    $productsIds = OrderItem::whereIn('order_id', $orderIds)->pluck('product_id');

    $relatedProducts = Product::whereIn('id', $productsIds)->get();

    return $this->success(ProductResource::collection($relatedProducts));
  }
}
