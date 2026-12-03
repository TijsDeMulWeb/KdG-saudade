<?php

namespace App\Http\Requests;

use App\Concerns\EventValidationRules;
use Illuminate\Foundation\Http\FormRequest;

class UpdateEventRequest extends FormRequest
{
    use EventValidationRules;

    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('event'));
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return $this->eventRules($this->user()->venue);
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return $this->eventMessages();
    }
}
