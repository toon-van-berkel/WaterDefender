<?php

use App\Livewire\About\ShowAbout;
use App\Livewire\Landing\ShowLanding;
use Illuminate\Support\Facades\Route;

Route::get('/', ShowLanding::class)->name('home');
Route::get('/about', ShowAbout::class)->name('about');

use App\Livewire\Landing\ShowLanding;
use App\Livewire\Profile\ShowLogin;
use App\Livewire\Profile\ShowRegister;
use Illuminate\Support\Facades\Route;

Route::get('/', ShowLanding::class)->name('home');

// Profile routes
Route::livewire('/register', ShowRegister::class)
    ->middleware('guest')
    ->name('register.show');

Route::livewire('/login', ShowLogin::class)
    ->middleware('guest')
    ->name('login.show');
Route::view('/logout', 'pages.user.logout')
    ->middleware('auth')
    ->name('logout.show');
