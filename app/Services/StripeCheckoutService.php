<?php

namespace App\Services;

use App\Models\User;
use InvalidArgumentException;
use RuntimeException;
use Stripe\Checkout\Session;
use Stripe\StripeClient;

class StripeCheckoutService
{
    public const MINIMUM_AMOUNT = 100;

    public function create(
        string $email,
        int $amountInCents,
        bool $createAccount = false,
        ?User $user = null,
    ): Session {
        if ($amountInCents < self::MINIMUM_AMOUNT) {
            throw new InvalidArgumentException(
                'The minimum donation amount is €1.00.'
            );
        }

        $secret = config('services.stripe.secret');

        if (! is_string($secret) || $secret === '') {
            throw new RuntimeException('Stripe is not configured.');
        }

        $stripe = new StripeClient($secret);

        $metadata = [
            'flow' => 'waterdefender_donation_v1',
            'type' => 'one_time',
            'donor_type' => $user === null ? 'guest' : 'authenticated',
            'create_account' => $user === null && $createAccount
                ? 'true'
                : 'false',
        ];

        // Only authenticated donations are linked to an existing user.
        // Guest accounts are resolved after successful payment.
        if ($user !== null) {
            $metadata['user_id'] = (string) $user->id;
        }

        return $stripe->checkout->sessions->create([
            'mode' => 'payment',
            'ui_mode' => 'elements',
            'allowed_payment_method_types' => ['ideal'],

            'adaptive_pricing' => [
                'enabled' => false,
            ],

            'customer_email' => $user->email ?? $email,

            'line_items' => [
                [
                    'price_data' => [
                        'currency' => 'eur',
                        'unit_amount' => $amountInCents,
                        'product_data' => [
                            'name' => 'WaterDefender Donation',
                        ],
                    ],
                    'quantity' => 1,
                ],
            ],

            'metadata' => $metadata,
            'return_url' => route('home'),
        ]);
    }
}
