<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class SearchUsersRequest extends FormRequest
{
    protected $redirectRoute = 'friendRequests.create';

    public function authorize(): bool
    {
        return $this->user()->can('viewApp', User::class);
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'alpha_dash:ascii', 'min:2', 'max:30'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if (! is_string($this->query('search'))) {
            return;
        }

        $this->merge(['search' => Str::of($this->query('search'))->trim()->ltrim('@')->lower()->toString()]);
    }
}
