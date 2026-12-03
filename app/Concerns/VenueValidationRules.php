<?php

namespace App\Concerns;

use App\Models\Category;
use Illuminate\Validation\Rule;

trait VenueValidationRules
{
    /** @return array<string, array<int, mixed>> */
    protected function venueRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80'],
            'description' => ['required', 'string', 'max:1000'],
            'address' => ['required', 'string', 'max:160'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'categories' => ['required', 'array', 'min:1', 'max:5'],
            'categories.*' => ['integer', 'distinct', Rule::exists(Category::class, 'id')],
        ];
    }

    /** @return array<string, string> */
    protected function venueMessages(): array
    {
        return [
            'latitude.required' => __('Pick your location on the map.'),
            'categories.required' => __('Pick at least one category.'),
            'categories.max' => __('Pick at most five categories.'),
        ];
    }
}
