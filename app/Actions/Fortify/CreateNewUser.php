<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;
    use ProfileValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        if (isset($input['username'])) {
            $input['username'] = Str::lower($input['username']);
        }

        $validated = Validator::make($input, [
            'account_type' => ['required', Rule::in(['user', 'venue'])],
            ...$this->profileRules(),
            'username' => ['exclude_if:account_type,venue', ...$this->usernameRules()],
            'password' => $this->passwordRules(),
        ])->validate();

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'] ?? null,
            'email' => $validated['email'],
            'password' => $input['password'],
        ]);

        $user->assignRole($validated['account_type']);
        $user->forceFill(['locale' => app()->getLocale()])->save();

        return $user;
    }
}
