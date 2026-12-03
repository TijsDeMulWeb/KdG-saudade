<?php

namespace App\Actions;

use App\Models\Plan;
use App\Models\User;

/** The prototype has no checkout: a plan is active the moment it is chosen. */
class SubscribeToPlanAction
{
    public function execute(User $user, Plan $plan): void
    {
        if ($plan->audience === Plan::VENUE) {
            $user->venue?->plan()->associate($plan)->save();

            return;
        }

        $user->plan()->associate($plan)->save();
    }
}
