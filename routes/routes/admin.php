<?php

use App\Livewire\Pages\Admin\ActivityIndex;
use App\Livewire\Pages\Admin\ShowAdmin;
use App\Livewire\Pages\Admin\ShowDonationHistory;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:2'])->group(function () {
    Route::get('/admin/activity', ActivityIndex::class)
        ->name('admin.activity');

    Route::livewire('/admin', ShowAdmin::class)
        ->name('admin.show');

    Route::livewire('/admin/supporters/{supporter}/donations', ShowDonationHistory::class)
        ->withTrashed()
        ->name('admin.supporters.donations');
});
