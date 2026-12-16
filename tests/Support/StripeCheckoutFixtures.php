<?php

namespace Tests\Support;

use Stripe\Checkout\Session;

class StripeCheckoutFixtures
{
    /** @param array<string, mixed> $attributes */
    public static function createStripeCheckoutSession(array $attributes): Session
    {
        return Session::constructFrom($attributes + [
            'object' => 'checkout.session',
            'mode' => 'payment',
            'currency' => 'eur',
        ]);
    }
}
