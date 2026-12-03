<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\User;
use App\Models\Venue;

class EventPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('manageOwn', Venue::class);
    }

    public function create(User $user): bool
    {
        return $user->can('manageOwn', Venue::class);
    }

    public function update(User $user, Event $event): bool
    {
        return $user->can('update', $event->venue);
    }

    public function delete(User $user, Event $event): bool
    {
        return $this->update($user, $event);
    }
}
