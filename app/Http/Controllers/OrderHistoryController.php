<?php

namespace App\Http\Controllers;

use App\Http\Resources\OrderHistoryCollection;
use Illuminate\Http\Request;

class OrderHistoryController extends Controller
{
    public function show(Request $request): OrderHistoryCollection
    {
        $user = $request->user()->loadMissing(['orders.products:id,name']);

        return OrderHistoryCollection::make($user->orders)
            ->additional(['user_id' => $user->id]);
    }
}
