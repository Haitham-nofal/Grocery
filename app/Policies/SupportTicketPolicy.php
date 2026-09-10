<?php

namespace App\Policies;

use App\Models\SupportTicket;
use App\Models\User;

class SupportTicketPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, ?SupportTicket $ticket = null): bool
    {
        return true;
    }

    public function update(?User $user, ?SupportTicket $ticket = null): bool
    {
        return ! $user || $user->isAdmin();
    }
}
