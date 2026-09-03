<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    //
    // public function filter(Request $request)
    // {
    //     $query=Product::query();

    //     //category filter
    //     if($request->has('category_id')&&!empty($request->category_id)){
    //         $query->where('category_id',$request->category_id);
    //     }

    //     //price filter
    //     if($request->has('min_price')&&!empty($request->min_price)){
    //         $query->where('price','>=',$request->min_price);
    // }
    // if ($request->has('max_price') && is_numeric($request->max_price)) {
    //         $query->where('price', '<=', $request->max_price);
    //     }

    //     $products = $query->paginate($request->get('per_page', 7));

    //     return response()->json([
    //         'status' => true,
    //         'message' => 'Products retrieved successfully',
    //         "data"=>ProductResource::collection($products)->response()->getData(true)
    //     ],200);
    // }
}
