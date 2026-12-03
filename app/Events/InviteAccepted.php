<?php

namespace App\Events;

use App\Models\Invite;
use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;

class InviteAccepted
{
    use Dispatchable;

    public function __construct(public Invite $invite, public User $user) {}
}
