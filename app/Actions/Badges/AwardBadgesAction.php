<?php

namespace App\Actions\Badges;

use App\Models\Badge;
use App\Models\User;
use App\Notifications\BadgeAwarded;

class AwardBadgesAction
{
    public function execute(User $user): void
    {
        $missing = Badge::whereDoesntHave('users', fn ($users) => $users->whereKey($user->id))->get();

        foreach ($missing as $badge) {
            if ($badge->metric->countFor($user) < $badge->threshold) {
                continue;
            }

            $user->badges()->attach($badge);
            $user->notify(new BadgeAwarded($badge));
        }
    }
}
