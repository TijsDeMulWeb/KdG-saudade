<?php

namespace App\Http\Requests;

use App\Concerns\VenueValidationRules;
use App\Models\Venue;
use Illuminate\Foundation\Http\FormRequest;

class StoreVenueRequest extends FormRequest
{
    use VenueValidationRules;

    public function authorize(): bool
    {
        return $this->user()->can('create', Venue::class);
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
