<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{


    public function showUser(): JsonResponse
        {
            $user = User::findOrFail(1);

            return response()->json($user->only(['name', 'email', 'phone']));
    }       
}
