<?php

namespace App\Policies;

use App\Models\CRM\Opportunity;
use App\Models\User;

class OpportunityPolicy
{
    public function view(User $user, Opportunity $opportunity): bool
    {
        return $user->tenant_id !== null && $user->tenant_id === $opportunity->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->tenant_id !== null;
    }

    public function update(User $user, Opportunity $opportunity): bool
    {
        return $user->tenant_id !== null && $user->tenant_id === $opportunity->tenant_id;
    }

    public function delete(User $user, Opportunity $opportunity): bool
    {
        return $user->tenant_id !== null && $user->tenant_id === $opportunity->tenant_id;
    }
}
