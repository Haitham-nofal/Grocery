<?php

namespace App\Http\Controllers;

use App\Http\Resources\OrderHistoryCollection;
use App\Models\User;

class OrderHistoryController extends Controller
{
    public function show(): OrderHistoryCollection
    {
        $user = User::query()
            ->with(['orders.products:id,name'])
            ->findOrFail(1);

        return OrderHistoryCollection::make($user->orders)
            ->additional(['user_id' => $user->id]);
    }
}
