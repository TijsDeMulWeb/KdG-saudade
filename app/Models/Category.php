<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $key
 * @property string $name
 * @property string $icon A Heroicon name.
 */
#[Fillable(['key', 'name', 'icon'])]
#[WithoutTimestamps]
class Category extends Model
{
    /** @return HasMany<Event, $this> */
    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    /** @return HasMany<IdeaCard, $this> */
    public function ideaCards(): HasMany
    {
        return $this->hasMany(IdeaCard::class);
    }
}
