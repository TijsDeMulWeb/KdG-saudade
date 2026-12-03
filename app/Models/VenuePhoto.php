<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/**
 * @property int $id
 * @property int $venue_id
 * @property string $path
 * @property-read Venue $venue
 */
#[Fillable(['path'])]
class VenuePhoto extends Model
{
    protected static function booted(): void
    {
        static::deleted(fn (VenuePhoto $photo) => Storage::disk('public')->delete($photo->path));
    }

    /** @return BelongsTo<Venue, $this> */
    public function venue(): BelongsTo
    {
        return $this->belongsTo(Venue::class);
    }

    public function url(): string
    {
        return Storage::disk('public')->url($this->path);
    }
}
