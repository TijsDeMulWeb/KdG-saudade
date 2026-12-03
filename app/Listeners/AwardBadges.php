<?php

namespace App\Listeners;

use App\Actions\Badges\AwardBadgesAction;
use App\Events\CheckedIn;
use App\Events\InviteAccepted;
use App\Events\InviteCreated;
use App\Models\User;

class AwardBadges
{
    public function __construct(protected AwardBadgesAction $awardBadges) {}

    public function handle(InviteCreated|InviteAccepted|CheckedIn $event): void
    {
        $people = [$event->invite->organizer];

        if (! $event instanceof InviteCreated) {
            $people[] = $event->user;
        }

        collect($people)
            ->filter()
            ->unique(fn (User $user) => $user->id)
            ->each($this->awardBadges->execute(...));
    }
}
