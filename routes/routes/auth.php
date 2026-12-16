<?php

use App\Http\Controllers\GuestActivationController;
use App\Livewire\Pages\Profile\ShowLogin;
use App\Livewire\Pages\Profile\ShowRegister;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;

// Guest routes
Route::livewire('/register', ShowRegister::class)
    ->middleware('guest')
    ->name('register.show');

Route::livewire('/login', ShowLogin::class)
    ->middleware('guest')
    ->name('login.show');

// Guest accounts can only be activated through a valid, unexpired
// activation link sent to the donor's email address.
Route::middleware(['guest', 'signed', 'throttle:10,1'])->group(function () {
    Route::get('/register/activate/{user}/{emailHash}', [GuestActivationController::class, 'show'])
        ->name('guest.activate.show');

    Route::post('/register/activate/{user}/{emailHash}', [GuestActivationController::class, 'store'])
        ->name('guest.activate.store');
});

// Auth routes
Route::view('/logout', 'pages.user.logout')
    ->middleware('auth')
    ->name('logout.show');

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');
