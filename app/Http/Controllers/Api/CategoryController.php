<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\ProductResource;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    //
    public function getSubCategories(Category $category)
    {
        $subCategories=$category->children()->paginate(7);
        return response()->json([
            'status' => true,
            'message' => 'Subcategories retrieved successfully',
            "data"=>CategoryResource::collection($subCategories)->response()->getData(true)
        ],200);
    }
    public function search(Request $request)
    {
      $query = $request->input('query');
      $categories = Category::where('name_en', 'like', "%$query%")
          ->orWhere('name_ar', 'like', "%$query%")
          ->paginate(7);

      return response()->json([
          'status' => true,
          'message' => 'Categories retrieved successfully',
          "data"=>CategoryResource::collection($categories)->response()->getData(true)
      ],200);
    }
    public function getProducts(Category $category)
    {
        $products=$category->products()->paginate(7);
        return response()->json([
            'status' => true,
            'message' => 'Products retrieved successfully',
            "data"=>ProductResource::collection($products)->response()->getData(true)
        ],200);
    }
}
