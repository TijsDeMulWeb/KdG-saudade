<?php

use App\Models\User;

function registrationData(array $overrides = []): array
{
    return [
        'account_type' => 'user',
        'name' => 'Lisa Peeters',
        'username' => 'Lisa',
        'email' => 'lisa@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        ...$overrides,
    ];
}

it('registers a person with the user role and a lowercase username', function () {
    $this->post(route('register.store'), registrationData())->assertSessionHasNoErrors();

    $user = User::where('email', 'lisa@example.com')->firstOrFail();

    expect($user->hasRole('user'))->toBeTrue()
        ->and($user->username)->toBe('lisa');
});

it('registers a venue without a username', function () {
    $this->post(route('register.store'), registrationData(['account_type' => 'venue', 'username' => '']))
        ->assertSessionHasNoErrors();

    $user = User::where('email', 'lisa@example.com')->firstOrFail();

    expect($user->hasRole('venue'))->toBeTrue()
        ->and($user->username)->toBeNull();
});

it('requires a unique username for people', function () {
    User::factory()->create(['username' => 'lisa']);

    $this->post(route('register.store'), registrationData())->assertSessionHasErrors('username');
});

it('does not allow registering as an admin', function () {
    $this->post(route('register.store'), registrationData(['account_type' => 'admin']))
        ->assertSessionHasErrors('account_type');
});
