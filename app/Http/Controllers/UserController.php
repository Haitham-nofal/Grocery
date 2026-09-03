<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;

class UserController extends Controller
{
    public function show(): UserResource
    {
        $user = User::findOrFail(1);

        return new UserResource($user);
    }
}
