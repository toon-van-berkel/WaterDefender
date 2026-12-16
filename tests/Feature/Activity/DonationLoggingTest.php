<?php

use App\Actions\Donations\RecordDonation;
use App\Models\Donation;
use App\Models\PendingCheckout;
use App\Services\ActivityLogger;
use Illuminate\Support\Str;
use Stripe\Checkout\Session;
use Stripe\PaymentIntent;
use Tests\Support\ActivityLogs;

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
        'mode' => 'payment',
        'amount_total' => 2500,
        'currency' => 'eur',
        'customer_email' => 'donor@example.test',
        'metadata' => ['flow' => 'waterdefender_donation_v1', 'pending_checkout_id' => $pending->id, 'donor_type' => 'guest', 'create_account' => 'false'],
    ]);
    $intent = PaymentIntent::constructFrom(['id' => 'pi_activity']);

    $donation = app(RecordDonation::class)->execute($session, $intent, 2500, 'Test Donor');
    expect(ActivityLogs::forEvent('donation.received')->count())->toBe(1);
    expect(ActivityLogs::forEvent('donation.received')->first()?->subject->is($donation))->toBeTrue();

    app(RecordDonation::class)->execute($session, $intent, 2500, 'Test Donor');
    expect(ActivityLogs::forEvent('donation.received')->count())->toBe(1);

    $this->mock(ActivityLogger::class)->shouldReceive('log')->andThrow(new RuntimeException('activity unavailable'));
    $pending = PendingCheckout::query()->create([
        'amount_in_cents' => 2500,
        'currency' => 'EUR',
        'create_account' => false,
        'snapshot' => ['donor_email' => 'donor@example.test', 'donor_first_name' => 'Test'],
        'stripe_checkout_session_id' => 'cs_activity_failure',
    ]);
    $failedSession = Session::constructFrom([
        'id' => 'cs_activity_failure',
        'mode' => 'payment',
        'amount_total' => 2500,
        'currency' => 'eur',
        'customer_email' => 'donor@example.test',
        'metadata' => ['flow' => 'waterdefender_donation_v1', 'pending_checkout_id' => $pending->id, 'donor_type' => 'guest', 'create_account' => 'false'],
    ]);
    $failedIntent = PaymentIntent::constructFrom(['id' => 'pi_activity_failure']);
    expect(fn () => app(RecordDonation::class)->execute($failedSession, $failedIntent, 2500, 'Test Donor'))->toThrow(
        RuntimeException::class,
        'activity unavailable',
    );
    expect(Donation::query()->where('stripe_checkout_session_id', 'cs_activity_failure')->exists())->toBeFalse();
});
