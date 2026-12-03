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

    public function subscribe(User $user, Plan $plan): bool
    {
        return $this->viewAny($user) && $plan->audience === $user->planAudience();
    }
}
