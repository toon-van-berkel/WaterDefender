<?php

use App\Livewire\Pages\Admin\ActivityIndex;
use App\Livewire\Pages\Admin\ShowAdmin;
use App\Livewire\Pages\Support\ShowSupporterProfile;
use App\Livewire\UserDirectory;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:2'])->prefix('dashboard/admin')->name('admin.')->group(function () {
    Route::get('/activity', ActivityIndex::class)
        ->name('activity');

    Route::livewire('/', ShowAdmin::class)
        ->name('show');

    Route::livewire('/users', UserDirectory::class)
        ->name('users');

    Route::livewire('/supporters/{supporter}/donations', ShowSupporterProfile::class)
        ->withTrashed()
        ->name('supporters.donations');
});
