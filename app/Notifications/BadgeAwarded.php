<?php

namespace App\Notifications;

use App\Models\Badge;
use Illuminate\Notifications\Notification;

class BadgeAwarded extends Notification
{
    public function __construct(public Badge $badge) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /** @return array<string, mixed> */
    public function toArray(object $notifiable): array
    {
        return ['message' => __('You earned the badge ":name"', ['name' => $this->badge->name])];
    }
}
