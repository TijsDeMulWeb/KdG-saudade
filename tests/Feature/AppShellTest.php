<?php

use App\Models\User;

it('shows the landing page', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Saudade helps friends find time to meet.');
});

it('gives people the mobile layout with bottom navigation', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('app.index'))
        ->assertOk()
        ->assertSee('manifest.webmanifest')
        ->assertSee('aria-current="page"', false);
});

it('gives venues the venue layout on settings pages', function () {
    $this->actingAs(User::factory()->venue()->create())
        ->get(route('profile.edit'))
        ->assertOk()
        ->assertSee(route('venueDashboard.index'))
        ->assertDontSee(route('app.index'));
});
