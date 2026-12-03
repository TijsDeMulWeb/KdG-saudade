<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/**
 * @property int $id
 * @property int $invite_id
 * @property int $user_id
 * @property string $path
 * @property bool $on_profile
 * @property-read Invite $invite
 * @property-read User $user
 */
#[Fillable(['user_id', 'path', 'on_profile'])]
class MeetupPhoto extends Model
{
    public static int $maximumPerPerson = 20;

    protected static function booted(): void
    {
        static::deleted(fn (MeetupPhoto $photo) => Storage::disk('public')->delete($photo->path));
    }

    /** @return BelongsTo<Invite, $this> */
    public function invite(): BelongsTo
    {
        return $this->belongsTo(Invite::class);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function url(): string
    {
        return Storage::disk('public')->url($this->path);
    }

    /** @param Builder<MeetupPhoto> $query */
    #[Scope]
    protected function onProfile(Builder $query): void
    {
        $query->where('on_profile', true);
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['on_profile' => 'boolean'];
    }
}
