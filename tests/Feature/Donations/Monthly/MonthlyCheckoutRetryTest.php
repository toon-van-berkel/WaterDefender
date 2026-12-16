<?php

use App\Livewire\Pages\Donate\DonationsOverview;
use App\Models\User;
use App\Services\Stripe\StripePaymentService;
use App\Services\StripeRecurringDonationService;
use Livewire\Livewire;
use Stripe\Checkout\Session;

it('keeps a single unconditional root while retry authorization changes', function (): void {
    $user = User::factory()->create();
    [$donation] = createIncompleteOverviewCheckout($user);

    $page = Livewire::actingAs($user)->test(DonationsOverview::class, ['retryDonation' => $donation->id]);

    foreach ([true, false, true] as $consent) {
        $page->set('retryConsent', $consent)->assertOk()->assertSet('retryConsent', $consent);
        expect(trim($page->effects['html']))->toMatch('/^<div\s+wire:id=/');
        $page->assertSeeHtml('wire:model.live="retryConsent"');
    }
});

it('requires direct debit consent before starting a payment details setup', function (): void {
    $user = User::factory()->create();
    $donation = createOverviewSubscription($user, '15.00');

    $this->mock(StripeRecurringDonationService::class)->shouldNotReceive('createPaymentDetailsSetup');

    Livewire::actingAs($user)
        ->test(DonationsOverview::class)
        ->call('updatePaymentDetails', $donation->id)
        ->call('startPaymentDetails')
        ->assertHasErrors(['paymentDetailsConsent' => 'accepted']);
});

it('requires and forwards the account holder billing name for SEPA setup', function (): void {
    $user = User::factory()->create();
    $donation = createOverviewSubscription($user, '15.00');
    $this->mock(StripeRecurringDonationService::class)->shouldReceive('createPaymentDetailsSetup')->once()
        ->withArgs(fn (User $owner, int $id) => $owner->is($user) && $id === $donation->id)
        ->andReturn(Session::constructFrom(['id' => 'cs_setup_test', 'client_secret' => 'setup_secret']));

    Livewire::actingAs($user)->test(DonationsOverview::class)
        ->call('updatePaymentDetails', $donation->id)
        ->assertSeeHtml('for="paymentFirstName"')
        ->set('paymentDetailsConsent', true)
        ->set('paymentFirstName', '   ')
        ->call('startPaymentDetails')
        ->assertHasErrors(['paymentFirstName' => 'required'])
        ->set('paymentFirstName', 'Actual')->set('paymentLastName', 'Account Holder')
        ->call('startPaymentDetails')
        ->assertHasNoErrors()
        ->assertReturned([
            'clientSecret' => 'setup_secret',
            'name' => 'Actual Account Holder',
            'email' => $user->email,
            'country' => $user->country ? strtoupper($user->country) : null,
        ]);
});

it('requires both names before resuming a legacy monthly checkout', function (): void {
    $user = User::factory()->create();
    [$donation, $checkout] = createIncompleteOverviewCheckout($user);
    $checkout->update(['snapshot' => ['donor_email' => $user->email, 'donor_country' => 'NL']]);
    $this->mock(StripePaymentService::class)->shouldNotReceive('retrieve');

    Livewire::actingAs($user)->test(DonationsOverview::class, ['retryDonation' => $donation->id])
        ->assertSeeHtml('for="paymentFirstName"')
        ->set('paymentFirstName', '')->set('paymentLastName', '')
        ->set('retryConsent', true)
        ->call('donate')
        ->assertHasErrors(['paymentFirstName' => 'required', 'paymentLastName' => 'required']);
});

it('offers retry for an incomplete checkout and resumes the same session', function (bool $hasName): void {
    $user = User::factory()->create();
    [$donation, $checkout] = createIncompleteOverviewCheckout($user);
    if (! $hasName) {
        $checkout->update(['snapshot' => ['donor_email' => $user->email, 'donor_country' => 'NL']]);
    }
    $session = Session::constructFrom([
        'id' => $checkout->stripe_checkout_session_id,
        'mode' => 'subscription',
        'status' => 'open',
        'payment_status' => 'unpaid',
        'amount_total' => 1500,
        'currency' => 'eur',
        'customer_email' => $user->email,
        'client_secret' => 'test_secret',
        'payment_intent' => null,
        'metadata' => [
            'flow' => 'waterdefender_donation_v1',
            'pending_checkout_id' => $checkout->id,
            'recurring_donation_id' => (string) $donation->id,
            'donor_type' => 'authenticated',
            'user_id' => (string) $user->id,
            'create_account' => 'false',
        ],
    ]);
    $this->mock(StripePaymentService::class)->shouldReceive('retrieve')->once()
        ->with($checkout->stripe_checkout_session_id)->andReturn($session);

    Livewire::actingAs($user)->test(DonationsOverview::class)
        ->assertSeeHtml('wire:click="retryDonation('.$donation->id.')"')
        ->call('retryDonation', $donation->id)
        ->assertRedirect(route('dashboard.donations.retry', ['retryDonation' => $donation->id]));

    Livewire::actingAs($user)->test(DonationsOverview::class, ['retryDonation' => $donation->id])
        ->assertSee('Complete your donation')
        ->assertSee('€15.00')
        ->set('retryConsent', true)
        ->set('paymentFirstName', 'Test')->set('paymentLastName', 'Donor')
        ->call('donate')
        ->assertReturned([
            'clientSecret' => 'test_secret',
            'name' => 'Test Donor',
            'email' => $user->email,
            'country' => 'NL',
        ]);

    $this->assertDatabaseCount('pending_checkouts', 1);
    $this->assertDatabaseCount('recurring_donations', 1);
})->with([
    'with donor name' => true,
    'without donor name' => false,
]);

it('requires authorisation for older retries without recorded consent', function (): void {
    $user = User::factory()->create();
    [$donation, $checkout] = createIncompleteOverviewCheckout($user);
    $checkout->update(['monthly_consented_at' => null, 'monthly_consent_version' => null]);
    $this->mock(StripePaymentService::class)->shouldNotReceive('retrieve');

    Livewire::actingAs($user)->test(DonationsOverview::class, ['retryDonation' => $donation->id])
        ->assertSee('SEPA Direct Debit authorisation')
        ->assertSee('SEPA Direct Debit mandate and terms')
        ->assertSeeHtml('wire:model.live="retryConsent"')
        ->call('donate')
        ->assertReturned(null)
        ->assertSee('Authorise the monthly direct debit before retrying.');
});

it('marks an expired checkout historical without creating another subscription', function (): void {
    $user = User::factory()->create();
    [$donation, $checkout] = createIncompleteOverviewCheckout($user);
    $session = Session::constructFrom([
        'id' => $checkout->stripe_checkout_session_id,
        'mode' => 'subscription',
        'status' => 'expired',
        'payment_status' => 'unpaid',
        'amount_total' => 1500,
        'currency' => 'eur',
        'customer_email' => $user->email,
        'client_secret' => null,
        'payment_intent' => null,
        'metadata' => [
            'flow' => 'waterdefender_donation_v1',
            'pending_checkout_id' => $checkout->id,
            'recurring_donation_id' => (string) $donation->id,
            'donor_type' => 'authenticated',
            'user_id' => (string) $user->id,
            'create_account' => 'false',
        ],
    ]);
    $this->mock(StripePaymentService::class)->shouldReceive('retrieve')->once()->andReturn($session);

    Livewire::actingAs($user)->test(DonationsOverview::class, ['retryDonation' => $donation->id])
        ->set('retryConsent', true)
        ->call('donate')
        ->assertReturned(null)
        ->assertSee('This checkout has ended or is being processed');

    expect($donation->refresh()->status)->toBe('incomplete_expired')
        ->and($checkout->refresh()->status)->toBe('expired');
    $this->assertDatabaseCount('pending_checkouts', 1);
});

it('rejects retrying another donor or a completed checkout', function (): void {
    $user = User::factory()->create();
    [$donation, $checkout] = createIncompleteOverviewCheckout($user);
    Livewire::actingAs(User::factory()->create())->test(DonationsOverview::class)
        ->call('retryDonation', $donation->id)->assertNotFound();

    $checkout->update(['status' => 'processing']);
    Livewire::actingAs($user)->test(DonationsOverview::class)
        ->assertDontSeeHtml('wire:click="retryDonation('.$donation->id.')"')
        ->call('retryDonation', $donation->id)->assertNotFound();
});
