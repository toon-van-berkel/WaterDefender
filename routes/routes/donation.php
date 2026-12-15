<?php

use App\Http\Controllers\DonationResultController;
use App\Http\Controllers\StripeWebhookController;
use App\Livewire\Pages\Donate\CreateDonation;
use Illuminate\Support\Facades\Route;

Route::get('/donate', CreateDonation::class)
    ->name('donations.create');

Route::get('/donate/result', DonationResultController::class)
    ->middleware('throttle:30,1')
    ->name('donations.result');

Route::post('/stripe/webhook', StripeWebhookController::class)
    ->name('stripe.webhook');
