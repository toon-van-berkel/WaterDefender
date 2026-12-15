<?php

namespace App\Services\Stripe;

use App\Models\PendingCheckout;
use App\Models\RecurringDonation;
use Illuminate\Support\Str;
use RuntimeException;
use Stripe\Checkout\Session;
use Stripe\PaymentIntent;

class StripeCheckoutStatusService
{
    public function sync(Session $session): void
    {
        $metadata = $session->metadata->toArray();
        $id = $metadata['pending_checkout_id'] ?? null;

        if (($metadata['flow'] ?? null) !== 'waterdefender_donation_v1' || $id === null) {
            return;
        }

        if (! is_string($id) || ! Str::isUuid($id)) {
            throw new RuntimeException('Invalid pending checkout ID.');
        }

        $pending = PendingCheckout::query()->findOrFail($id);

        if (
            $pending->stripe_checkout_session_id !== $session->id
            || $pending->amount_in_cents !== $session->amount_total
            || $pending->currency !== strtoupper((string) $session->currency)
            || $session->mode !== ($pending->frequency === 'monthly' ? 'subscription' : 'payment')
        ) {
            throw new RuntimeException('Pending checkout does not match the Stripe session.');
        }

        $status = $this->unpaidStatus($session);

        if ($status === null) {
            return;
        }

        // Delayed or repeated webhooks must never downgrade a recorded payment.
        PendingCheckout::query()->whereKey($pending->id)
            ->whereNull('completed_at')
            ->whereIn('status', ['pending', 'processing'])
            ->update(['status' => $status]);

        if ($pending->frequency === 'monthly' && in_array($status, ['expired', 'failed'], true)) {
            RecurringDonation::query()
                ->whereKey($pending->recurring_donation_id)
                ->whereNull('stripe_subscription_id')
                ->update(['status' => 'incomplete_expired']);
        }
    }

    public function unpaidStatus(Session $session): ?string
    {
        if ($session->payment_status !== 'unpaid') {
            return null;
        }

        $intent = $session->payment_intent;

        if ($session->mode === 'subscription') {
            return match ($session->status) {
                'expired' => 'expired',
                'complete' => 'processing',
                default => null,
            };
        }

        return match ($session->status) {
            'expired' => $intent === null || ($intent instanceof PaymentIntent
                && in_array($intent->status, ['requires_payment_method', 'canceled'], true))
                ? 'expired'
                : 'processing',
            'complete' => $intent instanceof PaymentIntent
                && in_array($intent->status, ['requires_payment_method', 'canceled'], true)
                ? 'failed'
                : 'processing',
            default => null,
        };
    }
}
