<?php

namespace App\Policies;

use App\Models\User;
use App\Models\SpinEntry;

class SpinEntryPolicy
{
    public function view(User $user, SpinEntry $spinEntry): bool
    {
        return $spinEntry->client && $spinEntry->client->user_id === $user->id;
    }

    public function update(User $user, SpinEntry $spinEntry): bool
    {
        return $spinEntry->client && $spinEntry->client->user_id === $user->id;
    }

    public function delete(User $user, SpinEntry $spinEntry): bool
    {
        return $spinEntry->client && $spinEntry->client->user_id === $user->id;
    }
}
