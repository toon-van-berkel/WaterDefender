<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Landing\ShowLanding;

Route::get('/', ShowLanding::class)->name('home');
