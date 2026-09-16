<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FavoriteResource;
use App\Models\Favorite;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    use ApiResponse;

    /**
     * Handle the incoming request.
     */
    public function index(Request $request)
    {
        $favorites = Favorite::with('product')
            ->where('user_id', $request->user()->id)
            ->get();

        if ($favorites->isEmpty()) {
            return $this->error(
                'No favorite products found.',
                404
            );
        }

        return $this->success(

            FavoriteResource::collection($favorites),
            'Coupons created successfully',

        );
    }
}
