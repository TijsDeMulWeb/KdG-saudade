<?php

namespace App\Policies;

use App\Models\Plan;
use App\Models\User;
use App\Models\Venue;

class PlanPolicy
{
    /** Venues need a profile before there is anything to put a plan on. */
    public function viewAny(User $user): bool
    {
        if ($user->can('manage venue')) {
            return $user->can('manageOwn', Venue::class);
        }

        return $user->can('use app');
    }

    /** Code looks plans up by key, so the set of plans is fixed. */
    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Plan $plan): bool
    {
        return $user->can('access admin panel');
    }

    public function delete(User $user, Plan $plan): bool
    {
        return false;
    }

    public function subscribe(User $user, Plan $plan): bool
    {
        return $this->viewAny($user) && $plan->audience === $user->planAudience();
    }
}
