<?php

use App\Models\PendingCheckout;
use App\Models\RecurringDonation;
use App\Services\Donations\ExpiredCheckoutCleanup;
use App\Services\Stripe\StripePaymentService;
use Stripe\Checkout\Session;

function cleanupPending(): PendingCheckout
{
    $checkout = PendingCheckout::create([
        'amount_in_cents' => 1000,
        'currency' => 'EUR',
        'status' => 'pending',
        'checkout_scope' => str_repeat('a', 64),
        'snapshot' => ['donor_email' => 'donor@example.com', 'message' => 'Private'],
        'stripe_checkout_session_id' => 'cs_test_cleanup',
    ]);
    $checkout->forceFill(['created_at' => now()->subDays(8)])->save();

    return $checkout;
}

function cleanupSession(PendingCheckout $checkout, string $status, string $paymentStatus, ?string $intentStatus): Session
{
    return Session::constructFrom([
        'id' => $checkout->stripe_checkout_session_id,
        'object' => 'checkout.session',
        'mode' => 'payment',
        'currency' => 'eur',
        'amount_total' => 1000,
        'status' => $status,
        'payment_status' => $paymentStatus,
        'metadata' => ['flow' => 'waterdefender_donation_v1', 'pending_checkout_id' => $checkout->id],
        'payment_intent' => $intentStatus === null ? null : ['id' => 'pi_test_cleanup', 'object' => 'payment_intent', 'status' => $intentStatus],
    ]);
}

it('purges abandoned snapshots only after confirming irreversible expiration', function () {
    $checkout = cleanupPending();
    $this->mock(StripePaymentService::class)->shouldReceive('retrieve')->twice()
        ->with('cs_test_cleanup')->andReturn(cleanupSession($checkout, 'expired', 'unpaid', null));

    $this->artisan('donations:cleanup-checkouts', ['--dry-run' => true])->assertSuccessful();
    expect($checkout->refresh()->snapshot_purged_at)->toBeNull();
    expect($checkout->snapshot)->not->toBeEmpty();

    $this->artisan('donations:cleanup-checkouts')->assertSuccessful();
    $checkout->refresh();
    expect($checkout->snapshot)->toBe([]);
    expect($checkout->snapshot_purged_at)->not->toBeNull();
    expect($checkout->checkout_scope)->toBeNull();
    expect($checkout->status)->toBe('expired');
    $this->assertDatabaseCount('donations', 0);

    $this->artisan('donations:cleanup-checkouts')->assertSuccessful();
});

it('retains unresolved or paid checkouts even when old', function (string $status, string $paymentStatus, ?string $intentStatus) {
    $checkout = cleanupPending();
    $this->mock(StripePaymentService::class)->shouldReceive('retrieve')->once()
        ->andReturn(cleanupSession($checkout, $status, $paymentStatus, $intentStatus));

    expect(app(ExpiredCheckoutCleanup::class)->purge($checkout))->toBeFalse();
    expect($checkout->refresh()->snapshot)->not->toBeEmpty();
    expect($checkout->checkout_scope)->not->toBeNull();
})->with([
    ['open', 'unpaid', 'requires_action'],
    ['complete', 'unpaid', 'processing'],
    ['expired', 'unpaid', 'processing'],
    ['complete', 'paid', 'succeeded'],
]);

it('purges failed complete sessions when the intent needs a new payment method', function () {
    $checkout = cleanupPending();
    $this->mock(StripePaymentService::class)->shouldReceive('retrieve')->once()
        ->with('cs_test_cleanup')->andReturn(cleanupSession($checkout, 'complete', 'unpaid', 'requires_payment_method'));

    expect(app(ExpiredCheckoutCleanup::class)->purge($checkout))->toBeTrue();
    expect($checkout->refresh()->status)->toBe('failed');
    expect($checkout->snapshot)->toBe([]);
    expect($checkout->snapshot_purged_at)->not->toBeNull();
});

it('retains checkouts when Stripe verification fails', function () {
    $checkout = cleanupPending();
    $this->mock(StripePaymentService::class)->shouldReceive('retrieve')->once()
        ->andThrow(new RuntimeException('Verification failed'));
    expect(fn () => app(ExpiredCheckoutCleanup::class)->purge($checkout))->toThrow(RuntimeException::class);
    expect($checkout->refresh()->snapshot)->not->toBeEmpty();
    expect($checkout->checkout_scope)->not->toBeNull();
});

it('does not query Stripe for recent or completed checkouts', function () {
    $checkout = cleanupPending();
    $checkout->forceFill(['created_at' => now()])->save();
    $this->mock(StripePaymentService::class)->shouldNotReceive('retrieve');
    $this->artisan('donations:cleanup-checkouts')->assertSuccessful();
    $checkout->forceFill(['created_at' => now()->subDays(8), 'completed_at' => now(), 'status' => 'paid'])->save();
    $this->artisan('donations:cleanup-checkouts')->assertSuccessful();
    expect($checkout->refresh()->snapshot)->not->toBeEmpty();
});

it('marks a recurring donation incomplete when its expired Checkout is purged', function () {
    $recurring = RecurringDonation::query()->create(['amount' => '10.00', 'status' => 'incomplete']);
    $checkout = PendingCheckout::query()->create([
        'recurring_donation_id' => $recurring->id,
        'amount_in_cents' => 1000,
        'currency' => 'EUR',
        'frequency' => 'monthly',
        'status' => 'pending',
        'checkout_scope' => str_repeat('b', 64),
        'snapshot' => ['donor_email' => 'donor@example.com'],
        'stripe_checkout_session_id' => 'cs_test_monthly_expired',
    ]);
    $checkout->forceFill(['created_at' => now()->subDays(8)])->save();
    $session = Session::constructFrom([
        'id' => $checkout->stripe_checkout_session_id,
        'object' => 'checkout.session',
        'mode' => 'subscription',
        'currency' => 'eur',
        'amount_total' => 1000,
        'status' => 'expired',
        'payment_status' => 'unpaid',
        'metadata' => ['flow' => 'waterdefender_donation_v1', 'pending_checkout_id' => $checkout->id],
        'payment_intent' => null,
    ]);
    $this->mock(StripePaymentService::class)->shouldReceive('retrieve')->once()
        ->with($checkout->stripe_checkout_session_id)->andReturn($session);

    expect(app(ExpiredCheckoutCleanup::class)->purge($checkout))->toBeTrue()
        ->and($recurring->refresh()->status)->toBe('incomplete_expired');
});
