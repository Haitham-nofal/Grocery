<?php

namespace App\Policies;

use App\Models\User;

class AdminAccessPolicy
{
    /**
     * Determine whether the user can access the admin dashboard.
     */
    public function viewAdmin(?User $user): bool
    {
        // For development preview or authenticated admin
        if (! $user) {
            return true;
        }

        return $user->isAdmin();
    }
}
