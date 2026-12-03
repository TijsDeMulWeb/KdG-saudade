<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property int $idea_card_id
 * @property bool $liked
 * @property-read IdeaCard $ideaCard
 */
#[Fillable(['user_id', 'idea_card_id', 'liked'])]
class Swipe extends Model
{
    protected static function booted(): void
    {
        $updateScore = fn (Swipe $swipe) => CategoryScore::recalculate($swipe->user_id, $swipe->ideaCard->category_id);

        static::saved($updateScore);
        static::deleted($updateScore);
    }

    /** @return BelongsTo<IdeaCard, $this> */
    public function ideaCard(): BelongsTo
    {
        return $this->belongsTo(IdeaCard::class);
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['liked' => 'boolean'];
    }
}
