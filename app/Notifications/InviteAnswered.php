<?php

namespace App\Notifications;

use App\Enums\RsvpStatus;
use App\Models\Invite;
use App\Models\User;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InviteAnswered extends Notification
{
    public function __construct(public Invite $invite, public User $guest, public RsvpStatus $answer) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject($this->message())
            ->line($this->message())
            ->action(__('See who is coming'), route('invites.show', $this->invite));
    }

    /** @return array<string, mixed> */
    public function toArray(object $notifiable): array
    {
        return ['message' => $this->message(), 'invite_id' => $this->invite->id];
    }

    protected function message(): string
    {
        $replacements = ['name' => $this->guest->name, 'title' => $this->invite->title];

        if ($this->answer === RsvpStatus::Accepted) {
            return __(':name is coming to :title', $replacements);
        }

        return __(':name can\'t make it to :title', $replacements);
    }
}
