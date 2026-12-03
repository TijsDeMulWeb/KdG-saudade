<?php

use App\Http\Controllers\AppHomeController;
use App\Http\Controllers\FriendLinksController;
use App\Http\Controllers\FriendRequestsController;
use App\Http\Controllers\FriendsController;
use App\Http\Controllers\RedirectToHomeController;
use App\Http\Controllers\VenueDashboardController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware('auth')->group(function () {
    Route::get('dashboard', RedirectToHomeController::class)->name('dashboard');

    Route::get('app', [AppHomeController::class, 'index'])
        ->can('viewApp', User::class)
        ->name('app.index');

    Route::get('friends', [FriendsController::class, 'index'])
        ->can('viewApp', User::class)
        ->name('friends.index');

    Route::delete('friends/{user}', [FriendsController::class, 'destroy'])
        ->can('unfriend', 'user')
        ->name('friends.destroy');

    Route::get('friend-requests/create', [FriendRequestsController::class, 'create'])->name('friendRequests.create');

    Route::post('friend-requests/{user}', [FriendRequestsController::class, 'store'])->name('friendRequests.store');

    Route::patch('friend-requests/{friendship}', [FriendRequestsController::class, 'update'])->name('friendRequests.update');

    Route::delete('friend-requests/{friendship}', [FriendRequestsController::class, 'destroy'])
        ->can('delete', 'friendship')
        ->name('friendRequests.destroy');

    Route::get('invite/{user:friend_code}', [FriendLinksController::class, 'show'])
        ->can('befriend', 'user')
        ->name('friendLinks.show');

    Route::post('invite/{user:friend_code}', [FriendLinksController::class, 'store'])->name('friendLinks.store');

    Route::get('venue', [VenueDashboardController::class, 'index'])
        ->can('viewVenueDashboard', User::class)
        ->name('venueDashboard.index');
});

require __DIR__.'/settings.php';
