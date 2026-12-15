<?php

namespace App\Actions\Donations;

use App\Models\Donation;
use App\Models\PendingCheckout;
use App\Services\ActivityLogger;
use App\Services\Donations\DonorResolutionService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;
use Stripe\Checkout\Session;
use Stripe\PaymentIntent;

class RecordDonation
{
    public function __construct(private DonorResolutionService $donors) {}

    public function execute(Session $session, PaymentIntent $intent, int $amountInCents, string $donorName): Donation
    {
        return DB::transaction(function () use ($session, $intent, $amountInCents, $donorName) {
            $pending = $this->pendingCheckout($session, $amountInCents);
            $snapshot = $pending === null ? [] : $this->donors->snapshot($pending->snapshot);

            $existing = Donation::withTrashed()
                ->where('stripe_checkout_session_id', $session->id)
                ->first();

            if ($existing !== null) {
                if (
                    $existing->stripe_payment_intent_id !== $intent->id
                    || (int) round((float) $existing->amount * 100) !== $amountInCents
                ) {
                    throw new RuntimeException('Existing donation does not match the Stripe payment.');
                }

                // Recover a snapshot from the transition period without replacing historical data.
                if ($pending !== null && $pending->completed_at === null && ! $existing->trashed()) {
                    $stored = $this->donors->snapshot($existing->getAttributes());

                    if (count(array_filter($stored, static fn ($value) => $value !== null)) === 0) {
                        $existing->update($snapshot);
                    }
                }

                $this->complete($pending);

                return $existing;
            }

            if ($pending?->completed_at !== null) {
                throw new RuntimeException('Completed checkout is missing its donation.');
            }

            $user = $this->donors->resolve($session, $donorName, $snapshot);

            $donation = $this->store(
                ['stripe_checkout_session_id' => $session->id],
                [
                    ...$snapshot,
                    'user_id' => $user?->id,
                    'amount' => sprintf('%d.%02d', intdiv($amountInCents, 100), $amountInCents % 100),
                    'type' => 'one_time',
                    'payment_method' => 'ideal',
                    'stripe_payment_intent_id' => $intent->id,
                ],
            );

            if ($donation->wasRecentlyCreated) {
                app(ActivityLogger::class)->log('donation.received', $donation->user_id, $donation, 'donation.received:'.$donation->getKey());
            }

            $this->complete($pending);

            return $donation;
        }, 3);
    }

    /**
     * @param  array<string, string>  $identity
     * @param  array<string, mixed>  $attributes
     */
    public function store(array $identity, array $attributes): Donation
    {
        $donation = Donation::withTrashed()->firstOrCreate($identity, $attributes);

        if ($donation->wasRecentlyCreated) {
            app(ActivityLogger::class)->log('donation.received', $donation->user_id, $donation, 'donation.received:'.$donation->getKey());
        }

        return $donation;
    }

    private function pendingCheckout(Session $session, int $amountInCents): ?PendingCheckout
    {
        $metadata = $session->metadata->toArray();
        $id = $metadata['pending_checkout_id'] ?? null;

        // Sessions created before snapshot support remain processable.
        if ($id === null) {
            return null;
        }

        if (! is_string($id) || ! Str::isUuid($id)) {
            throw new RuntimeException('Invalid pending checkout ID.');
        }

        $pending = PendingCheckout::query()->lockForUpdate()->findOrFail($id);
        $donorType = $metadata['donor_type'] ?? null;
        $userId = $metadata['user_id'] ?? null;
        $email = $pending->snapshot['donor_email'] ?? null;
        $snapshotPurged = $pending->completed_at !== null && $pending->snapshot_purged_at !== null;

        if (
            $pending->stripe_checkout_session_id !== $session->id
            || $pending->amount_in_cents !== $amountInCents
            || $pending->currency !== strtoupper((string) $session->currency)
            || (! $snapshotPurged && (! is_string($email)
                || ! is_string($session->customer_email)
                || strcasecmp($email, $session->customer_email) !== 0))
            || ! in_array($donorType, ['guest', 'authenticated'], true)
            || ($metadata['create_account'] ?? null) !== ($pending->create_account ? 'true' : 'false')
            || ($donorType === 'guest' && ($pending->user_id !== null || $userId !== null))
            || ($donorType === 'authenticated' && (! is_string($userId) || ! ctype_digit($userId)))
            || ($pending->user_id !== null && $userId !== (string) $pending->user_id)
        ) {
            throw new RuntimeException('Pending checkout does not match the Stripe payment.');
        }

        return $pending;
    }

    private function complete(?PendingCheckout $pending): void
    {
        if ($pending !== null && $pending->snapshot_purged_at === null) {
            $pending->update([
                'status' => 'paid',
                'completed_at' => $pending->completed_at ?? now(),
                'snapshot' => [],
                'snapshot_purged_at' => now(),
            ]);
        }
    }
}
