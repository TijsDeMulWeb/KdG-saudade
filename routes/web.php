<?php

use App\Http\Controllers\AppHomeController;
use App\Http\Controllers\FollowRequestsController;
use App\Http\Controllers\FollowsController;
use App\Http\Controllers\PeopleController;
use App\Http\Controllers\RedirectToHomeController;
use App\Http\Controllers\SearchPeopleController;
use App\Http\Controllers\VenueDashboardController;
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

    Route::get('search', SearchPeopleController::class)->name('people.search');

    Route::get('u/{user:username}', [PeopleController::class, 'show'])
        ->can('viewProfile', 'user')
        ->name('people.show');

    Route::post('follows/{user}', [FollowsController::class, 'store'])->name('follows.store');

    Route::delete('follows/{follow}', [FollowsController::class, 'destroy'])
        ->can('delete', 'follow')
        ->name('follows.destroy');

    Route::patch('follow-requests/{follow}', [FollowRequestsController::class, 'update'])->name('followRequests.update');

    Route::get('venue', [VenueDashboardController::class, 'index'])
        ->can('viewVenueDashboard', User::class)
        ->name('venueDashboard.index');
});

require __DIR__.'/settings.php';
