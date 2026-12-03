<?php

use App\Models\User;

it('redirects guests to the login page', function () {
    $this->get(route('dashboard'))->assertRedirect(route('login'));
});

it('sends people to the app', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('dashboard'))
        ->assertRedirect(route('app.index'));
});

it('sends venues to the venue dashboard', function () {
    $this->actingAs(User::factory()->venue()->create())
        ->get(route('dashboard'))
        ->assertRedirect(route('venueDashboard.index'));
});

it('keeps venues out of the app', function () {
    $this->actingAs(User::factory()->venue()->create())
        ->get(route('app.index'))
        ->assertForbidden();
});

it('keeps people out of the venue dashboard', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('venueDashboard.index'))
        ->assertForbidden();
});
