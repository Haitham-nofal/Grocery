<?php

namespace App\Policies;

use App\Models\Delivery;
use App\Models\User;

class DeliveryPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, ?Delivery $delivery = null): bool
    {
        return true;
    }

    public function assign(?User $user): bool
    {
        return ! $user || $user->isAdmin();
    }

    public function update(?User $user, ?Delivery $delivery = null): bool
    {
        return ! $user || $user->isAdmin();
    }
}
