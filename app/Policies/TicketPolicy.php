<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->tenant_id !== null;
    }

    public function view(User $user, Ticket $ticket): bool
    {
        return $user->tenant_id !== null && $user->tenant_id === $ticket->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->tenant_id !== null;
    }
}
