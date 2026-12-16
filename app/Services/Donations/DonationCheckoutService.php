<?php

namespace App\Services\Donations;

use App\Exceptions\DonationCheckoutBlocked;
use App\Models\PendingCheckout;
use App\Models\RecurringDonation;
use App\Models\User;
use App\Services\Stripe\StripeCheckoutStatusService;
use App\Services\Stripe\StripePaymentService;
use App\Services\StripeCheckoutService;
use Illuminate\Support\Facades\Cache;
use InvalidArgumentException;
use Stripe\Checkout\Session;
use Stripe\PaymentIntent;

class DonationCheckoutService
{
    public function __construct(
        private StripeCheckoutService $stripe,
        private StripePaymentService $payments,
        private StripeCheckoutStatusService $statuses,
        private DonationDraftService $drafts,
    ) {}

    public function resumeMonthly(RecurringDonation $donation, User $user, bool $consent = false): Session
    {
        $pending = PendingCheckout::query()
            ->where('user_id', $user->id)
            ->where('recurring_donation_id', $donation->id)
            ->where('frequency', 'monthly')
            ->latest('created_at')
            ->firstOrFail();

        if ($pending->checkout_scope === null) {
            throw new DonationCheckoutBlocked('This checkout can no longer be resumed.');
        }

        return Cache::lock('donation-checkout:'.$pending->checkout_scope, 600)->block(5, function () use ($pending, $donation, $user, $consent): Session {
            $pending->refresh();
            $donation->refresh();

            if ($donation->user_id !== $user->id || $donation->status !== 'incomplete' || $pending->completed_at !== null
                || $pending->status !== 'pending' || $pending->checkout_scope === null) {
                throw new DonationCheckoutBlocked('This checkout can no longer be resumed.');
            }

            if ($pending->monthly_consented_at === null && ! $consent) {
                throw new DonationCheckoutBlocked('Authorise the monthly direct debit before retrying.');
            }

            $session = $this->resolveSession($pending, $user);

            if (! $this->isOpen($session) || $session->client_secret === null) {
                $this->statuses->sync($session);

                throw new DonationCheckoutBlocked('This checkout has ended or is being processed. Please check your donation status before starting another.');
            }

            if ($pending->monthly_consented_at === null) {
                $pending->update(['monthly_consented_at' => now(), 'monthly_consent_version' => 'sepa-monthly-v1']);
            }

            return $session;
        });
    }

    /** @param array<string, string|null> $snapshot */
    public function start(array $snapshot, int $amountInCents, bool $createAccount, ?User $user, string $frequency = 'one_time', bool $monthlyConsent = false): Session
    {
        if (! in_array($frequency, ['one_time', 'monthly'], true)) {
            throw new InvalidArgumentException('Invalid donation frequency.');
        }

        if ($frequency === 'monthly' && ! $monthlyConsent) {
            throw new InvalidArgumentException('Monthly direct debit authorisation is required.');
        }
        $snapshot = array_map(static function (?string $value): ?string {
            $value = trim((string) $value);

            return $value === '' ? null : $value;
        }, $snapshot);

        $email = $user->email ?? $snapshot['donor_email'] ?? null;

        if (! is_string($email) || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Invalid donor email.');
        }

        if ($amountInCents < StripeCheckoutService::MINIMUM_AMOUNT) {
            throw new InvalidArgumentException('Invalid donation amount.');
        }

        $snapshot['donor_email'] = $email;
        ksort($snapshot);
        $createAccount = $user === null && $createAccount;
        $scope = $this->drafts->checkoutScope();

        // The database slot survives request failures; the lock serializes Stripe calls.
        return Cache::lock('donation-checkout:'.$scope, 600)->block(5, function () use ($scope, $snapshot, $amountInCents, $createAccount, $user, $frequency): Session {
            $attributes = [
                'user_id' => $user?->id,
                'amount_in_cents' => $amountInCents,
                'currency' => 'EUR',
                'frequency' => $frequency,
                'create_account' => $createAccount,
                'snapshot' => $snapshot,
                'status' => 'pending',
                'monthly_consented_at' => $frequency === 'monthly' ? now() : null,
                'monthly_consent_version' => $frequency === 'monthly' ? 'sepa-monthly-v1' : null,
            ];

            $pending = PendingCheckout::query()->firstOrCreate(['checkout_scope' => $scope], $attributes);
            $storedSnapshot = $pending->snapshot;
            ksort($storedSnapshot);

            $unchanged = $pending->amount_in_cents === $amountInCents
                && $pending->currency === 'EUR'
                && $pending->frequency === $frequency
                && $pending->create_account === $createAccount
                && $storedSnapshot === $snapshot;

            if ($pending->user_id !== $user?->id) {
                throw new DonationCheckoutBlocked('Unable to verify the existing checkout.');
            }

            if ($pending->completed_at !== null || $pending->status === 'paid') {
                throw new DonationCheckoutBlocked('Please check your previous payment.', $pending->stripe_checkout_session_id);
            }

            if ($unchanged && $frequency === 'monthly' && $pending->monthly_consented_at === null) {
                $pending->update(['monthly_consented_at' => now(), 'monthly_consent_version' => 'sepa-monthly-v1']);
            }

            if ($pending->frequency === $frequency && $frequency === 'monthly') {
                $this->prepareRecurringDonation($pending, $user, $amountInCents);
                $pending->refresh();
            }

            $session = $this->resolveSession($pending, $user);

            if ($this->isOpen($session) && $unchanged) {
                if ($session->client_secret === null) {
                    throw new DonationCheckoutBlocked('Unable to initialize the existing checkout.');
                }

                return $session;
            }

            if ($this->isOpen($session)) {
                // Do not create a replacement until Stripe has closed the old session.
                $this->stripe->expire($session->id);
                $session = $this->payments->retrieve($session->id);
                $this->assertMatches($pending, $session);
            }

            if (! $this->canReplace($session)) {
                throw new DonationCheckoutBlocked('Please check your previous payment before starting another donation.', $session->id);
            }

            $this->statuses->sync($session);

            if ($pending->recurring_donation_id !== null) {
                RecurringDonation::query()->whereKey($pending->recurring_donation_id)
                    ->whereNull('stripe_subscription_id')
                    ->update(['status' => 'incomplete_expired']);
            }

            $released = PendingCheckout::query()->whereKey($pending->id)
                ->where('checkout_scope', $scope)
                ->whereNull('completed_at')
                ->whereIn('status', ['expired', 'failed'])
                ->update(['checkout_scope' => null]);

            if ($released !== 1) {
                throw new DonationCheckoutBlocked('Unable to replace the previous checkout. Please try again.');
            }

            $replacement = PendingCheckout::query()->firstOrCreate(['checkout_scope' => $scope], $attributes);
            $replacementSnapshot = $replacement->snapshot;
            ksort($replacementSnapshot);

            if ($replacement->user_id !== $user?->id || $replacement->amount_in_cents !== $amountInCents
                || $replacement->currency !== 'EUR' || $replacement->create_account !== $createAccount || $replacementSnapshot !== $snapshot) {
                throw new DonationCheckoutBlocked('Another checkout is being initialized. Please try again.');
            }

            if ($frequency === 'monthly') {
                $this->prepareRecurringDonation($replacement, $user, $amountInCents);
                $replacement->refresh();
            }

            $session = $this->resolveSession($replacement, $user);

            if (! $this->isOpen($session) || $session->client_secret === null) {
                throw new DonationCheckoutBlocked('Please check your previous payment.', $session->id);
            }

            return $session;
        });
    }

    private function resolveSession(PendingCheckout $pending, ?User $user): Session
    {
        if ($pending->stripe_checkout_session_id === null) {
            // Stripe may have accepted an earlier request even if its response was lost.
            // Retry the same immutable payload and UUID while the idempotency key is valid.
            if ($pending->created_at === null || $pending->created_at->lte(now()->subHours(23))) {
                throw new DonationCheckoutBlocked('An earlier checkout could not be verified. Please contact support.');
            }

            $email = $pending->snapshot['donor_email'] ?? null;

            if (! is_string($email)) {
                throw new DonationCheckoutBlocked('Unable to verify the existing checkout.');
            }

            $created = $this->stripe->create(
                email: $email,
                amountInCents: $pending->amount_in_cents,
                createAccount: $pending->create_account,
                user: $user,
                pendingCheckoutId: $pending->id,
                frequency: $pending->frequency,
                recurringDonation: $pending->recurring_donation_id === null
                    ? null
                    : RecurringDonation::query()->findOrFail($pending->recurring_donation_id),
            );

            $pending->update(['stripe_checkout_session_id' => $created->id]);
        }

        // An idempotent create response may describe an older state.
        $sessionId = $pending->stripe_checkout_session_id;

        if ($sessionId === null) {
            throw new DonationCheckoutBlocked('Unable to verify the existing checkout.');
        }

        $session = $this->payments->retrieve($sessionId);
        $this->assertMatches($pending, $session);

        return $session;
    }

    private function assertMatches(PendingCheckout $pending, Session $session): void
    {
        $metadata = $session->metadata->toArray();
        $email = $pending->snapshot['donor_email'] ?? null;

        $sessionEmail = $session->customer_email ?? $session->customer_details?->email;
        if ($sessionEmail === null && is_object($session->customer)) {
            $sessionEmail = $session->customer->email;
        }

        if (! $pending->matchesSession($session)
            || ! is_string($email) || ! is_string($sessionEmail)
            || strcasecmp($email, $sessionEmail) !== 0
            || ($metadata['donor_type'] ?? null) !== ($pending->user_id === null ? 'guest' : 'authenticated')
            || ($metadata['user_id'] ?? null) !== ($pending->user_id === null ? null : (string) $pending->user_id)
            || ($metadata['create_account'] ?? null) !== ($pending->create_account ? 'true' : 'false')) {
            throw new DonationCheckoutBlocked('Unable to verify the existing checkout.');
        }

        if ($pending->frequency === 'monthly'
            && ($metadata['recurring_donation_id'] ?? null) !== (string) $pending->recurring_donation_id) {
            throw new DonationCheckoutBlocked('Unable to verify the existing checkout.');
        }
    }

    private function isOpen(Session $session): bool
    {
        $intent = $session->payment_intent;

        return $session->status === 'open' && $session->payment_status === 'unpaid'
            && ($intent === null || ($intent instanceof PaymentIntent
                && in_array($intent->status, ['requires_payment_method', 'requires_confirmation'], true)));
    }

    private function canReplace(Session $session): bool
    {
        return in_array($this->statuses->unpaidStatus($session), ['expired', 'failed'], true);
    }

    private function prepareRecurringDonation(PendingCheckout $pending, ?User $user, int $amountInCents): void
    {
        if ($pending->recurring_donation_id === null) {
            $recurring = RecurringDonation::query()->create([
                'user_id' => $user?->id,
                'amount' => number_format($amountInCents / 100, 2, '.', ''),
                'status' => 'incomplete',
                'stripe_customer_id' => $user?->recurringDonations()->whereNotNull('stripe_customer_id')->latest('id')->value('stripe_customer_id'),
            ]);
            $pending->update(['recurring_donation_id' => $recurring->id]);

            return;
        }

        RecurringDonation::query()->whereKey($pending->recurring_donation_id)
            ->whereNull('stripe_subscription_id')
            ->update(['amount' => number_format($amountInCents / 100, 2, '.', '')]);
    }
}
