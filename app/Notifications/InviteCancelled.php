<?php

namespace App\Notifications;

use App\Models\Invite;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InviteCancelled extends Notification
{
    public string $message;

    public function __construct(Invite $invite)
    {
        $this->message = __(':name cancelled :title (:period)', [
            'name' => $invite->organizerName(),
            'title' => $invite->title,
            'period' => $invite->periodLabel(),
        ]);
    }

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)->subject($this->message)->line($this->message);
    }

    /** @return array<string, mixed> */
    public function toArray(object $notifiable): array
    {
        return ['message' => $this->message];
    }
}
