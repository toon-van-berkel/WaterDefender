<?php

use App\Mail\DonationConfirmation;
use App\Mail\GuestAccountActivation;
use App\Models\Donation;
use App\Models\PendingCheckout;
use App\Models\User;
use App\Services\Stripe\StripePaymentService;
use App\Services\StripeDonationService;
use Illuminate\Support\Facades\Mail;
use Stripe\Checkout\Session;

function guestPaidSession(PendingCheckout $checkout): Session
{
    return Session::constructFrom([
        'id' => $checkout->stripe_checkout_session_id,
        'object' => 'checkout.session',
        'mode' => 'payment',
        'currency' => 'eur',
        'amount_total' => 1000,
        'status' => 'complete',
        'payment_status' => 'paid',
        'customer_email' => $checkout->snapshot['donor_email'],
        'customer_details' => ['name' => 'Guest Donor'],
        'metadata' => [
            'flow' => 'waterdefender_donation_v1',
            'type' => 'one_time',
            'pending_checkout_id' => $checkout->id,
            'donor_type' => 'guest',
            'create_account' => $checkout->create_account ? 'true' : 'false',
        ],
        'payment_intent' => [
            'id' => 'pi_test_guest',
            'object' => 'payment_intent',
            'status' => 'succeeded',
            'currency' => 'eur',
            'amount_received' => 1000,
            'payment_method' => [
                'id' => 'pm_test_guest',
                'object' => 'payment_method',
                'type' => 'ideal',
                'billing_details' => ['name' => 'Guest Donor'],
            ],
        ],
    ]);
}

function guestPaidCheckout(bool $createAccount, string $email = 'guest@example.com'): PendingCheckout
{
    return PendingCheckout::create([
        'amount_in_cents' => 1000,
        'currency' => 'EUR',
        'create_account' => $createAccount,
        'status' => 'pending',
        'snapshot' => [
            'donor_first_name' => 'Guest',
            'donor_last_name' => 'Donor',
            'donor_email' => $email,
            'donor_country' => 'NL',
            'donor_type' => 'personal',
            'donor_address' => 'Residential street 1',
            'donor_postal_code' => '1234AB',
            'donor_place_of_residence' => 'Delft',
            'billing_city' => 'Rotterdam',
            'message' => 'Test donation',
        ],
        'stripe_checkout_session_id' => 'cs_test_guest',
    ]);
}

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
    $this->post($url, ['password' => 'StrongPassword123!', 'password_confirmation' => 'StrongPassword123!'])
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
