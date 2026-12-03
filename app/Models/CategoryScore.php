<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * How much someone likes a category: their likes minus their dislikes.
 *
 * @property int $id
 * @property int $user_id
 * @property int $category_id
 * @property int $score
 * @property-read Category $category
 */
#[Fillable(['user_id', 'category_id', 'score'])]
class CategoryScore extends Model
{
    public static function recalculate(int $userId, int $categoryId): void
    {
        $swipes = Swipe::where('user_id', $userId)
            ->whereHas('ideaCard', fn (Builder $cards) => $cards->where('category_id', $categoryId));

        $total = (clone $swipes)->count();
        $key = ['user_id' => $userId, 'category_id' => $categoryId];

        if ($total === 0) {
            self::where($key)->delete();

            return;
        }

        $likes = $swipes->where('liked', true)->count();

        self::updateOrCreate($key, ['score' => $likes - ($total - $likes)]);
    }

    /** @return BelongsTo<Category, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** @param Builder<CategoryScore> $query */
    #[Scope]
    protected function liked(Builder $query): void
    {
        $query->where('score', '>', 0)->orderByDesc('score');
    }
}
