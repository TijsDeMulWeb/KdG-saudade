<?php

namespace App\Actions\Follows;

use App\Models\Follow;
use App\Models\User;

class FollowUserAction
{
    public function execute(User $follower, User $followed): Follow
    {
        return Follow::firstOrCreate(
            ['follower_id' => $follower->id, 'followed_id' => $followed->id],
            ['accepted_at' => $followed->is_private ? null : now()],
        );
    }
}
