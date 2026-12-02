<?php

use App\Livewire\Donate\CreateDonation;
use App\Livewire\Landing\ShowLanding;
use Illuminate\Support\Facades\Route;

Route::get('/', ShowLanding::class)->name('home');

Route::get('/donate', CreateDonation::class)->name('donations.create');
