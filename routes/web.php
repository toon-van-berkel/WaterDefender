<?php

use App\Livewire\Counter;
use App\Livewire\Landing\ShowLanding;
use Illuminate\Support\Facades\Route;

Route::get('/', ShowLanding::class)->name('home');
Route::view('/about', 'about')->name('about');
Route::get('/counter', Counter::class);
