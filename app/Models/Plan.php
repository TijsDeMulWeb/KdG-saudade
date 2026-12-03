<?php

namespace App\Models;

use App\Enums\PlanFeature;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasPermissions;

/**
 * @property int $id
 * @property string $key
 * @property string $audience
 * @property string $name
 * @property int $price_in_cents
 */
#[Fillable(['key', 'audience', 'name', 'price_in_cents'])]
#[WithoutTimestamps]
class Plan extends Model
{
    use HasPermissions;

    public const string USER = 'user';

    public const string VENUE = 'venue';

    protected string $guard_name = 'web';

    /** @var list<string> */
    protected $with = ['permissions'];

    public static function defaultKeyFor(string $audience): string
    {
        return "{$audience}-standard";
    }

    public static function findByKey(string $key): self
    {
        return self::where('key', $key)->sole();
    }

    public function hasFeature(PlanFeature $feature): bool
    {
        return $this->hasDirectPermission($feature->value);
    }

    /** @return list<PlanFeature> */
    public function features(): array
    {
        return array_values(array_filter(PlanFeature::cases(), $this->hasFeature(...)));
    }

    public function priceLabel(): string
    {
        return $this->price_in_cents === 0
            ? __('Free of charge')
            : __(':price a month', ['price' => '€'.number_format($this->price_in_cents / 100, 2)]);
    }

    /** @param Builder<Plan> $query */
    #[Scope]
    protected function forAudience(Builder $query, string $audience): void
    {
        $query->where('audience', $audience)->orderBy('price_in_cents');
    }
}
