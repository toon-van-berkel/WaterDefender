<?php

use App\Livewire\Pages\About\ShowAbout;
use App\Livewire\Pages\Dashboard\ShowDashboard;
use App\Livewire\Pages\Donate\CreateDonation;
use App\Livewire\Pages\Donate\DonationsOverview;
use App\Livewire\Pages\Landing\ShowLanding;
use App\Livewire\Pages\Profile\ShowLogin;
use App\Livewire\Pages\Profile\ShowProfile;
use App\Livewire\Pages\Profile\ShowRegister;
use App\Livewire\Pages\Support\SearchSupporter;
use App\Livewire\Pages\Support\ShowFaq;
use App\Livewire\Pages\Support\ShowSupporterProfile;
use Illuminate\Support\Facades\Route;

Route::get('/', ShowLanding::class)->name('home');
Route::get('/about', ShowAbout::class)->name('about');
Route::get('/profile', ShowProfile::class)->name('profile');
Route::get('/dashboard', ShowDashboard::class)->name('dashboard');
Route::get('/donate', CreateDonation::class)->name('donations.create');
Route::get('/search/supporter', SearchSupporter::class)->name('supporter.search');
Route::get('/search/supporter/{supporter}', ShowSupporterProfile::class)->name('supporter.profile');

Route::get('/donations', DonationsOverview::class)->middleware('auth')->name('donations.show');
Route::get('/faq', ShowFaq::class)->name('pages.support.faq');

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
