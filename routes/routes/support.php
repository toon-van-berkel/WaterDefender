<?php

use App\Livewire\Pages\Support\ShowSupporterProfile;
use App\Livewire\Pages\Support\SupportInbox;
use App\Livewire\UserDirectory;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:1'])->prefix('dashboard/support')->group(function () {
    Route::livewire('/inbox', SupportInbox::class)
        ->name('support.inbox');

    Route::name('supporter.')->group(function () {
        Route::livewire('/search', UserDirectory::class)
            ->name('search');

        Route::get('/search/{supporter}', ShowSupporterProfile::class)
            ->name('profile');

        Route::livewire('/search/{supporter}/activity', ShowSupporterProfile::class)
            ->withTrashed()
            ->name('activity');
    });
});
