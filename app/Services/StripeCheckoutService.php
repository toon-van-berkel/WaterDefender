<?php

namespace App\Services;

use App\Models\RecurringDonation;
use App\Models\User;
use App\Services\Stripe\StripePaymentService;
use InvalidArgumentException;
use RuntimeException;
use Stripe\Checkout\Session;

class StripeCheckoutService
{
    public const MINIMUM_AMOUNT = 100;

    public const MAXIMUM_AMOUNT = 99999999;

    public const DONATION_METHOD = 'ideal';

    public const SETUP_METHOD = 'sepa_debit';

    public function __construct(private StripePaymentService $payments) {}

    public function create(
        string $email,
        int $amountInCents,
        bool $createAccount = false,
        ?User $user = null,
        ?string $pendingCheckoutId = null,
        string $frequency = 'one_time',
        ?RecurringDonation $recurringDonation = null,
    ): Session {
        if ($amountInCents < self::MINIMUM_AMOUNT) {
            throw new InvalidArgumentException('The minimum donation amount is €1.00.');
        }

        $recurring = $frequency === 'monthly';
        $productId = config('services.stripe.monthly_donation_product_id');
        if ($recurring && (! is_string($productId) || $productId === '')) {
            throw new RuntimeException('The monthly donation product is not configured.');
        }

        $metadata = [
            'flow' => 'waterdefender_donation_v1',
            'type' => $recurring ? 'monthly' : 'one_time',
            'donor_type' => $user === null ? 'guest' : 'authenticated',
            'create_account' => $user === null && $createAccount ? 'true' : 'false',
        ];

        // Only authenticated donations are linked to an existing user.
        if ($user !== null) {
            $metadata['user_id'] = (string) $user->id;
        }

        if ($pendingCheckoutId !== null) {
            $metadata['pending_checkout_id'] = $pendingCheckoutId;
        }
        if ($recurringDonation !== null) {
            $metadata['recurring_donation_id'] = (string) $recurringDonation->id;
        }

        $parameters = [
            'mode' => $recurring ? 'subscription' : 'payment',
            'ui_mode' => 'elements',
            'allowed_payment_method_types' => [self::DONATION_METHOD],
            'adaptive_pricing' => ['enabled' => false],
            ...($recurringDonation?->stripe_customer_id !== null
                ? ['customer' => $recurringDonation->stripe_customer_id]
                : ['customer_email' => $email]),
            'line_items' => [
                [
                    'price_data' => [
                        'currency' => 'eur',
                        'unit_amount' => $amountInCents,
                        ...($recurring
                            ? ['product' => $productId]
                            : ['product_data' => ['name' => 'WaterDefender Donation']]),
                        ...($recurring ? ['recurring' => ['interval' => 'month']] : []),
                    ],
                    'quantity' => 1,
                ],
            ],
            'metadata' => $metadata,
            'return_url' => route('donations.result').'?session_id={CHECKOUT_SESSION_ID}',
        ];

        if ($recurring && $recurringDonation !== null) {
            $parameters['subscription_data'] = [
                'metadata' => [
                    'flow' => 'waterdefender_donation_v1',
                    'recurring_donation_id' => (string) $recurringDonation->id,
                    ...($pendingCheckoutId === null ? [] : ['pending_checkout_id' => $pendingCheckoutId]),
                ],
                'billing_mode' => ['type' => 'flexible'],
            ];
        }

        return $this->payments->client()->checkout->sessions->create(
            $parameters,
            $pendingCheckoutId === null ? [] : ['idempotency_key' => 'donation-checkout:'.$pendingCheckoutId],
        );
    }

    public function expire(string $sessionId): void
    {
        $this->payments->client()->checkout->sessions->expire($sessionId, []);
    }

    public function createPaymentDetailsSetup(RecurringDonation $recurring): Session
    {
        return $this->payments->client()->checkout->sessions->create([
            'mode' => 'setup',
            'ui_mode' => 'elements',
            'currency' => 'eur',
            'allowed_payment_method_types' => [self::SETUP_METHOD],
            'customer' => $recurring->stripe_customer_id,
            'metadata' => [
                'flow' => 'waterdefender_donation_v1',
                'type' => 'payment_details_setup',
                'recurring_donation_id' => (string) $recurring->id,
                'consent_version' => 'sepa-payment-details-v1',
                'consented_at' => (string) now()->timestamp,
            ],
            'return_url' => route('dashboard.donations').'?payment_setup={CHECKOUT_SESSION_ID}',
        ]);
    }
}
