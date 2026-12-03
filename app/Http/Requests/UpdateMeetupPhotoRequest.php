<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMeetupPhotoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('meetupPhoto'));
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return ['on_profile' => ['required', 'boolean']];
    }
}
