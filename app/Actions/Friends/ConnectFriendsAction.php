<?php

namespace App\Actions\Friends;

use App\Models\Friendship;
use App\Models\User;

class ConnectFriendsAction
{
    public function execute(User $inviter, User $guest): void
    {
        $friendship = Friendship::between($inviter, $guest)->first()
            ?? Friendship::create(['requester_id' => $inviter->id, 'addressee_id' => $guest->id]);

        if ($friendship->isPending()) {
            $friendship->accept();
        }
    }
}
