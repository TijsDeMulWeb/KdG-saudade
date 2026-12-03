<?php

namespace App\Policies;

use App\Models\Follow;
use App\Models\User;

class FollowPolicy
{
    public function update(User $user, Follow $follow): bool
    {
        if (! $follow->isPending()) {
            return false;
        }

        return $follow->followed_id === $user->id;
    }

    /** The follower unfollows or cancels, the followed person declines or removes a follower. */
    public function delete(User $user, Follow $follow): bool
    {
        return in_array($user->id, [$follow->follower_id, $follow->followed_id]);
    }
}
