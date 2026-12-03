<?php

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function () {
    Storage::fake('public');

    $this->lisa = User::factory()->create(['username' => 'lisa']);

    $this->actingAs($this->lisa);
});

it('saves a bio and a square photo', function () {
    Livewire::test('pages::settings.profile')
        ->set('bio', 'Quiz nights and climbing.')
        ->set('photo', UploadedFile::fake()->image('me.jpg', 900, 600))
        ->call('updateProfileInformation')
        ->assertHasNoErrors();

    $path = $this->lisa->fresh()->avatar_path;

    Storage::disk('public')->assertExists($path);

    [$width, $height] = getimagesizefromstring(Storage::disk('public')->get($path));

    expect([$width, $height])->toBe([512, 512])
        ->and($this->lisa->fresh()->bio)->toBe('Quiz nights and climbing.');
});

it('replaces and removes the old photo', function () {
    $component = Livewire::test('pages::settings.profile')
        ->set('photo', UploadedFile::fake()->image('first.png', 600, 600))
        ->call('updateProfileInformation');

    $firstPath = $this->lisa->fresh()->avatar_path;

    $component
        ->set('photo', UploadedFile::fake()->image('second.png', 600, 600))
        ->call('updateProfileInformation');

    $secondPath = $this->lisa->fresh()->avatar_path;

    Storage::disk('public')->assertMissing($firstPath);

    $component->call('removePhoto');

    Storage::disk('public')->assertMissing($secondPath);

    expect($this->lisa->fresh()->avatar_path)->toBeNull();
});

it('rejects files that are not photos', function () {
    Livewire::test('pages::settings.profile')
        ->set('photo', UploadedFile::fake()->create('virus.pdf', 100, 'application/pdf'))
        ->assertHasErrors('photo');
});

it('limits the bio to 160 characters', function () {
    Livewire::test('pages::settings.profile')
        ->set('bio', str_repeat('a', 161))
        ->call('updateProfileInformation')
        ->assertHasErrors('bio');
});

it('shows the bio on a private profile to a stranger', function () {
    $this->lisa->update(['bio' => 'Quiz nights and climbing.']);

    $this->actingAs(User::factory()->create())
        ->get(route('people.show', 'lisa'))
        ->assertOk()
        ->assertSee('Quiz nights and climbing.');
});

it('offers editing on your own profile', function () {
    $this->get(route('people.show', 'lisa'))
        ->assertOk()
        ->assertSee('Edit profile');
});
