<?php

namespace App\Policies;

use App\Models\Coupon;
use App\Models\User;

class CouponPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, ?Coupon $coupon = null): bool
    {
        return true;
    }

    public function create(?User $user): bool
    {
        return ! $user || $user->isAdmin();
    }

    public function delete(?User $user, ?Coupon $coupon = null): bool
    {
        return ! $user || $user->isAdmin();
    }
}
