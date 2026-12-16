<?php

use App\Livewire\Pages\Dashboard\ShowDashboard;
use App\Livewire\Pages\Donate\DonationsOverview;
use App\Livewire\Pages\Donate\ShowDonation;
use App\Livewire\Pages\Profile\ShowProfile;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', ShowDashboard::class)
        ->name('dashboard');

    Route::get('/dashboard/profile', ShowProfile::class)
        ->name('dashboard.profile');

    Route::get('/dashboard/profile/edit', ShowProfile::class)
        ->name('dashboard.profile.edit');

    Route::get('/dashboard/donations', DonationsOverview::class)
        ->name('dashboard.donations');

    Route::get('/dashboard/donations/{retryDonation}/retry', DonationsOverview::class)
        ->whereNumber('retryDonation')
        ->name('dashboard.donations.retry');

    Route::get('/dashboard/donations/{donation}', ShowDonation::class)
        ->whereNumber('donation')
        ->name('dashboard.donations.show');

    Route::view('/dashboard/monthly-donations', 'pages.information', ['title' => 'Managing and Cancelling Monthly Donations'])
        ->name('monthly-donations');
});
