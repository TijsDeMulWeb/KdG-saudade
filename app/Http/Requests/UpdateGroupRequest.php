<?php

namespace App\Http\Requests;

use App\Concerns\GroupValidationRules;
use Illuminate\Foundation\Http\FormRequest;

class UpdateGroupRequest extends FormRequest
{
    use GroupValidationRules;

    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('group'));
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return $this->groupRules($this->user());
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return $this->groupMessages();
    }
}
