<?php

use App\Models\PendingCheckout;
use App\Services\Stripe\StripeCheckoutStatusService;
use Tests\Support\StripeCheckoutFixtures;

it('tracks unpaid checkout states without recording a donation', function (string $sessionStatus, ?string $intentStatus, string $expected) {
    $pending = PendingCheckout::create([
        'amount_in_cents' => 1000,
        'currency' => 'EUR',
        'snapshot' => ['donor_email' => 'test@example.com'],
        'stripe_checkout_session_id' => 'cs_test_status',
    ]);

    $session = StripeCheckoutFixtures::createStripeCheckoutSession([
        'id' => 'cs_test_status',
        'amount_total' => 1000,
        'payment_status' => 'unpaid',
        'status' => $sessionStatus,
        'metadata' => [
            'flow' => 'waterdefender_donation_v1',
            'pending_checkout_id' => $pending->id,
        ],
        'payment_intent' => $intentStatus === null ? null : [
            'id' => 'pi_test_status',
            'object' => 'payment_intent',
            'status' => $intentStatus,
        ],
    ]);

    app(StripeCheckoutStatusService::class)->sync($session);

    expect($pending->refresh()->status)->toBe($expected);
    $this->assertDatabaseCount('donations', 0);
})->with([
    ['open', null, 'pending'],
    ['open', 'requires_payment_method', 'pending'],
    ['complete', 'processing', 'processing'],
    ['complete', 'requires_payment_method', 'failed'],
    ['expired', null, 'expired'],
    ['expired', 'processing', 'processing'],
]);

it('does not downgrade a paid checkout', function () {
    $pending = PendingCheckout::create([
        'amount_in_cents' => 1000,
        'currency' => 'EUR',
        'snapshot' => ['donor_email' => 'test@example.com'],
        'stripe_checkout_session_id' => 'cs_test_paid',
        'status' => 'paid',
        'completed_at' => now(),
    ]);

    $session = StripeCheckoutFixtures::createStripeCheckoutSession([
        'id' => 'cs_test_paid',
        'amount_total' => 1000,
        'payment_status' => 'unpaid',
        'status' => 'expired',
        'payment_intent' => null,
        'metadata' => [
            'flow' => 'waterdefender_donation_v1',
            'pending_checkout_id' => $pending->id,
        ],
    ]);

    app(StripeCheckoutStatusService::class)->sync($session);

    expect($pending->refresh()->status)->toBe('paid');
});
