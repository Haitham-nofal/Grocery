<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;

class CategoryPolicy
{
    public function viewAny(?User $user): bool
    {
        return $user && $user->isAdmin();
    }

    public function create(?User $user): bool
    {
        return $user && $user->isAdmin();
    }

    public function update(?User $user, ?Category $category = null): bool
    {
        return $user && $user->isAdmin();
    }

    public function delete(?User $user, ?Category $category = null): bool
    {
        return $user && $user->isAdmin();
    }
}
