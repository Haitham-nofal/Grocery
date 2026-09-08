<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use App\Traits\ApiResponse;

class FavoriteController extends Controller
{
    use ApiResponse;

    public function store(Product $product)
    {
        $user = User::findOrFail(1);
        $user->favorites()->syncWithoutDetaching([$product->id]);

        return $this->success(null, 'Product added to favorites');
    }

    public function destroy(Product $product)
    {
        $user = User::findOrFail(1);
        $user->favorites()->detach($product->id);

        return $this->success(null, 'Product removed from favorites');
    }
}
