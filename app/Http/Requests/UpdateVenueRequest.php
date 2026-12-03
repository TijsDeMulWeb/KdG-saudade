<?php

namespace App\Http\Requests;

use App\Concerns\VenueValidationRules;
use App\Models\Venue;
use Illuminate\Foundation\Http\FormRequest;

class UpdateVenueRequest extends FormRequest
{
    use VenueValidationRules;

    public function authorize(): bool
    {
        return $this->user()->can('manageOwn', Venue::class);
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return $this->venueRules();
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return $this->venueMessages();
    }
}
