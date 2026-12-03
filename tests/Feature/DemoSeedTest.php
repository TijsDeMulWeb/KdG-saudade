<?php

use App\Models\Event;
use App\Models\Game;
use App\Models\Invite;
use App\Models\Plan;
use App\Models\User;
use App\Models\Venue;
use App\Statistics\VenueStatistics;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Notification;

it('seeds a demo that is ready to show', function () {
    Notification::fake();
    $this->seed(DatabaseSeeder::class);

    $lisa = User::where('username', 'lisa')->sole();
    $running = Invite::where('title', 'Games after class')->sole();

    expect(Venue::distinct()->count('plan_id'))->toBe(Plan::forAudience(Plan::VENUE)->count())
        ->and(Event::upcoming()->count())->toBeGreaterThan(12)
        ->and($lisa->can('checkIn', $running))->toBeTrue()
        ->and($lisa->badges)->not->toBeEmpty()
        ->and($lisa->can('join', Game::open()->sole()))->toBeTrue()
        ->and((new VenueStatistics(Venue::where('name', 'Café Het Vierde Glas')->sole(), 30))->totals())
        ->each->toBeGreaterThan(0);

    $this->actingAs($lisa)->get(route('app.index'))->assertSee(['Games after class', 'Jazz trio', 'Reply']);
});
