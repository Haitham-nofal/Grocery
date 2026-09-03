<?php

use App\Http\Controllers\OrderHistoryController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/user', [UserController::class, 'show']);
Route::get('/user/orders', [OrderHistoryController::class, 'show']);
