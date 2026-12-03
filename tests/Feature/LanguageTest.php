<?php

use App\Models\Event;
use App\Models\Invite;
use App\Models\User;
use App\Notifications\InviteReceived;
use Illuminate\Support\Facades\File;

it('follows the browser language and lets visitors switch', function () {
    $this->get(route('home'))->assertSee('Create an account');
    $this->get(route('home'), ['Accept-Language' => 'nl-BE,nl;q=0.9'])->assertSee('Maak een account');

    $this->put(route('locale.update'), ['locale' => 'nl'])->assertRedirect();

    $this->get(route('home'))->assertSee('Maak een account');
});

it('remembers the choice on the account', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->put(route('locale.update'), ['locale' => 'nl']);

    expect($user->fresh()->locale)->toBe('nl');
    $this->get(route('app.index'))->assertSee('Jouw plannen');
});

it('refuses languages we do not have', function () {
    $this->put(route('locale.update'), ['locale' => 'fr'])->assertSessionHasErrors('locale');
});

it('writes dates in the chosen language', function () {
    app()->setLocale('nl');

    $event = Event::factory()->make(['starts_at' => '2026-12-07 20:00', 'ends_at' => '2026-12-07 23:00']);

    expect($event->periodLabel())->toBe('ma. 7 dec. 20:00 tot 23:00');
});

it('writes a message in the language of the receiver', function () {
    config(['mail.default' => 'array']);
    $organizer = User::factory()->create(['name' => 'Tom']);
    $friend = User::factory()->create(['locale' => 'nl']);
    $invite = Invite::factory()->by($organizer)->create(['title' => 'Jazz']);

    $friend->notify(new InviteReceived($invite));

    expect($friend->notifications()->sole()->data['message'])->toBe('Tom nodigt je uit: Jazz')
        ->and(app()->getLocale())->toBe('en');
});

it('has a Dutch line for every text in the app', function () {
    $dutch = json_decode(File::get(lang_path('nl.json')), true, flags: JSON_THROW_ON_ERROR);

    $missing = collect([...File::allFiles(app_path()), ...File::allFiles(resource_path('views'))])
        ->flatMap(function (SplFileInfo $file) {
            preg_match_all('/(?<![\w>])(?:__|trans_choice)\(\s*\'((?:\\\\.|[^\'\\\\])*)\'/s', File::get($file->getPathname()), $matches);

            return array_map(stripslashes(...), $matches[1]);
        })
        ->unique()
        ->reject(fn (string $text) => array_key_exists($text, $dutch));

    expect($missing->values()->all())->toBe([]);
});
