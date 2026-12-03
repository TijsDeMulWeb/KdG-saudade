<?php

namespace App\Actions\Friends;

use App\Models\Friendship;
use App\Models\User;

class SendFriendRequestAction
{
    public function execute(User $requester, User $addressee): Friendship
    {
        $friendship = Friendship::between($requester, $addressee)->first();

        if (! $friendship) {
            return Friendship::create([
                'requester_id' => $requester->id,
                'addressee_id' => $addressee->id,
            ]);
        }

        if ($friendship->isPending()) {
            // Asking someone who already asked you counts as saying yes.
            if ($friendship->addressee_id === $requester->id) {
                $friendship->accept();
            }
        }

        return $friendship;
    }
}
