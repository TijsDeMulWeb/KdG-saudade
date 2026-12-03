<?php

namespace App\Http\Requests;

use App\Concerns\EventValidationRules;
use App\Models\Event;
use Illuminate\Foundation\Http\FormRequest;

class StoreEventRequest extends FormRequest
{
    use EventValidationRules;

    public function authorize(): bool
    {
        return $this->user()->can('create', Event::class);
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        $rules = $this->eventRules($this->user()->venue);
        $rules['starts_at'][] = 'after:now';

        return $rules;
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return $this->eventMessages();
    }
}
