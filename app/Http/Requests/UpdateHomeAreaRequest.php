<?php

namespace App\Http\Requests;

use App\Models\User;
use App\Suggestions\Coordinates;
use Illuminate\Foundation\Http\FormRequest;

class UpdateHomeAreaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manageHomeArea', User::class);
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return ['latitude.required' => __('Pick your neighbourhood on the map.')];
    }

    public function coordinates(): Coordinates
    {
        return new Coordinates($this->float('latitude'), $this->float('longitude'));
    }
}
