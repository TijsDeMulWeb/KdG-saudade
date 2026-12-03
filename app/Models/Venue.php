<?php

namespace App\Models;

use App\Suggestions\Coordinates;
use Database\Factories\VenueFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $user_id
 * @property int $plan_id
 * @property string $name
 * @property string $description
 * @property string $address
 * @property float $latitude
 * @property float $longitude
 * @property-read User $owner
 * @property-read Plan $plan
 */
#[Fillable(['name', 'description', 'address', 'latitude', 'longitude'])]
class Venue extends Model
{
    /** @use HasFactory<VenueFactory> */
    use HasFactory;

    public static int $maximumPhotos = 8;

    protected static function booted(): void
    {
        static::creating(function (Venue $venue) {
            $venue->plan_id ??= Plan::findByKey(Plan::defaultKeyFor(Plan::VENUE))->id;
        });

        static::deleting(fn (Venue $venue) => $venue->photos->each->delete());
    }

    /** @return BelongsTo<User, $this> */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** @return BelongsTo<Plan, $this> */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    /** @return BelongsToMany<Category, $this> */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    /** @return HasMany<VenuePhoto, $this> */
    public function photos(): HasMany
    {
        return $this->hasMany(VenuePhoto::class);
    }

    /** @return HasMany<Event, $this> */
    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function location(): Coordinates
    {
        return new Coordinates($this->latitude, $this->longitude);
    }

    public function hasRoomForPhotos(): bool
    {
        return $this->photos()->count() < self::$maximumPhotos;
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }
}
