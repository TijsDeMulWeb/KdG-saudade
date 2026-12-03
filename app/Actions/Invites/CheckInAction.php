<?php

namespace App\Actions\Invites;

use App\Events\CheckedIn;
use App\Models\Invite;
use App\Models\User;

class CheckInAction
{
    public function execute(Invite $invite, User $user): void
    {
        $invite->invitees()->where('user_id', $user->id)->firstOrFail()->update(['checked_in_at' => now()]);

        CheckedIn::dispatch($invite, $user);
    }
}
