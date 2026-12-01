<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Landing\ShowLanding;
use App\Livewire\Donate\CreateDonation;

Route::get('/', ShowLanding::class)->name('home');

Route::get('/donate', CreateDonation::class)->name('donations.create');
