<?php

namespace App\Http\Requests;

use App\Models\Venue;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

class StoreVenuePhotoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manageOwn', Venue::class);
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'photo' => [
                'bail',
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
                'dimensions:max_width=5000,max_height=5000',
                function (string $attribute, mixed $value, Closure $fail) {
                    if (! $this->user()->venue?->hasRoomForPhotos()) {
                        $fail(__('You can show at most :count photos.', ['count' => Venue::$maximumPhotos]));
                    }
                },
            ],
        ];
    }
}
