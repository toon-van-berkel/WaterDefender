<?php

use App\Actions\Donations\RecordDonation;
use App\Actions\Fortify\UpdateUserProfileInformation;
use App\Livewire\Pages\Profile\ShowLogin;
use App\Models\Donation;
use App\Models\PendingCheckout;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\GuestActivationService;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Stripe\Checkout\Session;
use Stripe\PaymentIntent;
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
        'password' => 'StrongPassword123!',
        'password_confirmation' => 'StrongPassword123!',
    ])->assertRedirect();

    expect(ActivityLogs::forEvent('user.activated')->count())->toBe(1);
});

it('logs only actual profile changes', function (): void {
    $user = User::factory()->create(['name' => 'Before']);
    $action = app(UpdateUserProfileInformation::class);
    $action->update($user, ['name' => 'Before', 'email' => $user->email]);
    expect(ActivityLogs::forEvent('user.profile_updated')->count())->toBe(0);

    $action->update($user, ['name' => 'After', 'email' => $user->email]);
    expect(ActivityLogs::forEvent('user.profile_updated')->count())->toBe(1);
});

it('records a verified donation once and rolls activity back with a failed transaction', function (): void {
    $pending = PendingCheckout::query()->create([
        'id' => (string) Str::uuid(),
        'amount_in_cents' => 2500,
        'currency' => 'EUR',
        'create_account' => false,
        'snapshot' => ['donor_email' => 'donor@example.test', 'donor_first_name' => 'Test'],
        'stripe_checkout_session_id' => 'cs_activity',
    ]);
    $session = Session::constructFrom([
        'id' => 'cs_activity',
        'currency' => 'eur',
        'customer_email' => 'donor@example.test',
        'metadata' => ['pending_checkout_id' => $pending->id, 'donor_type' => 'guest', 'create_account' => 'false'],
    ]);
    $intent = PaymentIntent::constructFrom(['id' => 'pi_activity']);

    $donation = app(RecordDonation::class)->execute($session, $intent, 2500, 'Test Donor');
    expect(ActivityLogs::forEvent('donation.received')->count())->toBe(1);
    expect(ActivityLogs::forEvent('donation.received')->first()?->subject->is($donation))->toBeTrue();

    app(RecordDonation::class)->execute($session, $intent, 2500, 'Test Donor');
    expect(ActivityLogs::forEvent('donation.received')->count())->toBe(1);

    $this->mock(ActivityLogger::class)->shouldReceive('log')->andThrow(new RuntimeException('activity unavailable'));
    $pending->update(['stripe_checkout_session_id' => 'cs_activity_failure']);
    $failedSession = Session::constructFrom([
        'id' => 'cs_activity_failure',
        'currency' => 'eur',
        'customer_email' => 'donor@example.test',
        'metadata' => ['pending_checkout_id' => $pending->id, 'donor_type' => 'guest', 'create_account' => 'false'],
    ]);
    expect(fn () => app(RecordDonation::class)->execute($failedSession, $intent, 2500, 'Test Donor'))->toThrow(
        RuntimeException::class,
    );
    expect(Donation::query()->where('stripe_checkout_session_id', 'cs_activity_failure')->exists())->toBeFalse();
});
