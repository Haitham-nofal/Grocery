<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Product;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductsController extends Controller
{
  use ApiResponse;

  public function index(Request $request)
  {

    $query = Product::with('category');

    if ($request->filled('search')) {
      $query->where('name', 'like', "%{$request->search}%");
    }

    if ($request->filled('category_id')) {
      $category = Category::with('children')->find($request->category_id);
      if ($category) {
        $categoryIds = $category->children->pluck('id')->push($category->id);
        $query->whereIn('category_id', $categoryIds);
      } else {
        $query->where('category_id', $request->category_id);
      }
    }

    $brand = $request->input('brand', $request->input('branch'));
    if (!empty($brand)) {
      if (is_array($brand)) {
        $query->whereIn('brand', $brand);
      } elseif (str_contains($brand, ',')) {
        $query->whereIn('brand', array_map('trim', explode(',', $brand)));
      } else {
        $query->where('brand', $brand);
      }
    }

    if ($request->filled('type')) {
      $type = $request->type;
      if (is_array($type)) {
        $query->whereIn('type', $type);
      } elseif (str_contains($type, ',')) {
        $query->whereIn('type', array_map('trim', explode(',', $type)));
      } else {
        $query->where('type', $type);
      }
    }

    $effectivePrice = DB::raw('COALESCE(discount_price, price)');

    if ($request->filled('min_price')) {
      $query->where($effectivePrice, '>=', (float) $request->min_price);
    } elseif ($request->filled('price_from')) {
      $query->where($effectivePrice, '>=', (float) $request->price_from);
    }

    if ($request->filled('max_price')) {
      $query->where($effectivePrice, '<=', (float) $request->max_price);
    } elseif ($request->filled('price_to')) {
      $query->where($effectivePrice, '<=', (float) $request->price_to);
    }

    if ($request->filled('price_range')) {
      $range = $request->price_range;
      if (is_array($range) && count($range) === 2) {
        $query->whereBetween($effectivePrice, [(float) $range[0], (float) $range[1]]);
      } elseif (is_string($range)) {
        $parts = preg_split('/[,-]/', $range);
        if (count($parts) === 2) {
          $query->whereBetween($effectivePrice, [(float) trim($parts[0]), (float) trim($parts[1])]);
        }
      }
    }

    if ($request->filled('availability')) {
      $availability = strtolower((string) $request->availability);
      if ($availability == 'in_stock') {
        $query->where('quantity', '>=', 1);
      } elseif ($availability == 'out_of_stock') {
        $query->where('quantity', '<=', 0);
      }
    }

    $perPage = (int) $request->input('limit', $request->input('per_page', 10));
    $perPage = $perPage > 0 ? $perPage : 10;

    $products = $query->latest('id')->paginate($perPage)->withQueryString();

    if ($products->isEmpty()) {

      return $this->error('No products found', 404);
    }

    return $this->paginated(
      ProductResource::collection($products),
      'Products retrieved successfully'
    );
  }

  public function show(Product $product)
  {

    $product->load('ratings.user');

    return $this->success(

      new ProductResource($product),

      'Product retrieved successfully'

    );
  }

  public function boughtTogether(Product $product)
  {

    $orderIds = $product->orders()->pluck('order_id');

    $productsIds = OrderItem::whereIn('order_id', $orderIds)->pluck('product_id');

    $relatedProducts = Product::whereIn('id', $productsIds)->get();

    return $this->success(

      ProductResource::collection($relatedProducts),

      'Related products retrieved successfully'

    );
  }
}
