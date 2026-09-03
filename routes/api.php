<?php

use App\Http\Controllers\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/products/{product}', [ProductController::class, 'show']);
Route::get('/products/{product}/bought-together', [ProductController::class, 'boughtTogether']);