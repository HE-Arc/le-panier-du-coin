<?php

namespace App\Policies;

use App\Models\Request as Demande;
use App\Models\User;

class RequestPolicy
{
    public function update(User $user, Demande $demande): bool
    {
        return $user->id === $demande->requester_id;
    }

    public function delete(User $user, Demande $demande): bool
    {
        return $user->id === $demande->requester_id;
    }
}
