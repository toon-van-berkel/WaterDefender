<?php

use App\Livewire\Pages\Support\SearchSupporter;
use App\Livewire\Pages\Support\ShowSupporterProfile;
use App\Livewire\Pages\Support\SupportInbox;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:1'])->group(function () {
    Route::livewire('/dashboard/support/inbox', SupportInbox::class)
        ->name('support.inbox');

    Route::get('/dashboard/support/search', SearchSupporter::class)
        ->name('supporter.search');

    Route::get('/dashboard/support/search/{supporter}', ShowSupporterProfile::class)
        ->name('supporter.profile');

    Route::livewire('/dashboard/support/search/{supporter}/activity', ShowSupporterProfile::class)
        ->withTrashed()
        ->name('supporter.activity');
});
