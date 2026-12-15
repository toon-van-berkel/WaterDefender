<?php

use App\Livewire\Pages\Profile\ShowLogin;
use App\Livewire\Pages\Profile\ShowRegister;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;

it('dispatches login success without a livewire redirect', function (): void {
    $user = User::factory()->create([
        'password' => Hash::make('password'),
    ]);

    $component = Livewire::test(ShowLogin::class)
        ->set('email', $user->email)
        ->set('password', 'password')
        ->call('login');

    $component
        ->assertDispatched('auth-success');

    $this->assertAuthenticatedAs($user, 'web');

    expect($component->effects)->not->toHaveKey('redirect');
});

it('dispatches registration success without a livewire redirect', function (): void {
    $component = Livewire::test(ShowRegister::class)
        ->set('email', 'new-user@example.test')
        ->set('password', 'password')
        ->call('register');

    $component
        ->assertDispatched('auth-success');

    expect($component->effects)->not->toHaveKey('redirect');
});
