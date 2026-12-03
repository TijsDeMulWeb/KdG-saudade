<?php

use App\Models\Follow;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function () {
    $this->lisa = User::factory()->create(['name' => 'Lisa Peeters', 'username' => 'lisa']);
    $this->tom = User::factory()->create(['name' => 'Tom Janssens', 'username' => 'tom']);

    $this->actingAs($this->lisa);
});

it('shows the search page', function () {
    $this->get(route('people.search'))->assertOk()->assertSeeLivewire('people.search');
});

it('keeps venues out of the search', function () {
    $this->actingAs(User::factory()->venue()->create())
        ->get(route('people.search'))
        ->assertForbidden();
});

it('finds people while typing, by username or name', function (string $typed) {
    User::factory()->create(['name' => 'Bart Wouters', 'username' => 'bart']);

    Livewire::test('people.search')
        ->set('search', $typed)
        ->assertSee('@tom')
        ->assertDontSee('@bart');
})->with(['@To', 'janss']);

it('does not search on a single character or on wildcards', function (string $typed) {
    Livewire::test('people.search')
        ->set('search', $typed)
        ->assertDontSee('@tom');
})->with(['t', '%%']);

it('never lists venues or yourself', function () {
    User::factory()->venue()->create(['name' => 'Peeters Bar']);

    Livewire::test('people.search')
        ->set('search', 'peeters')
        ->assertDontSee('Peeters Bar')
        ->assertDontSee('@lisa');
});

it('keeps admins out of the search and unfollowable', function () {
    $admin = User::factory()->admin()->create(['name' => 'Admin', 'username' => 'beheerder']);

    Livewire::test('people.search')
        ->set('search', 'beheer')
        ->assertDontSee('@beheerder');

    $this->post(route('follows.store', $admin))->assertForbidden();
});

it('suggests people followed by those you follow', function () {
    $sara = User::factory()->create();
    $elif = User::factory()->create(['username' => 'elif']);
    $mila = User::factory()->create(['username' => 'mila']);
    $noah = User::factory()->create(['username' => 'noah']);

    Follow::factory()->between($this->lisa, $this->tom)->accepted()->create();
    Follow::factory()->between($this->lisa, $sara)->accepted()->create();

    Follow::factory()->between($this->tom, $mila)->accepted()->create();
    Follow::factory()->between($this->tom, $elif)->accepted()->create();
    Follow::factory()->between($sara, $elif)->accepted()->create();
    Follow::factory()->between($sara, $this->lisa)->accepted()->create();
    Follow::factory()->between($this->tom, $noah)->create();
    Follow::factory()->between($this->tom, $sara)->accepted()->create();

    Livewire::test('people.search')
        ->assertSeeInOrder(['Suggested for you', '@elif', '@mila'])
        ->assertDontSee('@noah')
        ->assertDontSee('@tom');
});
