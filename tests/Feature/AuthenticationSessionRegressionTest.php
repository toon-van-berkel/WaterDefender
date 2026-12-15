<?php

use App\Livewire\Pages\Profile\ShowLogin;
use App\Livewire\Pages\Profile\ShowRegister;
use App\Models\User;
use App\Services\GuestActivationService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;

it('protects the dashboard, profile and donation history from unauthenticated requests', function () {
    foreach (['dashboard', 'dashboard.profile', 'dashboard.donations'] as $name) {
        $this->get(route($name))->assertRedirect(route('login.show'));
    }
});

it('establishes an authenticated web session when registering', function () {
    Livewire::test(ShowRegister::class)
        ->set('email', 'session-registration@example.test')
        ->set('password', 'StrongPassword123!')
        ->call('register')
        ->assertHasNoErrors()
        ->assertDispatched('auth-success');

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

    $this->post($url, ['password' => 'StrongPassword123!', 'password_confirmation' => 'StrongPassword123!'])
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
