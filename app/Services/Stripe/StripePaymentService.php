<?php

namespace App\Services\Stripe;

use App\Models\PendingCheckout;
use RuntimeException;
use Stripe\Checkout\Session;
use Stripe\PaymentIntent;
use Stripe\PaymentMethod;
use Stripe\StripeClient;

class StripePaymentService
{
    public static function resourceId(mixed $resource): ?string
    {
        if (is_string($resource)) {
            return $resource;
        }

        return is_object($resource) && is_string($resource->id ?? null) ? $resource->id : null;
    }

    public function retrieve(string $sessionId): Session
    {
        $stripe = $this->client();

        return $stripe->checkout->sessions->retrieve($sessionId, [
            'expand' => ['payment_intent.payment_method', 'subscription', 'customer'],
        ]);
    }

    public function client(): StripeClient
    {
        $secret = config('services.stripe.secret');

        if (! is_string($secret) || $secret === '') {
            throw new RuntimeException('Stripe is not configured.');
        }

        return new StripeClient($secret);
    }

    /** @return array{resumeUrl: ?string, canRetry: bool} */
    public function recoveryOptions(PendingCheckout $checkout, string $sessionId): array
    {
        $session = $this->retrieve($sessionId);
        $metadata = $session->metadata->toArray();

        if ($checkout->stripe_checkout_session_id !== $session->id
            || ($metadata['flow'] ?? null) !== 'waterdefender_donation_v1'
            || ($metadata['pending_checkout_id'] ?? null) !== $checkout->id
            || $session->mode !== ($checkout->frequency === 'monthly' ? 'subscription' : 'payment')
            || $session->amount_total !== $checkout->amount_in_cents
            || strtoupper((string) $session->currency) !== $checkout->currency) {
            throw new RuntimeException('Pending checkout does not match the Stripe session.');
        }

        $resumeUrl = null;
        $canRetry = false;

        if ($checkout->frequency === 'monthly') {
            return ['resumeUrl' => null, 'canRetry' => false];
        }
        $intent = $session->payment_intent;
        $intentStatus = $intent instanceof PaymentIntent ? $intent->status : null;
        $retryable = $intent === null || in_array($intentStatus, ['requires_payment_method', 'canceled'], true);

        if ($session->payment_status === 'unpaid') {
            if ($session->status === 'open' && $intent instanceof PaymentIntent && $intentStatus === 'requires_action') {
                // Resume the original bank authentication; never confirm a second payment.
                $action = $intent->toArray()['next_action'] ?? null;
                $url = is_array($action) && ($action['type'] ?? null) === 'redirect_to_url'
                    ? ($action['redirect_to_url']['url'] ?? null)
                    : null;

                if (is_string($url) && filter_var($url, FILTER_VALIDATE_URL) && parse_url($url, PHP_URL_SCHEME) === 'https') {
                    $resumeUrl = $url;
                }
            } else {
                $canRetry = ($session->status === 'open' && ($intent === null || in_array($intentStatus, ['requires_payment_method', 'requires_confirmation'], true)))
                    || ($session->status === 'expired' && $retryable)
                    || ($session->status === 'complete' && $intent instanceof PaymentIntent && $retryable);
            }
        }

        return ['resumeUrl' => $resumeUrl, 'canRetry' => $canRetry];
    }

    /** @return array{session: Session, intent: PaymentIntent, amountInCents: int, donorName: string}|null */
    public function verifyPaid(Session $session): ?array
    {
        if (
            ($session->metadata->toArray()['flow'] ?? null) !== 'waterdefender_donation_v1'
            || $session->payment_status !== 'paid'
            || $session->status !== 'complete'
        ) {
            return null;
        }

        $intent = $session->payment_intent;

        if (! $intent instanceof PaymentIntent) {
            throw new RuntimeException('Missing expanded Stripe PaymentIntent.');
        }

        $paymentMethod = $intent->payment_method;

        if (! $paymentMethod instanceof PaymentMethod) {
            throw new RuntimeException('Missing expanded Stripe PaymentMethod.');
        }

        $amount = $session->amount_total;

        if (
            $session->mode !== 'payment'
            || $session->currency !== 'eur'
            || ! is_int($amount)
            || $amount <= 0
            || $intent->currency !== 'eur'
            || $intent->status !== 'succeeded'
            || $intent->amount_received !== $amount
            || $paymentMethod->type !== 'ideal'
        ) {
            throw new RuntimeException('Unexpected Stripe payment data.');
        }

        return [
            'session' => $session,
            'intent' => $intent,
            'amountInCents' => $amount,
            'donorName' => trim((string) (
                $paymentMethod->billing_details->name
                ?? $session->customer_details->name
                ?? ''
            )),
        ];
    }
}
