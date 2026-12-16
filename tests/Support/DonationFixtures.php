<?php

use App\Models\PendingCheckout;
use App\Models\RecurringDonation;
use App\Models\User;
use App\Services\Donations\DonationDraftService;
use Stripe\Checkout\Session;
use Tests\Support\StripeCheckoutFixtures;

function reuseTestSession(PendingCheckout $pending, string $status = 'open', string $paymentStatus = 'unpaid', ?string $intentStatus = null): Session
{
    return StripeCheckoutFixtures::createStripeCheckoutSession([
        'id' => $pending->stripe_checkout_session_id ?? 'cs_test_'.$pending->id,
        'amount_total' => $pending->amount_in_cents,
        'customer_email' => $pending->snapshot['donor_email'],
        'client_secret' => 'test_client_secret',
        'status' => $status,
        'payment_status' => $paymentStatus,
        'metadata' => [
            'flow' => 'waterdefender_donation_v1',
            'pending_checkout_id' => $pending->id,
            'donor_type' => 'guest',
            'create_account' => $pending->create_account ? 'true' : 'false',
        ],
        'payment_intent' => $intentStatus === null ? null : [
            'id' => 'pi_test_'.$pending->id,
            'object' => 'payment_intent',
            'status' => $intentStatus,
        ],
    ]);
}

function reuseTestPending(): PendingCheckout
{
    return PendingCheckout::create([
        'checkout_scope' => app(DonationDraftService::class)->checkoutScope(),
        'amount_in_cents' => 1000,
        'currency' => 'EUR',
        'snapshot' => ['donor_email' => 'donor@example.com'],
        'stripe_checkout_session_id' => 'cs_test_existing',
        'status' => 'pending',
    ]);
}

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
    return StripeCheckoutFixtures::createStripeCheckoutSession([
        'id' => $checkout->stripe_checkout_session_id,
        'amount_total' => 1000,
        'status' => $status,
        'payment_status' => $paymentStatus,
        'metadata' => ['flow' => 'waterdefender_donation_v1', 'pending_checkout_id' => $checkout->id],
        'payment_intent' => $intentStatus === null ? null : ['id' => 'pi_test_cleanup', 'object' => 'payment_intent', 'status' => $intentStatus],
    ]);
}

function guestPaidSession(PendingCheckout $checkout): Session
{
    return StripeCheckoutFixtures::createStripeCheckoutSession([
        'id' => $checkout->stripe_checkout_session_id,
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

function createOverviewSubscription(User $user, string $amount, string $status = 'active', bool $paused = false): RecurringDonation
{
    return $user->recurringDonations()->create([
        'amount' => $amount,
        'status' => $status,
        'paused_at' => $paused ? now() : null,
        'stripe_subscription_id' => 'sub_'.fake()->unique()->uuid(),
    ]);
}

function createIncompleteOverviewCheckout(User $user): array
{
    $donation = $user->recurringDonations()->create(['amount' => '15.00', 'status' => 'incomplete']);
    $checkout = PendingCheckout::create([
        'user_id' => $user->id,
        'recurring_donation_id' => $donation->id,
        'checkout_scope' => 'test-scope-'.$donation->id,
        'amount_in_cents' => 1500,
        'currency' => 'EUR',
        'frequency' => 'monthly',
        'snapshot' => ['donor_email' => $user->email, 'donor_first_name' => 'Test', 'donor_last_name' => 'Donor', 'donor_country' => 'NL'],
        'monthly_consented_at' => now(),
        'monthly_consent_version' => 'sepa-monthly-v1',
        'stripe_checkout_session_id' => 'cs_test_'.$donation->id,
        'status' => 'pending',
    ]);

    return [$donation, $checkout];
}
