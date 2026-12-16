<?php

use App\Exceptions\DonationCheckoutBlocked;
use App\Models\PendingCheckout;
use App\Services\Donations\DonationCheckoutService;
use App\Services\Donations\DonationDraftService;
use App\Services\Stripe\StripePaymentService;
use App\Services\StripeCheckoutService;
use Stripe\Checkout\Session;

it('records monthly consent against the amount before creating the Stripe checkout', function (): void {
    $stripe = $this->mock(StripeCheckoutService::class);
    $stripe->shouldReceive('create')->once()->andReturnUsing(function (string $email, int $amount, bool $createAccount, mixed $user, string $pendingId) {
        $pending = PendingCheckout::findOrFail($pendingId);
        expect($pending->monthly_consented_at)->not->toBeNull()
            ->and($pending->monthly_consent_version)->toBe('sepa-monthly-v1')
            ->and($pending->amount_in_cents)->toBe(1500);

        return Session::constructFrom(['id' => 'cs_test_monthly_consent']);
    });

    $this->mock(StripePaymentService::class)->shouldReceive('retrieve')->once()->andReturnUsing(function () {
        $pending = PendingCheckout::query()->sole();

        return Session::constructFrom([
            'id' => 'cs_test_monthly_consent',
            'mode' => 'subscription',
            'status' => 'open',
            'payment_status' => 'unpaid',
            'payment_intent' => null,
            'amount_total' => 1500,
            'currency' => 'eur',
            'customer_email' => 'donor@example.com',
            'client_secret' => 'test_secret',
            'metadata' => [
                'flow' => 'waterdefender_donation_v1',
                'pending_checkout_id' => $pending->id,
                'recurring_donation_id' => (string) $pending->recurring_donation_id,
                'donor_type' => 'guest',
                'create_account' => 'false',
            ],
        ]);
    });

    app(DonationCheckoutService::class)->start(
        ['donor_email' => 'donor@example.com'], 1500, false, null, 'monthly', true,
    );

    $pending = PendingCheckout::query()->sole();
    $pending->update(['snapshot' => [], 'snapshot_purged_at' => now()]);
    expect($pending->refresh()->monthly_consented_at)->not->toBeNull();
});

it('reuses the same Stripe session for unchanged donor details and amount', function () {
    $pending = reuseTestPending();
    $stripe = $this->mock(StripeCheckoutService::class);
    $stripe->shouldNotReceive('create');
    $stripe->shouldNotReceive('expire');
    $this->mock(StripePaymentService::class)->shouldReceive('retrieve')->twice()
        ->with('cs_test_existing')->andReturn(reuseTestSession($pending));

    $service = app(DonationCheckoutService::class);
    $first = $service->start(['donor_email' => 'donor@example.com'], 1000, false, null);
    $second = $service->start(['donor_email' => 'donor@example.com'], 1000, false, null);

    expect($first->id)->toBe($second->id)->toBe('cs_test_existing');
    $this->assertDatabaseCount('pending_checkouts', 1);
});

it('expires the old session before replacing changed checkout data', function (int $amount, string $message) {
    $old = reuseTestPending();
    $stripe = $this->mock(StripeCheckoutService::class);
    $stripe->shouldReceive('expire')->once()->with('cs_test_existing');
    $stripe->shouldReceive('create')->once()->andReturnUsing(function () use ($old) {
        expect($old->refresh()->status)->toBe('expired');
        expect($old->checkout_scope)->toBeNull();
        $new = PendingCheckout::query()->whereNotNull('checkout_scope')->firstOrFail();

        return reuseTestSession($new);
    });
    $payments = $this->mock(StripePaymentService::class);
    $payments->shouldReceive('retrieve')->with('cs_test_existing')->twice()
        ->andReturn(reuseTestSession($old), reuseTestSession($old, 'expired'));
    $payments->shouldReceive('retrieve')->once()->with(Mockery::on(fn ($id) => $id !== 'cs_test_existing'))
        ->andReturnUsing(fn ($id) => reuseTestSession(PendingCheckout::query()->where('stripe_checkout_session_id', $id)->firstOrFail()));

    $session = app(DonationCheckoutService::class)->start(['donor_email' => 'donor@example.com', 'message' => $message], $amount, false, null);

    expect($session->id)->not->toBe('cs_test_existing');
    expect(PendingCheckout::query()->whereNotNull('checkout_scope')->sole()->amount_in_cents)->toBe($amount);
    $this->assertDatabaseCount('pending_checkouts', 2);
})->with([[2500, ''], [1000, 'A new message']]);

it('blocks replacement when payment has started or already completed',
    function (string $status, string $paymentStatus, string $intentStatus) {
        $pending = reuseTestPending();
        $stripe = $this->mock(StripeCheckoutService::class);
        $stripe->shouldNotReceive('create');
        $stripe->shouldNotReceive('expire');
        $this->mock(StripePaymentService::class)->shouldReceive('retrieve')->once()
            ->with('cs_test_existing')->andReturn(reuseTestSession($pending, $status, $paymentStatus, $intentStatus));

        try {
            app(DonationCheckoutService::class)->start(['donor_email' => 'donor@example.com'], 2500, false, null);
            $this->fail('A new checkout must not be created.');
        } catch (DonationCheckoutBlocked $exception) {
            expect($exception->sessionId)->toBe('cs_test_existing');
        }

        expect($pending->refresh()->checkout_scope)->not->toBeNull();
        $this->assertDatabaseCount('pending_checkouts', 1);
    })->with([
        ['open', 'unpaid', 'requires_action'],
        ['complete', 'unpaid', 'processing'],
        ['complete', 'paid', 'succeeded'],
    ]);

it('does not replace a checkout when expiration fails', function () {
    $pending = reuseTestPending();
    $stripe = $this->mock(StripeCheckoutService::class);
    $stripe->shouldNotReceive('create');
    $stripe->shouldReceive('expire')->once()->andThrow(new RuntimeException('Expiration failed'));
    $this->mock(StripePaymentService::class)->shouldReceive('retrieve')->once()->andReturn(reuseTestSession($pending));

    expect(fn () => app(DonationCheckoutService::class)->start(['donor_email' => 'donor@example.com'], 2500, false, null))
        ->toThrow(RuntimeException::class, 'Expiration failed');
    expect($pending->refresh()->checkout_scope)->not->toBeNull();
    $this->assertDatabaseCount('pending_checkouts', 1);
});

it('retries an interrupted Stripe create with the same local UUID', function () {
    $stripe = $this->mock(StripeCheckoutService::class);
    $attempts = [];
    $stripe->shouldReceive('create')->twice()->andReturnUsing(function (string $email, int $amount, bool $createAccount, mixed $user, string $pendingId) use (&$attempts) {
        $attempts[] = [$email, $amount, $createAccount, $user, $pendingId];

        if (count($attempts) === 1) {
            throw new RuntimeException('Lost response');
        }

        return reuseTestSession(PendingCheckout::findOrFail($pendingId));
    });
    $stripe->shouldNotReceive('expire');
    $payments = $this->mock(StripePaymentService::class);
    $service = app(DonationCheckoutService::class);
    $snapshot = ['donor_email' => 'donor@example.com'];

    expect(fn () => $service->start($snapshot, 1000, false, null))->toThrow(RuntimeException::class, 'Lost response');
    $pending = PendingCheckout::query()->sole();
    expect($pending->stripe_checkout_session_id)->toBeNull();

    $payments->shouldReceive('retrieve')->once()->with('cs_test_'.$pending->id)->andReturn(reuseTestSession($pending));

    $session = $service->start($snapshot, 1000, false, null);

    expect($attempts)->toBe([
        ['donor@example.com', 1000, false, null, $pending->id],
        ['donor@example.com', 1000, false, null, $pending->id],
    ]);
    expect($pending->refresh()->stripe_checkout_session_id)->toBe($session->id);
    $this->assertDatabaseCount('pending_checkouts', 1);
});

it('preserves a changed draft when an earlier paid result is displayed', function () {
    $drafts = app(DonationDraftService::class);
    $drafts->save(['amount' => 10, 'step' => 3]);
    $drafts->rememberCheckout('cs_test_earlier');
    $drafts->save(['amount' => 25, 'step' => 3]);
    $drafts->allowResult('cs_test_earlier');
    $drafts->clearCompleted('cs_test_earlier');

    expect($drafts->load())->toBe(['amount' => 25, 'step' => 3]);
});

it('keeps the checkout association when only the form step changes', function () {
    $drafts = app(DonationDraftService::class);
    $drafts->save(['amount' => 10, 'step' => 3]);
    $drafts->rememberCheckout('cs_test_navigation');
    $drafts->save(['amount' => 10, 'step' => 1]);
    $drafts->clearCompleted('cs_test_navigation');

    expect($drafts->load())->toBe([]);
});
