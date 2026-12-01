<?php

use App\Livewire\About\ShowAbout;
use App\Livewire\Landing\ShowLanding;
use Illuminate\Support\Facades\Route;

Route::get('/', ShowLanding::class)->name('home');
Route::get('/about', ShowAbout::class)->name('about');

