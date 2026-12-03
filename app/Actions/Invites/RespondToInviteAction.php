<?php

namespace App\Actions\Invites;

use App\Enums\RsvpStatus;
use App\Events\InviteAccepted;
use App\Models\Invite;
use App\Models\User;
use App\Notifications\InviteAnswered;

class RespondToInviteAction
{
    public function execute(Invite $invite, User $user, RsvpStatus $answer): void
    {
        $invitee = $invite->invitees()->where('user_id', $user->id)->firstOrFail();

        if ($invitee->rsvp() === $answer) {
            return;
        }

        $invitee->update(['invite_status_id' => $answer->status()->id, 'responded_at' => now()]);

        $invite->organizer?->notify(new InviteAnswered($invite, $user, $answer));

        if ($answer === RsvpStatus::Accepted) {
            InviteAccepted::dispatch($invite, $user);
        }
    }
}
