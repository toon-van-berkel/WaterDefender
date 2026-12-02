<?php

use Illuminate\Support\Facades\Route;
use App\Http\Livewire\Profile\ShowCreate;

Route::view('/', 'welcome')->name('home');


//register routes
Route::livewire('/register', ShowCreate::class )
    ->middleware('guest')
    ->name('register');
Route::post('/register', [App\Actions\Fortify\CreateNewUser::class])
    ->middleware('guest')
    ->name('register.store');
