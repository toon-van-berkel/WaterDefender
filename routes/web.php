<?php

use Illuminate\Support\Facades\Route;
use App\Http\Livewire\Profile\ShowRegister;
use App\Http\Livewire\Profile\ShowLogin;

Route::view('/', 'welcome')->name('home');


//profile routes
Route::livewire('/register', ShowRegister::class )
    ->middleware('guest')
    ->name('register.show');
Route::livewire('/login', ShowLogin::class)
    ->middleware('guest')
    ->name('login.show');
Route::view('/logout', 'pages.user.⚡logout')
    ->middleware('auth')
    ->name('logout.show');
