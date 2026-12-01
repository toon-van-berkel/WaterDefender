<?php

use App\Livewire\About\ShowAbout;
use App\Livewire\Landing\ShowLanding;
use App\Livewire\Profile\ShowProfile;
use Illuminate\Support\Facades\Route;

Route::get('/', ShowLanding::class)->name('home');
Route::get('/about', ShowAbout::class)->name('about');
Route::get('/profile', ShowProfile::class)->name('profile');
