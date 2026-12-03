<?php

namespace App\Http\Requests;

use App\Models\Game;
use App\Suggestions\Coordinates;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

/** A request that is only accepted when we know well enough where the player is. */
abstract class GameLocationRequest extends FormRequest
{
    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'accuracy' => ['required', 'numeric', 'min:0'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'latitude.required' => __('We need your location to play together.'),
            'longitude.required' => __('We need your location to play together.'),
            'accuracy.required' => __('We need your location to play together.'),
        ];
    }

    /** @return array<int, Closure(Validator): void> */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $error = $this->accuracyError() ?? $this->locationError();

                if ($error !== null) {
                    $validator->errors()->add('location', $error);
                }
            },
        ];
    }

    public function coordinates(): Coordinates
    {
        return new Coordinates($this->float('latitude'), $this->float('longitude'));
    }

    protected function accuracyError(): ?string
    {
        if ($this->float('accuracy') <= Game::$reachInMeters) {
            return null;
        }

        return __('Your location is too rough right now. Try again, preferably near a window.');
    }

    protected function locationError(): ?string
    {
        return null;
    }
}
