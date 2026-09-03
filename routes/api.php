<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get("subCategories/{category}",[CategoryController::class,"getSubCategories"]);
Route::get('search', [CategoryController::class, 'search']);
Route::get('productCategories/{category}', [CategoryController::class, 'getProducts']);
Route::get('productFilter', [ProductController::class, 'filter']);
