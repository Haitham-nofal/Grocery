<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, ?User $model = null): bool
    {
        return true;
    }

    public function create(?User $user): bool
    {
        return ! $user || $user->isAdmin();
    }

    public function update(?User $user, ?User $model = null): bool
    {
        return ! $user || $user->isAdmin();
    }
}
