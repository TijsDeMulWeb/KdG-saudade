<?php

namespace App\Policies;

use App\Enums\PlanFeature;
use App\Models\User;
use App\Models\Venue;

class VenuePolicy
{
    public function view(User $user, Venue $venue): bool
    {
        return $user->can('use app') || $this->update($user, $venue);
    }

    public function create(User $user): bool
    {
        return $user->can('manage venue') && $user->venue()->doesntExist();
    }

    public function viewAny(User $user): bool
    {
        return $user->can('access admin panel');
    }

    public function delete(User $user, Venue $venue): bool
    {
        return $user->can('access admin panel');
    }

    /** For pages about "my venue", which need one to exist. */
    public function manageOwn(User $user): bool
    {
        return $user->can('manage venue') && $user->venue !== null;
    }

    public function update(User $user, Venue $venue): bool
    {
        if ($user->can('access admin panel')) {
            return true;
        }

        return $user->can('manage venue') && $venue->user_id === $user->id;
    }

    public function viewStatistics(User $user, Venue $venue): bool
    {
        return $this->update($user, $venue) && $venue->plan->hasFeature(PlanFeature::BasicStats);
    }

    public function viewExtendedStatistics(User $user, Venue $venue): bool
    {
        return $this->update($user, $venue) && $venue->plan->hasFeature(PlanFeature::ExtendedStats);
    }

    public function offerGroupDeals(User $user, Venue $venue): bool
    {
        return $this->update($user, $venue) && $venue->plan->hasFeature(PlanFeature::GroupOffers);
    }
}
