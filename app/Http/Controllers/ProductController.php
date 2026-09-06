<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Traits\ApiResponse;

class ProductController extends Controller
{
  use ApiResponse;

  public function show(Product $product) {
    $product->load('ratings.user');

    return $this->success(new ProductResource($product));
  }
}
