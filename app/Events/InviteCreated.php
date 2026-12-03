<?php

namespace App\Events;

use App\Models\Invite;
use Illuminate\Foundation\Events\Dispatchable;

class InviteCreated
{
    use Dispatchable;

    public function __construct(public Invite $invite) {}
}
