<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Winner;

class WinnerPolicy
{
    public function view(User $user, Winner $winner): bool
    {
        return $winner->client && $winner->client->user_id === $user->id;
    }
}
