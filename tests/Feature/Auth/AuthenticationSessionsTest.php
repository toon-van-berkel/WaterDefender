<?php

use App\Livewire\Pages\Profile\ShowLogin;
use App\Livewire\Pages\Profile\ShowRegister;
use App\Models\User;
use App\Services\GuestActivationService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;

it('establishes an authenticated web session when registering', function () {
    $component = Livewire::test(ShowRegister::class)
        ->set('firstName', 'Jane')
        ->set('lastName', 'Doe')
        ->set('email', 'session-registration@example.test')
        ->set('password', 'StrongPassword123!')
        ->call('register')
        ->assertHasNoErrors()
        ->assertDispatched('auth-success');

    expect($component->effects)->not->toHaveKey('redirect');

    $user = User::query()->where('email', 'session-registration@example.test')->firstOrFail();
    $this->assertAuthenticatedAs($user, 'web');
    Auth::forgetGuards();
    $this->assertAuthenticatedAs($user, 'web');
    $this->get(route('dashboard'))->assertOk();
});

it('authenticates an activated guest and allows access to their donation history', function () {
    $user = User::factory()->create(['email' => 'activated-session@example.test', 'is_guest' => true, 'password' => null]);
    $user->donations()->create(['amount' => '10.00', 'type' => 'one_time', 'payment_method' => 'ideal']);
    $url = URL::temporarySignedRoute('guest.activate.show', now()->addMinutes(30), [
        'user' => $user->id,
        'emailHash' => GuestActivationService::emailHash($user),
    ]);

    $this->post($url, ['first_name' => 'Guest', 'last_name' => 'Donor', 'password' => 'StrongPassword123!', 'password_confirmation' => 'StrongPassword123!'])
        ->assertRedirect(route('login.show'));
    expect($user->refresh()->is_guest)->toBeFalse();

    Livewire::test(ShowLogin::class)
        ->set('email', 'ACTIVATED-SESSION@example.test')
        ->set('password', 'StrongPassword123!')
        ->call('login')
        ->assertHasNoErrors()
        ->assertDispatched('auth-success');

    $this->assertAuthenticatedAs($user, 'web');
    Auth::forgetGuards();
    $this->assertAuthenticatedAs($user, 'web');
    $this->get(route('dashboard.donations'))->assertOk();
    expect($user->donations()->count())->toBe(1);
});

it('does not dispatch authentication success for an unactivated guest', function () {
    $user = User::factory()->create(['is_guest' => true, 'password' => null]);

    Livewire::test(ShowLogin::class)
        ->set('email', $user->email)
        ->set('password', 'StrongPassword123!')
        ->call('login')
        ->assertHasErrors('email')
        ->assertNotDispatched('auth-success');

    $this->assertGuest('web');
});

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
