<?php

use App\Livewire\About\ShowAbout;
use App\Livewire\Dashboard\ShowDashboard;
use App\Livewire\Landing\ShowLanding;
use App\Livewire\Profile\ShowLogin;
use App\Livewire\Profile\ShowProfile;
use App\Livewire\Profile\ShowRegister;
use Illuminate\Support\Facades\Route;
use App\Livewire\Donate\CreateDonation;
use App\Livewire\Donate\donationsOverview;

Route::get('/', ShowLanding::class)->name('home');
Route::get('/about', ShowAbout::class)->name('about');
Route::get('/profile', ShowProfile::class)->name('profile');
Route::get('/dashboard', ShowDashboard::class)->name('dashboard');
Route::get('/donate', CreateDonation::class)->name('donations.create');
Route::get('/donations', donationsOverview::class)->name('donations.show');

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
