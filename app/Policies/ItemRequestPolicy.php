<?php

namespace App\Policies;

use App\Models\ItemRequest;
use App\Models\User;

class ItemRequestPolicy
{
    public function update(User $user, ItemRequest $demande): bool
    {
        return $user->id === $demande->requester_id;
    }

    public function delete(User $user, ItemRequest $demande): bool
    {
        return $user->id === $demande->requester_id;
    }
}
