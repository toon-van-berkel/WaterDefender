<?php

use App\Http\Controllers\GuestActivationController;
use App\Http\Middleware\EnsureResetAccountMatches;
use App\Livewire\Pages\Profile\ShowLogin;
use App\Livewire\Pages\Profile\ShowRegister;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;
use Laravel\Fortify\Http\Controllers\NewPasswordController;
use Laravel\Fortify\Http\Controllers\PasswordResetLinkController;
use Laravel\Fortify\RoutePath;

// Fortify's default reset routes use guest middleware, which redirects signed-in users.
Route::get(RoutePath::for('password.request', '/forgot-password'), [PasswordResetLinkController::class, 'create'])
    ->name('password.request');
Route::post(RoutePath::for('password.email', '/forgot-password'), [PasswordResetLinkController::class, 'store'])
    ->middleware('throttle:6,1,password-reset-email')
    ->name('password.email');
Route::get(RoutePath::for('password.reset', '/reset-password/{token}'), [NewPasswordController::class, 'create'])
    ->name('password.reset');
Route::post(RoutePath::for('password.update', '/reset-password'), [NewPasswordController::class, 'store'])
    ->middleware(['throttle:10,1,password-reset-update', EnsureResetAccountMatches::class])
    ->name('password.update');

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
