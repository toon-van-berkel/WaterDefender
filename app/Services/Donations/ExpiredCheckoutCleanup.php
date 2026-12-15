<?php

namespace App\Services\Donations;

use App\Models\PendingCheckout;
use App\Models\RecurringDonation;
use App\Services\Stripe\StripeCheckoutStatusService;
use App\Services\Stripe\StripePaymentService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ExpiredCheckoutCleanup
{
    public function __construct(
        private StripePaymentService $payments,
        private StripeCheckoutStatusService $statuses,
    ) {}

    public function purge(PendingCheckout $candidate, bool $dryRun = false): bool
    {
        $scope = $candidate->checkout_scope;

        // Serialize cleanup with checkout creation and replacement for the same scope.
        return Cache::lock('donation-checkout:'.($scope ?? $candidate->id), 600)->block(5, function () use ($candidate, $scope, $dryRun): bool {
            $checkout = PendingCheckout::findOrFail($candidate->id);

            if ($checkout->checkout_scope !== $scope || $checkout->completed_at !== null
                || $checkout->status === 'paid' || $checkout->snapshot_purged_at !== null
                || $checkout->stripe_checkout_session_id === null
                || $checkout->created_at === null || $checkout->created_at->gt(now()->subDays(7))) {
                return false;
            }

            $session = $this->payments->retrieve($checkout->stripe_checkout_session_id);
            $metadata = $session->metadata->toArray();

            if ($session->id !== $checkout->stripe_checkout_session_id
                || ($metadata['flow'] ?? null) !== 'waterdefender_donation_v1'
                || ($metadata['pending_checkout_id'] ?? null) !== $checkout->id
                || $session->mode !== ($checkout->frequency === 'monthly' ? 'subscription' : 'payment')
                || $session->amount_total !== $checkout->amount_in_cents
                || strtoupper((string) $session->currency) !== $checkout->currency) {
                throw new RuntimeException('Pending checkout does not match the Stripe session.');
            }

            // Only terminal unpaid states from the shared status mapping are eligible.
            $status = $this->statuses->unpaidStatus($session);

            if (! in_array($status, ['expired', 'failed'], true)) {
                return false;
            }

            if ($dryRun) {
                return true;
            }

            return DB::transaction(function () use ($checkout, $scope, $status): bool {
                $current = PendingCheckout::query()->lockForUpdate()->findOrFail($checkout->id);

                if ($current->checkout_scope !== $scope || $current->completed_at !== null
                    || $current->status === 'paid' || $current->snapshot_purged_at !== null
                    || $current->stripe_checkout_session_id !== $checkout->stripe_checkout_session_id) {
                    return false;
                }

                // Keep the transaction reference for audits without retaining abandoned donor details.
                $current->update([
                    'snapshot' => [],
                    'snapshot_purged_at' => now(),
                    'checkout_scope' => null,
                    'status' => $status,
                ]);

                if ($current->frequency === 'monthly') {
                    RecurringDonation::query()->whereKey($current->recurring_donation_id)
                        ->whereNull('stripe_subscription_id')
                        ->update(['status' => 'incomplete_expired']);
                }

                return true;
            }, 3);
        });
    }
}
