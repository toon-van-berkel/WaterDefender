<?php

use App\Livewire\Pages\About\ShowAbout;
use App\Livewire\Pages\Landing\ShowLanding;
use Illuminate\Support\Facades\Route;

Route::get('/', ShowLanding::class)
    ->name('home');

Route::get('/about', ShowAbout::class)
    ->name('about');

require __DIR__ . '/routes/auth.php';
require __DIR__ . '/routes/admin.php';
require __DIR__ . '/routes/dashboard.php';
require __DIR__ . '/routes/legal.php';
require __DIR__ . '/routes/support.php';
require __DIR__ . '/routes/donation.php';
