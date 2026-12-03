<?php

namespace App\Notifications;

use App\Models\Invite;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InviteReceived extends Notification
{
    public function __construct(public Invite $invite) {}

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
            ->line($this->invite->periodLabel().', '.$this->invite->location)
            ->action(__('Reply'), route('invites.show', $this->invite));
    }

    /** @return array<string, mixed> */
    public function toArray(object $notifiable): array
    {
        return ['message' => $this->message(), 'invite_id' => $this->invite->id];
    }

    protected function message(): string
    {
        return __(':name invites you: :title', ['name' => $this->invite->organizerName(), 'title' => $this->invite->title]);
    }
}
