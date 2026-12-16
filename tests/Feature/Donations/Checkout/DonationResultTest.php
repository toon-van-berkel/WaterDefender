<?php

use App\Models\Donation;
use App\Models\PendingCheckout;
use App\Models\RecurringDonation;
use App\Models\User;
use App\Services\Donations\DonationDraftService;
use App\Services\Stripe\StripePaymentService;
use App\Services\StripeDonationService;
use App\Services\StripeRecurringDonationService;
use Stripe\Checkout\Session;

it('renders payment status and recovery content', function (
    string $status,
    ?string $resumeUrl,
    bool $canRetry,
    string $heading,
    string $label,
    string $description,
) {
    $this->withoutVite();
    PendingCheckout::create([
        'amount_in_cents' => 1000,
        'currency' => 'EUR',
        'frequency' => 'one_time',
        'snapshot' => ['donor_email' => 'test@example.com'],
        'stripe_checkout_session_id' => 'cs_test_status_content',
        'status' => $status,
        'completed_at' => $status === 'paid' ? now() : null,
    ]);
    app(DonationDraftService::class)->rememberCheckout('cs_test_status_content');

    if ($status !== 'paid') {
        $this->mock(StripeDonationService::class)->shouldReceive('process')->once()->andReturnNull();
    }

    if (in_array($status, ['pending', 'failed', 'expired'], true)) {
        $this->mock(StripePaymentService::class)->shouldReceive('recoveryOptions')->once()
            ->andReturn(['resumeUrl' => $resumeUrl, 'canRetry' => $canRetry]);
    }

    $this->get(route('donations.result', ['session_id' => 'cs_test_status_content']))
        ->assertOk()
        ->assertSee($heading)
        ->assertSee($label)
        ->assertSee($description);
})->with([
    'paid' => ['paid', null, false, 'Thank you for your donation!', 'Paid', 'Together, we can make a difference. Thank you for supporting WaterDefender and our mission to protect our waters.'],
    'processing' => ['processing', null, false, 'Your payment is being processed', 'Processing', 'We have not confirmed this payment yet. Please check the status before starting another donation.'],
    'failed' => ['failed', null, true, 'Your payment was unsuccessful', 'Failed', 'This checkout was not completed successfully. Your donation has not been recorded.'],
    'expired' => ['expired', null, true, 'Your checkout has expired', 'Expired', 'This checkout was not completed successfully. Your donation has not been recorded.'],
    'pending with bank action' => ['pending', 'https://example.com/bank', false, 'Your payment is not complete', 'Pending', 'Your bank authentication is not complete. Continue your existing payment below.'],
    'pending with retry' => ['pending', null, true, 'Your payment is not complete', 'Pending', 'Your payment has not been completed. You can return to the donation form.'],
    'unverified' => ['unavailable', null, false, 'Unable to verify your payment', 'Unverified', 'We have not confirmed this payment yet. Please check the status before starting another donation.'],
]);

it('denies a result to another authenticated user', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    PendingCheckout::create([
        'user_id' => $owner->id,
        'amount_in_cents' => 1000,
        'currency' => 'EUR',
        'snapshot' => [],
        'stripe_checkout_session_id' => 'cs_test_private_result',
        'status' => 'paid',
        'completed_at' => now(),
    ]);

    $this->actingAs($other)->get(route('donations.result', ['session_id' => 'cs_test_private_result']))
        ->assertNotFound();
});

it('does not present unverified payments as successful', function (string $status, string $heading) {
    $this->withoutVite();
    PendingCheckout::create([
        'amount_in_cents' => 1000,
        'currency' => 'EUR',
        'snapshot' => [],
        'stripe_checkout_session_id' => 'cs_test_unpaid_result',
        'status' => $status,
    ]);
    app(DonationDraftService::class)->rememberCheckout('cs_test_unpaid_result');
    $this->mock(StripeDonationService::class)->shouldReceive('process')->once()->andReturnNull();
    if ($status === 'failed') {
        $this->mock(StripePaymentService::class)->shouldReceive('recoveryOptions')->once()
            ->andReturn(['resumeUrl' => null, 'canRetry' => false]);
    }

    $this->get(route('donations.result', ['session_id' => 'cs_test_unpaid_result']))
        ->assertOk()->assertSee($heading)->assertDontSee('Thank you for your donation!')
        ->assertDontSee('donation-result__success', false);
})->with([
    ['processing', 'Your payment is being processed'],
    ['failed', 'Your payment was unsuccessful'],
]);

it('renders the verified donation summary and navigation', function (bool $authenticated, string $frequency) {
    $this->withoutVite();
    $user = $authenticated ? User::factory()->create() : null;

    if ($user !== null) {
        $this->actingAs($user);
    }

    PendingCheckout::create([
        'user_id' => $user?->id,
        'amount_in_cents' => 5000,
        'frequency' => $frequency,
        'currency' => 'EUR',
        'snapshot' => [],
        'stripe_checkout_session_id' => 'cs_test_summary',
        'status' => 'paid',
        'completed_at' => now(),
    ]);

    app(DonationDraftService::class)->rememberCheckout('cs_test_summary');

    $response = $this->get(route('donations.result', ['session_id' => 'cs_test_summary']))
        ->assertOk()->assertSee('Thank you for your donation!')
        ->assertSee($frequency === 'monthly' ? '€50.00 / month' : '€50.00')
        ->assertSee($frequency === 'monthly' ? 'Monthly' : 'One-time')
        ->assertDontSee('A confirmation email has been sent.');

    $response->assertSee($authenticated ? 'View my donations' : 'Learn more about our mission');
})->with([
    [false, 'one_time'],
    [true, 'one_time'],
    [false, 'monthly'],
    [true, 'monthly'],
]);

it('shows email confirmation only for a recorded send', function () {
    $this->withoutVite();
    PendingCheckout::create([
        'amount_in_cents' => 1000,
        'currency' => 'EUR',
        'snapshot' => [],
        'stripe_checkout_session_id' => 'cs_test_email_result',
        'status' => 'paid',
        'completed_at' => now(),
    ]);
    Donation::factory()->create([
        'user_id' => null,
        'stripe_checkout_session_id' => 'cs_test_email_result',
        'confirmation_sent_at' => now(),
    ]);
    app(DonationDraftService::class)->rememberCheckout('cs_test_email_result');

    $this->get(route('donations.result', ['session_id' => 'cs_test_email_result']))
        ->assertOk()->assertSee('A confirmation email has been sent.');
});

it('shows a guest result when the previous session user no longer exists', function (): void {
    $this->withoutVite();
    PendingCheckout::create([
        'amount_in_cents' => 1000,
        'currency' => 'EUR',
        'snapshot' => ['donor_email' => 'test@example.com'],
        'stripe_checkout_session_id' => 'cs_test_stale_login',
        'status' => 'paid',
        'completed_at' => now(),
    ]);

    $this->withSession([
        auth('web')->getName() => 999999,
        'donation.checkout_access.999999' => ['cs_test_stale_login'],
    ])->get(route('donations.result', ['session_id' => 'cs_test_stale_login']))
        ->assertOk()->assertViewHas('status', 'paid');
});

it('only clears the draft associated with the completed checkout', function () {
    $drafts = app(DonationDraftService::class);
    $drafts->save(['amount' => 10]);
    $drafts->rememberCheckout('cs_test_first');
    $drafts->save(['amount' => 25]);
    $drafts->rememberCheckout('cs_test_second');

    $drafts->clearCompleted('cs_test_first');
    expect($drafts->load())->toBe(['amount' => 25]);
    $drafts->clearCompleted('cs_test_second');
    expect($drafts->load())->toBe([]);
});

it('clears a paid checkout draft without requesting Stripe again', function () {
    $this->withoutVite();
    $pending = PendingCheckout::create([
        'checkout_scope' => app(DonationDraftService::class)->checkoutScope(),
        'amount_in_cents' => 1000,
        'currency' => 'EUR',
        'snapshot' => ['donor_email' => 'test@example.com'],
        'stripe_checkout_session_id' => 'cs_test_result_paid',
        'status' => 'paid',
        'completed_at' => now(),
    ]);

    $drafts = app(DonationDraftService::class);
    $drafts->save(['amount' => 10]);
    $drafts->rememberCheckout('cs_test_result_paid');
    $this->mock(StripeDonationService::class)->shouldNotReceive('process');

    $this->withCookie((string) config('session.cookie'), session()->getId())
        ->get(route('donations.result', ['session_id' => 'cs_test_result_paid']))
        ->assertOk()->assertViewHas('status', 'paid')->assertSessionMissing('donation.draft.guest');

    expect($pending->refresh()->checkout_scope)->toBeNull();
});

it('retains the draft when the payment is still pending', function () {
    $this->withoutVite();
    PendingCheckout::create([
        'amount_in_cents' => 1000,
        'currency' => 'EUR',
        'snapshot' => ['donor_email' => 'test@example.com'],
        'stripe_checkout_session_id' => 'cs_test_result_pending',
    ]);

    $drafts = app(DonationDraftService::class);
    $drafts->save(['amount' => 10]);
    $drafts->rememberCheckout('cs_test_result_pending');
    $this->mock(StripeDonationService::class)->shouldReceive('process')->once()->with('cs_test_result_pending')->andReturnNull();

    $this->mock(StripePaymentService::class)->shouldReceive('recoveryOptions')->once()->andReturn(['resumeUrl' => null, 'canRetry' => true]);

    $this->get(route('donations.result', ['session_id' => 'cs_test_result_pending']))
        ->assertOk()->assertViewHas('status', 'pending')->assertSessionHas('donation.draft.guest.amount', 10);
});

it('attempts verified invoice recovery for a monthly result', function () {
    $this->withoutVite();
    $pending = PendingCheckout::create([
        'amount_in_cents' => 500,
        'frequency' => 'monthly',
        'currency' => 'EUR',
        'snapshot' => ['donor_email' => 'test@example.com'],
        'stripe_checkout_session_id' => 'cs_test_monthly_result',
        'status' => 'processing',
    ]);

    app(DonationDraftService::class)->rememberCheckout('cs_test_monthly_result');
    $this->mock(StripeRecurringDonationService::class)
        ->shouldReceive('processCheckoutSession')->once()
        ->with('cs_test_monthly_result', true)
        ->andReturnUsing(function () use ($pending) {
            $pending->update(['status' => 'paid', 'completed_at' => now()]);

            return new RecurringDonation;
        });

    $this->get(route('donations.result', ['session_id' => 'cs_test_monthly_result']))
        ->assertOk()->assertViewHas('status', 'paid');
});

it('offers the original bank authentication instead of starting another payment', function () {
    $this->withoutVite();
    $pending = PendingCheckout::create([
        'amount_in_cents' => 2500,
        'currency' => 'EUR',
        'snapshot' => ['donor_email' => 'test@example.com'],
        'stripe_checkout_session_id' => 'cs_test_recovery',
        'status' => 'pending',
    ]);
    app(DonationDraftService::class)->rememberCheckout('cs_test_recovery');
    $this->mock(StripeDonationService::class)->shouldReceive('process')->once()->with('cs_test_recovery')->andReturnNull();
    $stripe = $this->partialMock(StripePaymentService::class);
    $stripe->shouldReceive('retrieve')->once()->with('cs_test_recovery')->andReturn(Session::constructFrom([
        'id' => 'cs_test_recovery',
        'mode' => 'payment',
        'amount_total' => 2500,
        'currency' => 'eur',
        'status' => 'open',
        'payment_status' => 'unpaid',
        'metadata' => ['flow' => 'waterdefender_donation_v1', 'pending_checkout_id' => $pending->id],
        'payment_intent' => [
            'object' => 'payment_intent',
            'status' => 'requires_action',
            'next_action' => ['type' => 'redirect_to_url', 'redirect_to_url' => ['url' => 'https://example.com/bank']],
        ],
    ]));

    $this->get(route('donations.result', ['session_id' => 'cs_test_recovery']))
        ->assertOk()->assertViewHas('resumeUrl', 'https://example.com/bank')
        ->assertViewHas('canRetry', false)->assertSee('Continue payment');
    expect($pending->refresh()->status)->toBe('pending');
});
