<?php

use App\Http\Controllers\AppHomeController;
use App\Http\Controllers\AvailabilityController;
use App\Http\Controllers\CalendarFeedsController;
use App\Http\Controllers\EventsController;
use App\Http\Controllers\FollowRequestsController;
use App\Http\Controllers\FollowsController;
use App\Http\Controllers\GamesController;
use App\Http\Controllers\GroupMembershipsController;
use App\Http\Controllers\GroupsController;
use App\Http\Controllers\HomeAreaController;
use App\Http\Controllers\IdeasController;
use App\Http\Controllers\InvitesController;
use App\Http\Controllers\JoinGameController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\MeetupPhotosController;
use App\Http\Controllers\NotificationsController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\PeopleController;
use App\Http\Controllers\PlansController;
use App\Http\Controllers\RedirectToHomeController;
use App\Http\Controllers\RefreshCalendarFeedController;
use App\Http\Controllers\StartGameController;
use App\Http\Controllers\SubscriptionsController;
use App\Http\Controllers\SuggestionInvitesController;
use App\Http\Controllers\VenueDashboardController;
use App\Http\Controllers\VenuePhotosController;
use App\Http\Controllers\VenuesController;
use App\Models\Event;
use App\Models\Group;
use App\Models\Invite;
use App\Models\Plan;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::put('locale', [LocaleController::class, 'update'])->name('locale.update');

Route::middleware('auth')->group(function () {
    Route::get('dashboard', RedirectToHomeController::class)->name('dashboard');

    Route::get('app', [AppHomeController::class, 'index'])
        ->can('viewApp', User::class)
        ->name('app.index');

    Route::get('people', [PeopleController::class, 'index'])
        ->can('viewApp', User::class)
        ->name('people.index');

    Route::view('search', 'people.search')
        ->can('viewApp', User::class)
        ->name('people.search');

    Route::post('follows/{user}', [FollowsController::class, 'store'])->name('follows.store');

    Route::delete('follows/{follow}', [FollowsController::class, 'destroy'])
        ->can('delete', 'follow')
        ->name('follows.destroy');

    Route::patch('follow-requests/{follow}', [FollowRequestsController::class, 'update'])->name('followRequests.update');

    Route::get('groups', [GroupsController::class, 'index'])
        ->can('viewAny', Group::class)
        ->name('groups.index');

    Route::get('groups/create', [GroupsController::class, 'create'])
        ->can('create', Group::class)
        ->name('groups.create');

    Route::post('groups', [GroupsController::class, 'store'])->name('groups.store');

    Route::get('groups/{group}', [GroupsController::class, 'show'])
        ->can('view', 'group')
        ->name('groups.show');

    Route::get('groups/{group}/edit', [GroupsController::class, 'edit'])
        ->can('update', 'group')
        ->name('groups.edit');

    Route::put('groups/{group}', [GroupsController::class, 'update'])->name('groups.update');

    Route::delete('groups/{group}', [GroupsController::class, 'destroy'])
        ->can('delete', 'group')
        ->name('groups.destroy');

    Route::delete('groups/{group}/membership', [GroupMembershipsController::class, 'destroy'])
        ->can('leave', 'group')
        ->name('groupMemberships.destroy');

    Route::get('groups/{group}/invites/create', [InvitesController::class, 'create'])
        ->can('create', [Invite::class, 'group'])
        ->name('invites.create');

    Route::post('groups/{group}/invites', [InvitesController::class, 'store'])->name('invites.store');

    Route::post('groups/{group}/suggestion-invites', [SuggestionInvitesController::class, 'store'])->name('suggestionInvites.store');

    Route::post('groups/{group}/games', [GamesController::class, 'store'])->name('games.store');

    Route::get('games/{game}', [GamesController::class, 'show'])
        ->can('view', 'game')
        ->name('games.show');

    Route::delete('games/{game}', [GamesController::class, 'destroy'])
        ->can('delete', 'game')
        ->name('games.destroy');

    Route::post('games/{game}/join', JoinGameController::class)->name('games.join');

    Route::post('games/{game}/start', StartGameController::class)
        ->can('start', 'game')
        ->name('games.start');

    Route::get('invites', [InvitesController::class, 'index'])
        ->can('viewAny', Invite::class)
        ->name('invites.index');

    Route::get('invites/{invite}', [InvitesController::class, 'show'])
        ->can('view', 'invite')
        ->name('invites.show');

    Route::delete('invites/{invite}', [InvitesController::class, 'destroy'])
        ->can('delete', 'invite')
        ->name('invites.destroy');

    Route::view('map', 'map.index')
        ->can('viewApp', User::class)
        ->name('map.index');

    Route::post('invites/{invite}/photos', [MeetupPhotosController::class, 'store'])->name('meetupPhotos.store');

    Route::patch('meetup-photos/{meetupPhoto}', [MeetupPhotosController::class, 'update'])->name('meetupPhotos.update');

    Route::delete('meetup-photos/{meetupPhoto}', [MeetupPhotosController::class, 'destroy'])
        ->can('delete', 'meetupPhoto')
        ->name('meetupPhotos.destroy');

    Route::get('notifications', [NotificationsController::class, 'index'])
        ->can('viewApp', User::class)
        ->name('notifications.index');

    Route::get('onboarding', [OnboardingController::class, 'index'])
        ->can('viewApp', User::class)
        ->name('onboarding.index');

    Route::get('ideas', [IdeasController::class, 'index'])
        ->can('viewApp', User::class)
        ->name('ideas.index');

    Route::get('plans', [PlansController::class, 'index'])
        ->can('viewAny', Plan::class)
        ->name('plans.index');

    Route::put('plans/subscription', [SubscriptionsController::class, 'update'])->name('subscriptions.update');

    Route::get('home-area', [HomeAreaController::class, 'edit'])
        ->can('manageHomeArea', User::class)
        ->name('homeArea.edit');

    Route::put('home-area', [HomeAreaController::class, 'update'])->name('homeArea.update');

    Route::delete('home-area', [HomeAreaController::class, 'destroy'])
        ->can('manageHomeArea', User::class)
        ->name('homeArea.destroy');

    Route::get('availability', [AvailabilityController::class, 'index'])
        ->can('manageAvailability', User::class)
        ->name('availability.index');

    Route::put('calendar-feed', [CalendarFeedsController::class, 'update'])
        ->middleware('throttle:10,1')
        ->name('calendarFeeds.update');

    Route::delete('calendar-feed', [CalendarFeedsController::class, 'destroy'])
        ->can('manageAvailability', User::class)
        ->name('calendarFeeds.destroy');

    Route::post('calendar-feed/refresh', RefreshCalendarFeedController::class)
        ->middleware('throttle:10,1')
        ->can('manageAvailability', User::class)
        ->name('calendarFeeds.refresh');

    Route::get('venue', [VenueDashboardController::class, 'index'])
        ->can('viewVenueDashboard', User::class)
        ->name('venueDashboard.index');

    Route::get('venue/profile/create', [VenuesController::class, 'create'])
        ->can('create', Venue::class)
        ->name('venues.create');

    Route::post('venue/profile', [VenuesController::class, 'store'])->name('venues.store');

    Route::get('venue/profile/edit', [VenuesController::class, 'edit'])
        ->can('manageOwn', Venue::class)
        ->name('venues.edit');

    Route::put('venue/profile', [VenuesController::class, 'update'])->name('venues.update');

    Route::get('venues/{venue}', [VenuesController::class, 'show'])
        ->can('view', 'venue')
        ->name('venues.show');

    Route::post('venue/photos', [VenuePhotosController::class, 'store'])->name('venuePhotos.store');

    Route::delete('venue/photos/{venuePhoto}', [VenuePhotosController::class, 'destroy'])
        ->can('delete', 'venuePhoto')
        ->name('venuePhotos.destroy');

    Route::get('venue/events', [EventsController::class, 'index'])
        ->can('viewAny', Event::class)
        ->name('events.index');

    Route::get('venue/events/create', [EventsController::class, 'create'])
        ->can('create', Event::class)
        ->name('events.create');

    Route::post('venue/events', [EventsController::class, 'store'])->name('events.store');

    Route::get('venue/events/{event}/edit', [EventsController::class, 'edit'])
        ->can('update', 'event')
        ->name('events.edit');

    Route::put('venue/events/{event}', [EventsController::class, 'update'])->name('events.update');

    Route::delete('venue/events/{event}', [EventsController::class, 'destroy'])
        ->can('delete', 'event')
        ->name('events.destroy');
});

require __DIR__.'/settings.php';

// Matches any single path segment, so it has to stay the last route.
Route::get('{user:username}', [PeopleController::class, 'show'])
    ->where('user', '[a-z0-9_-]{3,30}')
    ->middleware('auth')
    ->can('viewProfile', 'user')
    ->name('people.show');
