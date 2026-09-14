<?php

namespace App\Http\Controllers\Api;

use App\Events\ProductAddedToFavorite;
use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FavoriteToggleController extends Controller
{
    use ApiResponse;
    public function toggle(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
        ]);

        $user = $request->user();

        $favorite = Favorite::where('user_id', $user->id)
            ->where('product_id', $validated['product_id'])
            ->first();

        // موجود بالفعل => Remove
        if ($favorite) {
            $favorite->delete();

            return $this->success(
                'Product removed from Favorites successfully.',
                
                200
            );
        }

        

        // مش موجود => Add
        $favorite = Favorite::create([
            'product_id' => $validated['product_id'],
            'user_id'    => $user->id,
        ]);

   
        event(new ProductAddedToFavorite($favorite));

        return $this->success(
            'Product added to Favorites successfully.',
            $favorite,
            201
        );
    }
}