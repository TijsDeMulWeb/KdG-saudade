<?php

namespace App\Enums;

use App\Models\InviteStatus;

enum RsvpStatus: string
{
    case Pending = 'pending';
    case Accepted = 'accepted';
    case Declined = 'declined';

    public function label(): string
    {
        return match ($this) {
            self::Pending => __('No reply yet'),
            self::Accepted => __('Coming'),
            self::Declined => __('Not coming'),
        };
    }

    public function status(): InviteStatus
    {
        return InviteStatus::where('key', $this->value)->sole();
    }
}
