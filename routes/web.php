<?php

use App\Livewire\Profile\ShowLogin;
use App\Livewire\Profile\ShowRegister;
use Illuminate\Support\Facades\Route;
use App\Livewire\Landing\ShowLanding;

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
