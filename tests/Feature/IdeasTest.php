<?php

use App\Models\Category;
use App\Models\IdeaCard;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function () {
    $this->user = User::factory()->create();
});

function scoreFor(User $user, int $categoryId): ?int
{
    return $user->categoryScores()->where('category_id', $categoryId)->first()?->score;
}

it('scores a category by likes minus dislikes', function () {
    [$first, $second] = Category::where('key', 'quiz')->sole()->ideaCards()->orderBy('id')->get();

    $component = Livewire::actingAs($this->user)->test('ideas.deck')
        ->call('swipe', $first->id, true)
        ->call('swipe', $second->id, true);

    expect(scoreFor($this->user, $first->category_id))->toBe(2);

    $component->call('undo')->call('swipe', $second->id, false);

    expect(scoreFor($this->user, $first->category_id))->toBe(0);
});

it('shows every card only once', function () {
    [$first, $second] = IdeaCard::orderBy('id')->get();

    Livewire::actingAs($this->user)->test('ideas.deck')
        ->assertSee($first->title)
        ->call('swipe', $first->id, true)
        ->call('swipe', $first->id, false)
        ->assertSee($second->title)
        ->assertDontSee($first->title);

    expect($this->user->swipes()->sole()->liked)->toBeTrue();
});

it('can start over', function () {
    Livewire::actingAs($this->user)->test('ideas.deck')
        ->call('swipe', IdeaCard::first()->id, true)
        ->call('startOver');

    expect($this->user->swipes()->count())->toBe(0)
        ->and($this->user->categoryScores()->count())->toBe(0);
});

it('sends new people to onboarding until they finish it', function () {
    $user = User::factory()->notOnboarded()->create();

    $this->actingAs($user)->get(route('dashboard'))->assertRedirect(route('onboarding.index'));

    Livewire::actingAs($user)->test('ideas.deck', ['onboarding' => true])
        ->call('finish')
        ->assertRedirect(route('app.index'));

    $this->actingAs($user->refresh())->get(route('dashboard'))->assertRedirect(route('app.index'));
});

it('ends the onboarding deck after a few cards', function () {
    $component = Livewire::actingAs($this->user)->test('ideas.deck', ['onboarding' => true]);

    IdeaCard::orderBy('id')->limit(8)->get()->each(fn (IdeaCard $card) => $component->call('swipe', $card->id, true));

    $component->assertSee('That is enough to start')->assertSee('8 of 8');
});

it('keeps venues away from the ideas', function (string $route) {
    $this->actingAs(User::factory()->venue()->create())->get(route($route))->assertForbidden();
})->with(['ideas.index', 'onboarding.index']);
