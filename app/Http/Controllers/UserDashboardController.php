<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserDashboardResource;
use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
    public function show(Request $request): UserDashboardResource
    {
        $user = $request->user();

        return new UserDashboardResource([
            'user' => $user,
            'current_cart' => $user->orders()
                ->where('status', 'pending')
                ->with('products:id,name')
                ->get(),
            'active_orders' => $user->orders()
                ->where('status', 'shipped')
                ->with('products:id,name')
                ->get(),
            'credits' => $user->orders()
                ->where('status', 'shipped')
                ->sum('total'),
        ]);
    }
}
