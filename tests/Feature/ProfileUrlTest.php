<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;

it('shows a profile directly under the root', function () {
    $user = User::factory()->create(['username' => 'lisa']);

    expect(route('people.show', 'lisa', false))->toBe('/lisa');

    $this->actingAs($user)->get('/lisa')->assertOk()->assertSee('@lisa');
});

it('does not allow a username that is already a page', function (string $username) {
    $this->post(route('register.store'), [
        'account_type' => 'user',
        'name' => 'Sneaky',
        'username' => $username,
        'email' => 'sneaky@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertSessionHasErrors('username');
})->with(['settings', 'People', 'admin']);

it('has every first path segment on the reserved list', function () {
    $segments = collect(Route::getRoutes()->getRoutes())
        ->map(fn ($route) => explode('/', $route->uri())[0])
        ->filter(fn (string $segment) => preg_match('/^[a-z0-9_-]{3,30}$/', $segment) === 1)
        ->reject(fn (string $segment) => str_starts_with($segment, 'livewire-'))
        ->unique();

    expect($segments->diff(config('usernames.reserved'))->values()->all())->toBe([]);
});
