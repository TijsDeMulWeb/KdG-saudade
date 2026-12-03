<?php

use App\Enums\PlanFeature;
use App\Filament\Resources\Categories\Pages\ManageCategories;
use App\Filament\Resources\Plans\Pages\ManagePlans;
use App\Filament\Resources\Users\Pages\ManageUsers;
use App\Filament\Resources\Venues\Pages\ManageVenues;
use App\Models\Category;
use App\Models\Event;
use App\Models\Plan;
use App\Models\User;
use App\Models\Venue;
use Filament\Actions\Testing\TestAction;
use Livewire\Livewire;

function admin(): User
{
    return User::factory()->admin()->create();
}

it('sends guests to the app login', function () {
    $this->get('/admin')->assertRedirect(route('login'));
});

it('is closed to everyone but admins', function () {
    $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    $this->actingAs(User::factory()->venue()->create())->get('/admin/users')->assertForbidden();
});

it('opens every section for an admin', function (string $path) {
    Venue::factory()->create();

    $this->actingAs(admin())->get($path)->assertOk();
})->with(['/admin', '/admin/users', '/admin/venues', '/admin/categories', '/admin/idea-cards', '/admin/plans', '/admin/badges']);

it('changes the plan of a venue', function () {
    $venue = Venue::factory()->create();
    $venue->categories()->attach(Category::first());

    Livewire::actingAs(admin())->test(ManageVenues::class)
        ->callAction(TestAction::make('edit')->table($venue), ['plan_id' => Plan::findByKey('venue-plus')->id])
        ->assertHasNoFormErrors();

    expect($venue->fresh()->plan->key)->toBe('venue-plus');
});

it('changes what a plan unlocks', function () {
    $plan = Plan::findByKey('venue-simple');

    Livewire::actingAs(admin())->test(ManagePlans::class)
        ->callAction(TestAction::make('edit')->table($plan), ['features' => [PlanFeature::GroupOffers->value]])
        ->assertHasNoFormErrors();

    expect(Plan::findByKey('venue-simple')->features())->toBe([PlanFeature::GroupOffers]);
});

it('protects categories in use and your own account', function () {
    $admin = admin();
    $category = Category::create(['key' => 'unused', 'name' => 'Unused', 'icon' => 'star']);
    Event::factory()->create();

    Livewire::actingAs($admin)->test(ManageCategories::class)
        ->assertActionHidden(TestAction::make('delete')->table(Category::where('key', 'quiz')->sole()))
        ->assertActionVisible(TestAction::make('delete')->table($category));

    Livewire::actingAs($admin)->test(ManageUsers::class)
        ->assertActionHidden(TestAction::make('delete')->table($admin))
        ->assertActionVisible(TestAction::make('delete')->table(User::factory()->create()));
});

it('does not let usernames take a reserved path', function () {
    $user = User::factory()->create();

    Livewire::actingAs(admin())->test(ManageUsers::class)
        ->callAction(TestAction::make('edit')->table($user), ['username' => 'admin'])
        ->assertHasFormErrors(['username']);
});
