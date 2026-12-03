<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $category_id
 * @property string $title
 * @property string $description
 * @property-read Category $category
 */
#[Fillable(['category_id', 'title', 'description'])]
class IdeaCard extends Model
{
    /** @return BelongsTo<Category, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** @return HasMany<Swipe, $this> */
    public function swipes(): HasMany
    {
        return $this->hasMany(Swipe::class);
    }

    /** @param Builder<IdeaCard> $query */
    #[Scope]
    protected function notSwipedBy(Builder $query, User $user): void
    {
        $query->whereDoesntHave('swipes', fn (Builder $swipes) => $swipes->where('user_id', $user->id));
    }
}
