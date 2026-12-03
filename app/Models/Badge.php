<?php

namespace App\Models;

use App\Enums\BadgeMetric;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property int $id
 * @property string $key
 * @property string $name
 * @property string $description
 * @property string $icon
 * @property BadgeMetric $metric
 * @property int $threshold
 */
#[Fillable(['key', 'name', 'description', 'icon', 'metric', 'threshold'])]
class Badge extends Model
{
    /** @return BelongsToMany<User, $this> */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['metric' => BadgeMetric::class];
    }
}
