<?php

namespace App\Policies;

use App\Models\Group;
use App\Models\User;

class GroupPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('use app');
    }

    public function create(User $user): bool
    {
        return $user->can('use app');
    }

    public function view(User $user, Group $group): bool
    {
        return $group->hasMember($user);
    }

    public function update(User $user, Group $group): bool
    {
        return $group->owner_id === $user->id;
    }

    public function delete(User $user, Group $group): bool
    {
        return $this->update($user, $group);
    }

    /** The owner cannot leave, they delete the group instead. */
    public function leave(User $user, Group $group): bool
    {
        if ($group->owner_id === $user->id) {
            return false;
        }

        return $group->hasMember($user);
    }
}
