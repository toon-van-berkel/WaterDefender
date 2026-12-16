<?php

use App\Livewire\Pages\Support\ShowFaq;
use Illuminate\Support\Facades\Route;

Route::get('/faq', ShowFaq::class)
    ->name('pages.support.faq');

Route::view('/privacy-policy', 'pages.information', ['title' => 'Privacy Policy'])
    ->name('privacy-policy');

Route::view('/donation-terms', 'pages.information', ['title' => 'Donation Terms'])
    ->name('donation-terms');
