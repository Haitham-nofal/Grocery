<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Traits\ApiResponse;
use App\Models\OrderItem;
use App\Models\Product;

class ProductController extends Controller
{
  use ApiResponse;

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
