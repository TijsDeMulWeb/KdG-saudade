<?php

use App\Http\Controllers\AppHomeController;
use App\Http\Controllers\AvailabilityController;
use App\Http\Controllers\CalendarFeedsController;
use App\Http\Controllers\FollowRequestsController;
use App\Http\Controllers\FollowsController;
use App\Http\Controllers\GroupMembershipsController;
use App\Http\Controllers\GroupsController;
use App\Http\Controllers\IdeasController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\PeopleController;
use App\Http\Controllers\RedirectToHomeController;
use App\Http\Controllers\RefreshCalendarFeedController;
use App\Http\Controllers\VenueDashboardController;
use App\Models\Group;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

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

    Route::get('onboarding', [OnboardingController::class, 'index'])
        ->can('viewApp', User::class)
        ->name('onboarding.index');

    Route::get('ideas', [IdeasController::class, 'index'])
        ->can('viewApp', User::class)
        ->name('ideas.index');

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
});

require __DIR__.'/settings.php';

// Matches any single path segment, so it has to stay the last route.
Route::get('{user:username}', [PeopleController::class, 'show'])
    ->where('user', '[a-z0-9_-]{3,30}')
    ->middleware('auth')
    ->can('viewProfile', 'user')
    ->name('people.show');
