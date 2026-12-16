<?php

use App\Livewire\Pages\Admin\ActivityIndex;
use App\Livewire\Pages\Admin\ShowAdmin;
use App\Livewire\Pages\Support\ShowSupporterProfile;
use App\Livewire\UserDirectory;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:2'])->prefix('/dashboard/admin')->group(function () {
    Route::get('/activity', ActivityIndex::class)
        ->name('admin.activity');

    Route::livewire('/', ShowAdmin::class)
        ->name('admin.show');

    Route::livewire('/users', UserDirectory::class)
        ->name('admin.users');

    Route::livewire('/supporters/{supporter}/donations', ShowSupporterProfile::class)
        ->withTrashed()
        ->name('admin.supporters.donations');
});
