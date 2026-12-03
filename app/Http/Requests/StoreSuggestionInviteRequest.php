<?php

namespace App\Http\Requests;

use App\Models\Invite;
use Illuminate\Foundation\Http\FormRequest;

class StoreSuggestionInviteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', [Invite::class, $this->route('group')]);
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'key' => ['required', 'string', 'max:60'],
        ];
    }
}
