<?php

namespace App\Http\Requests;

use App\Concerns\GroupValidationRules;
use App\Models\Group;
use Illuminate\Foundation\Http\FormRequest;

class StoreGroupRequest extends FormRequest
{
    use GroupValidationRules;

    public function authorize(): bool
    {
        return $this->user()->can('create', Group::class);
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
