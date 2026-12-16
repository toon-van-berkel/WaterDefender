<?php

use App\Livewire\Pages\Dashboard\ShowDashboard;
use App\Livewire\Pages\Donate\DonationsOverview;
use App\Livewire\Pages\Profile\ShowProfile;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', ShowDashboard::class)
        ->name('dashboard');

    Route::get('/dashboard/profile', ShowProfile::class)
        ->name('dashboard.profile');

    Route::get('/dashboard/donations', DonationsOverview::class)
        ->name('dashboard.donations');

    Route::view('/dashboard/monthly-donations', 'pages.information', ['title' => 'Managing and Cancelling Monthly Donations'])
        ->name('monthly-donations');
});
