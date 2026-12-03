<?php

use App\Http\Controllers\AppHomeController;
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

    Route::get('venue', [VenueDashboardController::class, 'index'])
        ->can('viewVenueDashboard', User::class)
        ->name('venueDashboard.index');
});

require __DIR__.'/settings.php';
