<?php

use App\Http\Controllers\GuestActivationController;
use App\Livewire\Pages\Profile\ShowLogin;
use App\Livewire\Pages\Profile\ShowRegister;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;

// Guest routes
Route::middleware('guest')->group(function () {
    Route::livewire('/register', ShowRegister::class)
        ->name('register.show');

    Route::livewire('/login', ShowLogin::class)
        ->name('login.show');
});

// Guest accounts can only be activated through a valid, unexpired
// activation link sent to the donor's email address.
Route::middleware(['guest', 'signed', 'throttle:10,1'])->prefix('register/activate')->name('guest.activate.')->group(function () {
    Route::get('/{user}/{emailHash}', [GuestActivationController::class, 'show'])
        ->name('show');

    Route::post('/{user}/{emailHash}', [GuestActivationController::class, 'store'])
        ->name('store');
});

// Auth routes
Route::middleware('auth')->group(function () {
    Route::view('/logout', 'pages.user.logout')
        ->name('logout.show');

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
