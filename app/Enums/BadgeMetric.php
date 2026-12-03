<?php

namespace App\Enums;

use App\Models\Invite;
use App\Models\Invitee;
use App\Models\User;

/** What a badge counts. Which badges exist, and from how many, is data. */
enum BadgeMetric: string
{
    case PlansJoined = 'plans-joined';
    case MeetupsOrganised = 'meetups-organised';
    case CheckIns = 'check-ins';
    case CategoriesExplored = 'categories-explored';

    public function label(): string
    {
        return match ($this) {
            self::PlansJoined => __('Plans joined'),
            self::MeetupsOrganised => __('Meetups organised'),
            self::CheckIns => __('Check-ins'),
            self::CategoriesExplored => __('Categories explored'),
        };
    }

    public function countFor(User $user): int
    {
        return match ($this) {
            self::PlansJoined => Invite::confirmed()
                ->whereHas('invitees', fn ($invitees) => $invitees->where('user_id', $user->id)->whereRelation('status', 'key', RsvpStatus::Accepted->value))
                ->count(),
            self::MeetupsOrganised => Invite::confirmed()->where('organizer_id', $user->id)->count(),
            self::CheckIns => Invitee::checkedIn()->where('user_id', $user->id)->count(),
            self::CategoriesExplored => Invite::whereNotNull('category_id')
                ->whereHas('invitees', fn ($invitees) => $invitees->where('user_id', $user->id)->whereNotNull('checked_in_at'))
                ->distinct()
                ->count('category_id'),
        };
    }
}
