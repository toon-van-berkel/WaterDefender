<?php

use App\Mail\DonationConfirmation;
use App\Mail\GuestAccountActivation;
use App\Models\Donation;
use App\Models\User;
use App\Services\Stripe\StripePaymentService;
use App\Services\StripeDonationService;
use Illuminate\Support\Facades\Mail;

it('records a guest donation, sends emails once, and preserves history on activation', function () {
    Mail::fake();
    $checkout = guestPaidCheckout(true);
    $this->mock(StripePaymentService::class)->makePartial()->shouldReceive('retrieve')->twice()
        ->with('cs_test_guest')->andReturn(guestPaidSession($checkout));

    $service = app(StripeDonationService::class);
    $donation = $service->process('cs_test_guest');
    expect($donation)->not->toBeNull();
    $service->process('cs_test_guest');
    expect($checkout->refresh()->snapshot)->toBe([]);
    expect($checkout->snapshot_purged_at)->not->toBeNull();
    expect($donation?->getAttribute('donor_email'))->toBe('guest@example.com');
    $this->assertDatabaseCount('donations', 1);

    $user = User::query()->where('email', 'guest@example.com')->firstOrFail();
    expect($user->is_guest)->toBeTrue();
    expect($donation?->user_id)->toBe($user->id);
    expect($donation?->getAttribute('billing_city'))->toBe('Rotterdam');
    expect($donation?->getAttribute('donor_address'))->toBe('Residential street 1');
    expect($donation?->getAttribute('donor_place_of_residence'))->toBe('Delft');
    expect($checkout->refresh()->status)->toBe('paid');
    $this->assertDatabaseCount('donations', 1);
    Mail::assertSent(DonationConfirmation::class, 1);
    Mail::assertSent(GuestAccountActivation::class, 1);

    $activation = Mail::sent(GuestAccountActivation::class)->first();
    $url = $activation->activationUrl;
    $this->get($url)->assertOk();
    expect($user->refresh()->is_guest)->toBeTrue();
    $this->post($url, ['first_name' => 'Guest', 'last_name' => 'Donor', 'password' => 'StrongPassword123!', 'password_confirmation' => 'StrongPassword123!'])
        ->assertRedirect(route('login.show'));
    expect($user->refresh()->is_guest)->toBeFalse();
    expect($user->email_verified_at)->not->toBeNull();
    expect(Donation::query()->sole()->user_id)->toBe($user->id);
    $this->get($url)->assertForbidden();
});

it('does not send an activation email when a guest opts out', function () {
    Mail::fake();
    $checkout = guestPaidCheckout(false);
    $this->mock(StripePaymentService::class)->makePartial()->shouldReceive('retrieve')->once()->andReturn(guestPaidSession($checkout));
    app(StripeDonationService::class)->process('cs_test_guest');
    Mail::assertSent(DonationConfirmation::class, 1);
    Mail::assertNotSent(GuestAccountActivation::class);
    expect(User::query()->where('email', 'guest@example.com')->firstOrFail()->is_guest)->toBeTrue();
});

it('does not link a guest donation to a registered account solely by email', function () {
    Mail::fake();
    $user = User::factory()->create(['email' => 'registered@example.com']);
    $checkout = guestPaidCheckout(true, $user->email);
    $this->mock(StripePaymentService::class)->makePartial()->shouldReceive('retrieve')->once()->andReturn(guestPaidSession($checkout));
    $donation = app(StripeDonationService::class)->process('cs_test_guest');
    expect($donation?->user_id)->toBeNull();
    Mail::assertSent(DonationConfirmation::class, 1);
    Mail::assertNotSent(GuestAccountActivation::class);
});

it('records a guest donation without restoring or linking a disabled account', function () {
    Mail::fake();
    $user = User::factory()->create(['email' => 'disabled@example.com']);
    $user->delete();
    $checkout = guestPaidCheckout(true, 'Disabled@example.com');
    $this->mock(StripePaymentService::class)->makePartial()->shouldReceive('retrieve')->once()->andReturn(guestPaidSession($checkout));

    $donation = app(StripeDonationService::class)->process('cs_test_guest');

    expect($donation)->not->toBeNull()
        ->and($donation->user_id)->toBeNull()
        ->and($donation->donor_email)->toBe('Disabled@example.com')
        ->and($user->fresh()->trashed())->toBeTrue()
        ->and($checkout->refresh()->status)->toBe('paid');
    $this->assertDatabaseCount('users', 1);
    $this->assertDatabaseCount('donations', 1);
    Mail::assertNotSent(GuestAccountActivation::class);
});

it('rejects a paid session whose amount differs from the original checkout', function () {
    Mail::fake();
    $checkout = guestPaidCheckout(true);
    $session = guestPaidSession($checkout);
    $checkout->update(['amount_in_cents' => 2500]);
    $this->mock(StripePaymentService::class)->makePartial()->shouldReceive('retrieve')->once()->andReturn($session);

    expect(fn () => app(StripeDonationService::class)->process('cs_test_guest'))
        ->toThrow(RuntimeException::class, 'Pending checkout does not match the Stripe payment.');
    $this->assertDatabaseCount('donations', 0);
    expect($checkout->refresh()->completed_at)->toBeNull();
    Mail::assertNothingSent();
});
