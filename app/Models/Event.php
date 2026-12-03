<?php

namespace App\Models;

use App\Enums\PlanFeature;
use Carbon\CarbonInterface;
use Database\Factories\EventFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $venue_id
 * @property int $category_id
 * @property string $title
 * @property string|null $description
 * @property Carbon $starts_at
 * @property Carbon $ends_at
 * @property int $price_in_cents
 * @property int $capacity
 * @property string|null $group_offer
 * @property-read Venue $venue
 * @property-read Category $category
 */
#[Fillable(['category_id', 'title', 'description', 'starts_at', 'ends_at', 'price_in_cents', 'capacity', 'group_offer'])]
class Event extends Model
{
    /** @use HasFactory<EventFactory> */
    use HasFactory;

    /** @return BelongsTo<Venue, $this> */
    public function venue(): BelongsTo
    {
        return $this->belongsTo(Venue::class);
    }

    /** @return HasMany<SuggestionImpression, $this> */
    public function impressions(): HasMany
    {
        return $this->hasMany(SuggestionImpression::class);
    }

    /** @return HasMany<Invite, $this> */
    public function invites(): HasMany
    {
        return $this->hasMany(Invite::class);
    }

    /** @return HasManyThrough<Invitee, Invite, $this> */
    public function invitees(): HasManyThrough
    {
        return $this->hasManyThrough(Invitee::class, Invite::class);
    }

    /** @return BelongsTo<Category, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function priceLabel(): string
    {
        return $this->price_in_cents === 0
            ? __('Free entry')
            : '€'.number_format($this->price_in_cents / 100, 2);
    }

    public function periodLabel(): string
    {
        $endFormat = $this->ends_at->isSameDay($this->starts_at) ? 'H:i' : 'D j M H:i';

        return __(':from to :until', [
            'from' => $this->starts_at->translatedFormat('D j M H:i'),
            'until' => $this->ends_at->translatedFormat($endFormat),
        ]);
    }

    /** An offer stays saved when a venue changes plan, but only shows while the plan includes it. */
    public function visibleGroupOffer(): ?string
    {
        return $this->venue->plan->hasFeature(PlanFeature::GroupOffers) ? $this->group_offer : null;
    }

    /** @param Builder<Event> $query */
    #[Scope]
    protected function upcoming(Builder $query): void
    {
        $query->where('ends_at', '>', now())->orderBy('starts_at');
    }

    /** @param Builder<Event> $query */
    #[Scope]
    protected function startingBetween(Builder $query, CarbonInterface $from, CarbonInterface $until): void
    {
        $query->where('starts_at', '>', $from)->where('starts_at', '<', $until);
    }

    /** @param Builder<Event> $query */
    #[Scope]
    protected function past(Builder $query): void
    {
        $query->where('ends_at', '<=', now())->orderByDesc('starts_at');
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }
}
