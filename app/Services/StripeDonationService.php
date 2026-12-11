<?php

namespace App\Services;

use App\Models\Donation;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Stripe\Checkout\Session;
use Stripe\PaymentIntent;
use Stripe\PaymentMethod;
use Stripe\StripeClient;

class StripeDonationService
{
    public function process(string $sessionId): ?Donation
    {
        $stripe = new StripeClient(config('services.stripe.secret'));

        $session = $stripe->checkout->sessions->retrieve($sessionId, [
            'expand' => ['payment_intent.payment_method'],
        ]);

        $metadata = $session->metadata->toArray();

        if (
            ($metadata['flow'] ?? null) !== 'waterdefender_donation_v1'
            || $session->payment_status !== 'paid'
            || $session->status !== 'complete'
        ) {
            return null;
        }

        $intent = $session->payment_intent;

        // Expanded Stripe resources may still be returned as string IDs.
        if (! $intent instanceof PaymentIntent) {
            throw new RuntimeException('Missing expanded Stripe PaymentIntent.');
        }

        $paymentMethod = $intent->payment_method;

        if (! $paymentMethod instanceof PaymentMethod) {
            throw new RuntimeException('Missing expanded Stripe PaymentMethod.');
        }

        if (
            $session->mode !== 'payment'
            || $session->currency !== 'eur'
            || ! is_int($session->amount_total)
            || $session->amount_total <= 0
            || $intent->status !== 'succeeded'
            || $intent->amount_received !== $session->amount_total
            || $paymentMethod->type !== 'ideal'
        ) {
            throw new RuntimeException('Unexpected Stripe payment data.');
        }

        $donorName = trim((string) (
            $paymentMethod->billing_details->name
            ?? $session->customer_details->name
            ?? ''
        ));

        $donation = DB::transaction(function () use ($session, $intent, $donorName) {
            $existing = Donation::withTrashed()
                ->where('stripe_checkout_session_id', $session->id)
                ->first();

            if ($existing !== null) {
                return $existing;
            }

            $user = $this->resolveDonor($session, $donorName);

            return Donation::withTrashed()->firstOrCreate(
                [
                    'stripe_checkout_session_id' => $session->id,
                ],
                [
                    'user_id' => $user?->id,
                    'amount' => sprintf(
                        '%d.%02d',
                        intdiv($session->amount_total, 100),
                        $session->amount_total % 100,
                    ),
                    'type' => 'one_time',
                    'payment_method' => 'ideal',
                    'stripe_payment_intent_id' => $intent->id,
                ],
            );
        }, 3);

        if (! $donation->trashed()) {
            $email = $session->customer_email;

            if (is_string($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $notifications = app(DonationNotificationService::class);

                $notifications->sendConfirmation(
                    $donation,
                    $email,
                    $donorName,
                );

                if (
                    ($metadata['donor_type'] ?? null) === 'guest'
                    && ($metadata['create_account'] ?? null) === 'true'
                ) {
                    $notifications->sendActivation($donation, $email);
                }
            }
        }

        return $donation;
    }

    private function resolveDonor(Session $session, string $donorName): ?User
    {
        $metadata = $session->metadata->toArray();

        $donorType = $metadata['donor_type'] ?? null;

        if ($donorType === 'authenticated') {
            $userId = $metadata['user_id'] ?? null;

            if (! is_string($userId) || ! ctype_digit($userId)) {
                throw new RuntimeException('Invalid authenticated donor ID.');
            }

            return User::query()
                ->whereKey($userId)
                ->where('is_guest', false)
                ->whereNull('deleted_at')
                ->first();
        }

        if ($donorType !== 'guest') {
            throw new RuntimeException('Unknown donor type.');
        }

        $email = $session->customer_email;

        if (! is_string($email) || $email === '') {
            throw new RuntimeException('Missing donor email.');
        }

        $user = app(GuestUserService::class)->findOrCreate(
            $email,
            $donorName,
            '',
        );

        // An email supplied during guest checkout does not prove
        // ownership of an existing registered account.
        if (! $user->is_guest || $user->getAttribute('deleted_at') !== null) {
            return null;
        }

        return $user;
    }
}
