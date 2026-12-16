<?php

use App\Http\Controllers\DonationResultController;
use App\Http\Controllers\StripeWebhookController;
use App\Livewire\Pages\Donate\CreateDonation;
use Illuminate\Support\Facades\Route;

Route::prefix('donate')->name('donations.')->group(function () {
    Route::get('/', CreateDonation::class)
        ->name('create');

    Route::get('/result', DonationResultController::class)
        ->middleware('throttle:30,1')
        ->name('result');
});

Route::post('/stripe/webhook', StripeWebhookController::class)
    ->name('stripe.webhook');
