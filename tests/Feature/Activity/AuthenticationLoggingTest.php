<?php

use App\Livewire\Pages\Profile\ShowLogin;
use App\Models\User;
use App\Services\GuestActivationService;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Tests\Support\ActivityLogs;

it('logs successful registration and login with user and subject relationships', function (): void {
    $user = User::factory()->create(['email' => 'activity-login@example.test', 'password' => 'password']);
    Livewire::test(ShowLogin::class)
        ->set('email', $user->email)
        ->set('password', 'password')
        ->call('login')
        ->assertHasNoErrors();

    $this->assertAuthenticatedAs($user);
    $this->actingAs($user)->post(route('logout'));

    expect(ActivityLogs::forEvent('user.created')->whereBelongsTo($user, 'user')->exists())->toBeTrue();
    expect(ActivityLogs::forEvent('auth.login')->whereBelongsTo($user, 'user')->exists())->toBeTrue();
    expect(ActivityLogs::forEvent('auth.logout')->where('user_id', $user->id)->exists())->toBeTrue();

    Livewire::test(ShowLogin::class)
        ->set('email', 'activity-login@example.test')
        ->set('password', 'incorrect')
        ->call('login')
        ->assertHasErrors('email');
    expect(ActivityLogs::forEvent('auth.login')->count())->toBe(1);
});

it('logs guest creation and successful activation once', function (): void {
    $guest = User::factory()->create(['email' => 'activation@example.test', 'is_guest' => true, 'password' => null]);
    expect(ActivityLogs::forEvent('user.guest_created')->count())->toBe(1);

    $url = URL::temporarySignedRoute('guest.activate.store', now()->addMinutes(30), [
        'user' => $guest->id,
        'emailHash' => GuestActivationService::emailHash($guest),
    ]);
    $this->post($url, [
        'first_name' => 'Guest', 'last_name' => 'Donor', 'password' => 'StrongPassword123!',
        'password_confirmation' => 'StrongPassword123!',
    ])->assertRedirect();

    expect(ActivityLogs::forEvent('user.activated')->count())->toBe(1);
});
