<?php

namespace App\Policies;

use App\Models\Group;
use App\Models\Invite;
use App\Models\User;

class InvitePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('use app');
    }

    public function create(User $user, Group $group): bool
    {
        return $user->can('use app') && $group->hasMember($user);
    }

    public function view(User $user, Invite $invite): bool
    {
        return $invite->inviteeFor($user) !== null;
    }

    /** The organizer is always coming, they cancel instead. */
    public function respond(User $user, Invite $invite): bool
    {
        if ($invite->organizer_id === $user->id || $invite->hasEnded()) {
            return false;
        }

        return $this->view($user, $invite);
    }

    public function checkIn(User $user, Invite $invite): bool
    {
        if (! $invite->isHappening() || ! $invite->isOn()) {
            return false;
        }

        return $invite->hasAccepted($user) && $invite->inviteeFor($user)?->checked_in_at === null;
    }

    /** The album opens when the meetup starts, for those who said they'd come. */
    public function viewAlbum(User $user, Invite $invite): bool
    {
        return $invite->hasStarted() && $invite->isOn() && $invite->hasAccepted($user);
    }

    public function delete(User $user, Invite $invite): bool
    {
        return $invite->organizer_id === $user->id && ! $invite->hasStarted();
    }
}
