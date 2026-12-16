<?php

use App\Livewire\Pages\Dashboard\ShowDashboard;
use App\Livewire\Pages\Donate\DonationsOverview;
use App\Livewire\Pages\Donate\ShowDonation;
use App\Livewire\Pages\Profile\ShowProfile;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('dashboard')->group(function () {
    Route::get('/', ShowDashboard::class)
        ->name('dashboard');

    Route::name('dashboard.')->group(function () {
        Route::get('/profile', ShowProfile::class)
            ->name('profile');

        Route::get('/profile/edit', ShowProfile::class)
            ->name('profile.edit');

        Route::get('/donations', DonationsOverview::class)
            ->name('donations');

        Route::get('/donations/{retryDonation}/retry', DonationsOverview::class)
            ->whereNumber('retryDonation')
            ->name('donations.retry');

        Route::get('/donations/{donation}', ShowDonation::class)
            ->whereNumber('donation')
            ->name('donations.show');
    });

    Route::view('/monthly-donations', 'pages.information', ['title' => 'Managing and Cancelling Monthly Donations'])
        ->name('monthly-donations');
});
