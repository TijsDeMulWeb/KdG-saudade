<?php

namespace App\Policies;

use App\Models\Friendship;
use App\Models\User;

class FriendshipPolicy
{
    public function update(User $user, Friendship $friendship): bool
    {
        if (! $friendship->isPending()) {
            return false;
        }

        return $friendship->addressee_id === $user->id;
    }

    public function delete(User $user, Friendship $friendship): bool
    {
        if (! $friendship->isPending()) {
            return false;
        }

        return in_array($user->id, [$friendship->requester_id, $friendship->addressee_id]);
    }
}
