<?php

namespace App\Concerns;

use App\Models\Category;
use App\Models\Venue;
use Illuminate\Validation\Rule;

trait EventValidationRules
{
    /** @return array<string, array<int, mixed>> */
    protected function eventRules(Venue $venue): array
    {
        return [
            'title' => ['required', 'string', 'max:80'],
            'category_id' => ['required', 'integer', Rule::exists(Category::class, 'id')],
            'description' => ['nullable', 'string', 'max:1000'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'price' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:1000'],
            'capacity' => ['required', 'integer', 'min:1', 'max:10000'],
            'group_offer' => $this->user()->can('offerGroupDeals', $venue)
                ? ['nullable', 'string', 'max:120']
                : ['prohibited'],
        ];
    }

    /** @return array<string, string> */
    protected function eventMessages(): array
    {
        return [
            'group_offer.prohibited' => __('Group offers are part of the Plus plan.'),
        ];
    }

    /** @return array<string, mixed> The validated input as event attributes. */
    public function eventAttributes(): array
    {
        $attributes = $this->safe()->except('price');
        $attributes['price_in_cents'] = (int) round($this->float('price') * 100);

        return $attributes;
    }
}
