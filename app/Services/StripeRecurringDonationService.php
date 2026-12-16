<?php

namespace App\Services;

use App\Actions\Donations\RecordDonation;
use App\Mail\RecurringDonationUpdate;
use App\Models\Donation;
use App\Models\PendingCheckout;
use App\Models\RecurringDonation;
use App\Models\User;
use App\Services\Donations\DonorResolutionService;
use App\Services\Stripe\StripePaymentService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;
use Stripe\Checkout\Session;
use Stripe\Invoice;
use Stripe\InvoicePayment;
use Stripe\PaymentMethod;
use Stripe\Subscription;

class StripeRecurringDonationService
{
    public function __construct(
        private StripePaymentService $payments,
        private RecordDonation $recordDonation,
        private DonorResolutionService $donors,
        private DonationNotificationService $notifications,
        private EmailDeliveryService $emails,
        private StripeCheckoutService $checkout,
    ) {}

    public function processCheckoutSession(string $sessionId, bool $recoverPayment = false): RecurringDonation
    {
        $session = $this->payments->retrieve($sessionId);
        $metadata = $session->metadata->toArray();
        $pending = $this->pending($metadata['pending_checkout_id'] ?? null);
        $sessionEmail = $session->customer_email ?? $session->customer_details?->email;
        if ($sessionEmail === null && is_object($session->customer)) {
            $sessionEmail = $session->customer->email;
        }

        if (($metadata['flow'] ?? null) !== 'waterdefender_donation_v1'
            || ($metadata['type'] ?? null) !== 'monthly'
            || $pending->frequency !== 'monthly'
            || ! $pending->matchesSession($session)
            || (string) $pending->recurring_donation_id !== (string) ($metadata['recurring_donation_id'] ?? '')
            || ($metadata['donor_type'] ?? null) !== ($pending->user_id === null ? 'guest' : 'authenticated')
            || ($metadata['user_id'] ?? null) !== ($pending->user_id === null ? null : (string) $pending->user_id)
            || ($metadata['create_account'] ?? null) !== ($pending->create_account ? 'true' : 'false')
            || (! $pending->snapshot_purged_at && (! is_string($sessionEmail)
                || ! is_string($pending->snapshot['donor_email'] ?? null)
                || strcasecmp($sessionEmail, $pending->snapshot['donor_email']) !== 0))) {
            throw new RuntimeException('Recurring Checkout Session does not match the pending donation.');
        }

        $subscriptionId = StripePaymentService::resourceId($session->subscription ?? null);

        if ($subscriptionId === null) {
            throw new RuntimeException('Recurring Checkout Session is missing its subscription.');
        }

        $subscription = $session->subscription instanceof Subscription
            ? $session->subscription
            : $this->payments->client()->subscriptions->retrieve($subscriptionId, []);

        if (($subscription->metadata->toArray()['recurring_donation_id'] ?? null) !== (string) $pending->recurring_donation_id) {
            throw new RuntimeException('Stripe subscription does not match the recurring donation.');
        }

        $recurring = DB::transaction(function () use ($pending, $session, $subscription): RecurringDonation {
            $recurring = RecurringDonation::query()->lockForUpdate()->findOrFail($pending->recurring_donation_id);
            $customerId = StripePaymentService::resourceId($subscription->customer);

            if ($recurring->stripe_subscription_id !== null && $recurring->stripe_subscription_id !== $subscription->id) {
                throw new RuntimeException('Recurring donation already belongs to another subscription.');
            }
            if ($recurring->stripe_customer_id !== null && $recurring->stripe_customer_id !== $customerId) {
                throw new RuntimeException('Recurring donation already belongs to another customer.');
            }

            $recurring->update([
                'stripe_customer_id' => $customerId,
                'stripe_subscription_id' => $subscription->id,
                'stripe_checkout_session_id' => $session->id,
                'status' => $subscription->status,
            ]);
            PendingCheckout::query()->whereKey($pending->id)
                ->whereNull('completed_at')
                ->update(['status' => 'processing']);

            return $recurring->refresh();
        }, 3);

        // A redirect is not proof of payment. Recover only through the same
        // verified InvoicePayment path used by the signed webhook.
        if ($recoverPayment && $session->status === 'complete' && $session->payment_status === 'paid') {
            $invoiceId = StripePaymentService::resourceId($subscription->latest_invoice ?? null);
            if ($invoiceId !== null) {
                foreach ($this->payments->client()->invoicePayments->all(['invoice' => $invoiceId])->data as $payment) {
                    $this->recordInvoicePayment($payment, initialOnly: true);
                }
            }
        }

        return $recurring;
    }

    public function recordInvoicePayment(InvoicePayment $payment, bool $initialOnly = false): ?Donation
    {
        if ($payment->status !== 'paid' || ! is_int($payment->amount_paid) || $payment->amount_paid <= 0
            || $payment->currency !== 'eur') {
            return null;
        }

        $existing = Donation::withTrashed()->where('stripe_invoice_payment_id', $payment->id)->first();
        if ($existing !== null) {
            if ($existing->stripe_invoice_id !== StripePaymentService::resourceId($payment->invoice)
                || (int) round((float) $existing->amount * 100) !== $payment->amount_paid) {
                throw new RuntimeException('Existing donation does not match the Stripe payment.');
            }

            $this->notify($existing);

            return $existing;
        }

        $invoiceId = StripePaymentService::resourceId($payment->invoice);
        $paymentDetails = $payment->payment;
        $paymentIntentId = StripePaymentService::resourceId($paymentDetails->payment_intent ?? null);

        if ($invoiceId === null || ($paymentDetails->type ?? null) !== 'payment_intent' || $paymentIntentId === null) {
            return null;
        }

        $invoice = $this->payments->client()->invoices->retrieve($invoiceId, []);
        $subscriptionId = StripePaymentService::resourceId($invoice->parent->subscription_details->subscription ?? null);
        $customerId = StripePaymentService::resourceId($invoice->customer);

        if (($initialOnly && $invoice->billing_reason !== 'subscription_create')
            || $invoice->currency !== 'eur' || ($invoice->toArray()['paid_out_of_band'] ?? false)
            || $invoice->amount_paid < $payment->amount_paid || $subscriptionId === null || $customerId === null) {
            return null;
        }

        $subscription = $this->payments->client()->subscriptions->retrieve($subscriptionId, []);
        $subscriptionMetadata = $subscription->metadata->toArray();
        $recurringId = $subscriptionMetadata['recurring_donation_id'] ?? null;
        $pendingId = $subscriptionMetadata['pending_checkout_id'] ?? null;

        if (($subscriptionMetadata['flow'] ?? null) !== 'waterdefender_donation_v1'
            || ! is_string($recurringId) || ! ctype_digit($recurringId)
            || ! is_string($pendingId) || ! Str::isUuid($pendingId)
            || StripePaymentService::resourceId($subscription->customer) !== $customerId) {
            return null;
        }

        $intent = $this->payments->client()->paymentIntents->retrieve($paymentIntentId, ['expand' => ['payment_method']]);

        if ($intent->status !== 'succeeded' || $intent->currency !== 'eur'
            || $intent->amount_received !== $payment->amount_paid
            || StripePaymentService::resourceId($intent->customer) !== $customerId) {
            return null;
        }

        $paymentMethod = $intent->payment_method;
        $paymentMethodType = $paymentMethod instanceof PaymentMethod ? $paymentMethod->type : null;

        if (! in_array($paymentMethodType, ['ideal', 'sepa_debit'], true)) {
            return null;
        }

        $recurring = RecurringDonation::withTrashed()->find((int) $recurringId);
        if ($recurring === null) {
            return null;
        }

        $pending = $this->pending($pendingId);
        if ($pending->frequency !== 'monthly' || $pending->recurring_donation_id !== $recurring->id
            || ($invoice->billing_reason === 'subscription_create'
                && $pending->snapshot_purged_at === null
                && $pending->amount_in_cents !== $payment->amount_paid)) {
            return null;
        }

        if ($recurring->stripe_subscription_id === null) {
            $session = $this->payments->retrieve((string) $pending->stripe_checkout_session_id);
            $sessionMetadata = $session->metadata->toArray();
            if ($session->mode !== 'subscription'
                || StripePaymentService::resourceId($session->subscription) !== $subscriptionId
                || ($sessionMetadata['pending_checkout_id'] ?? null) !== $pending->id
                || ($sessionMetadata['recurring_donation_id'] ?? null) !== (string) $recurring->id) {
                return null;
            }
        } elseif ($recurring->stripe_subscription_id !== $subscriptionId) {
            return null;
        }

        $donation = DB::transaction(function () use ($payment, $invoice, $intent, $paymentMethodType, $subscription, $recurring, $pending): Donation {
            $existing = Donation::withTrashed()->where('stripe_invoice_payment_id', $payment->id)->first();

            if ($existing !== null) {
                return $existing;
            }

            $recurring = RecurringDonation::withTrashed()->lockForUpdate()->findOrFail($recurring->id);
            $isInitialPayment = ! $recurring->donations()->withTrashed()->exists();
            $snapshot = $this->donors->recurringSnapshot($recurring, $pending, $isInitialPayment);
            $user = $recurring->user;

            if ($user === null && isset($snapshot['donor_email'])) {
                $user = $this->donors->guest(
                    $snapshot['donor_email'],
                    $snapshot['donor_first_name'] ?? '',
                    $snapshot['donor_last_name'] ?? '',
                );
            }

            $donation = $this->recordDonation->store([
                'stripe_invoice_payment_id' => $payment->id,
            ], [
                ...$snapshot,
                'user_id' => $user?->id,
                'recurring_donation_id' => $recurring->id,
                'amount' => number_format($payment->amount_paid / 100, 2, '.', ''),
                'type' => 'monthly',
                'payment_method' => $paymentMethodType,
                'stripe_payment_intent_id' => $intent->id,
                'stripe_invoice_payment_id' => $payment->id,
                'stripe_invoice_id' => $invoice->id,
            ]);

            $recurring->update([
                'user_id' => $user?->id,
                'stripe_customer_id' => StripePaymentService::resourceId($subscription->customer),
                'stripe_subscription_id' => $subscription->id,
                'status' => $subscription->status,
            ]);

            $pending->update([
                'status' => 'paid',
                'completed_at' => $pending->completed_at ?? now(),
                'snapshot' => [],
                'snapshot_purged_at' => now(),
                'checkout_scope' => null,
            ]);

            return $donation;
        }, 3);

        $this->notify($donation, $pending);

        return $donation;
    }

    private function notify(Donation $donation, ?PendingCheckout $pending = null): void
    {
        if ($donation->trashed()) {
            return;
        }

        if ($pending === null && $donation->activation_sent_at === null && $donation->user?->is_guest) {
            $pending = PendingCheckout::query()
                ->where('recurring_donation_id', $donation->recurring_donation_id)
                ->where('status', 'paid')
                ->latest('created_at')
                ->first();
        }

        $this->notifications->sendForDonation($donation, $donation->donor_email, '', $pending->create_account ?? false);

        $recurring = $donation->recurringDonation;
        if ($recurring?->last_failed_invoice_id !== null && $recurring->last_failed_invoice_id === $donation->stripe_invoice_id) {
            $this->sendLifecycleEmail($recurring, 'payment_recovered:'.$donation->stripe_invoice_payment_id, 'Your monthly donation payment succeeded', 'Stripe successfully collected the monthly donation after an earlier failed attempt.');
            $recurring->update(['last_failed_invoice_id' => null]);
        }

    }

    public function synchronizeSubscription(Subscription $subscription): void
    {
        $subscription = $this->payments->client()->subscriptions->retrieve($subscription->id, []);
        $this->applySubscription($subscription);
    }

    private function applySubscription(Subscription $subscription, ?RecurringDonation $recurring = null): void
    {
        $recurring ??= RecurringDonation::query()->where('stripe_subscription_id', $subscription->id)->first();

        if ($recurring === null) {
            $recurringId = $subscription->metadata->toArray()['recurring_donation_id'] ?? null;
            $recurring = is_string($recurringId) && ctype_digit($recurringId)
                ? RecurringDonation::query()->find((int) $recurringId)
                : null;
        }

        if ($recurring === null) {
            return;
        }

        $pausedAt = $subscription->pause_collection === null ? null : ($recurring->paused_at ?? now());
        $recurring->update([
            'stripe_customer_id' => StripePaymentService::resourceId($subscription->customer),
            'stripe_subscription_id' => $subscription->id,
            'status' => $subscription->status,
            'paused_at' => $pausedAt,
            'canceled_at' => $subscription->canceled_at === null ? $recurring->canceled_at : now(),
            'amount' => $this->subscriptionAmount($subscription) ?? $recurring->amount,
        ]);
    }

    public function updateAmount(User $user, int $id, int $amountInCents): void
    {
        abort_if($amountInCents < StripeCheckoutService::MINIMUM_AMOUNT || $amountInCents > StripeCheckoutService::MAXIMUM_AMOUNT, 422);
        $recurring = $this->owned($user, $id);
        if ((int) round((float) $recurring->amount * 100) === $amountInCents) {
            $this->sendLifecycleEmail($recurring, 'amount_changed:'.$recurring->updated_at?->timestamp, 'Your monthly donation amount changed', 'Your new donation amount will apply from the next billing period.');

            return;
        }
        $subscription = $this->payments->client()->subscriptions->retrieve($recurring->stripe_subscription_id, []);
        $item = $subscription->items->data[0] ?? null;

        if ($item === null) {
            throw new RuntimeException('Subscription price is unavailable.');
        }

        $productId = config('services.stripe.monthly_donation_product_id');
        if (! is_string($productId) || $productId === '') {
            throw new RuntimeException('The monthly donation product is not configured.');
        }

        $this->payments->client()->subscriptions->update($subscription->id, [
            'items' => [[
                'id' => $item->id,
                'price_data' => [
                    'currency' => 'eur',
                    'product' => $productId,
                    'unit_amount' => $amountInCents,
                    'recurring' => ['interval' => 'month'],
                ],
            ]],
            'proration_behavior' => 'none',
        ]);

        $recurring->update(['amount' => number_format($amountInCents / 100, 2, '.', '')]);
        $this->sendLifecycleEmail($recurring, 'amount_changed:'.$recurring->updated_at?->timestamp, 'Your monthly donation amount changed', 'Your new donation amount will apply from the next billing period.');
    }

    public function pause(User $user, int $id): void
    {
        $recurring = $this->owned($user, $id);
        if ($recurring->paused_at === null) {
            $this->payments->client()->subscriptions->update($recurring->stripe_subscription_id, [
                'pause_collection' => ['behavior' => 'void'],
            ]);
            $recurring->update(['paused_at' => now()]);
            $recurring->refresh();
        }
        $this->sendLifecycleEmail($recurring, 'paused:'.$recurring->paused_at?->timestamp, 'Your monthly donation is paused', 'Payment collection is paused. Donations skipped during this time will not be collected later.');
    }

    public function resume(User $user, int $id): void
    {
        $recurring = $this->owned($user, $id);
        if ($recurring->status === 'paused') {
            $subscription = $this->payments->client()->subscriptions->resume($recurring->stripe_subscription_id, [
                'billing_cycle_anchor' => 'unchanged',
                'proration_behavior' => 'none',
            ]);
            $this->applySubscription($subscription, $recurring);
            if ($subscription->status !== 'active') {
                return;
            }
            $recurring->update(['last_resumed_at' => now()]);
        } elseif ($recurring->paused_at !== null) {
            $this->payments->client()->subscriptions->update($recurring->stripe_subscription_id, ['pause_collection' => null]);
            $recurring->update(['paused_at' => null, 'last_resumed_at' => now()]);
            $recurring->refresh();
        }
        if ($recurring->last_resumed_at !== null) {
            $this->sendLifecycleEmail($recurring, 'resumed:'.$recurring->last_resumed_at->timestamp, 'Your monthly donation has resumed', 'Your regular monthly donation schedule will continue. Skipped donations will not be collected.');
        }
    }

    public function cancel(User $user, int $id): void
    {
        $recurring = $this->owned($user, $id);
        if ($recurring->status !== 'canceled') {
            $this->payments->client()->subscriptions->cancel($recurring->stripe_subscription_id, [
                'invoice_now' => false,
                'prorate' => false,
            ]);
            $recurring->update(['status' => 'canceled', 'canceled_at' => now(), 'paused_at' => null]);
            $recurring->refresh();
        }
        $this->sendLifecycleEmail($recurring, 'canceled:'.$recurring->canceled_at?->timestamp, 'Your monthly donation has been cancelled', 'No further monthly donations will be collected. A payment already submitted to the bank may still complete. Previous donations are not automatically refunded.');
    }

    public function createPaymentDetailsSetup(User $user, int $id): Session
    {
        $recurring = $this->owned($user, $id);

        return Cache::lock('payment-details:'.$id, 120)->block(5, function () use ($recurring): Session {
            $subscription = $this->paymentDetailsSubscription($recurring);
            $session = $this->checkout->createPaymentDetailsSetup($recurring);
            $this->payments->client()->subscriptions->update($subscription->id, [
                'metadata' => ['waterdefender_payment_setup' => $session->id],
            ]);

            return $session;
        });
    }

    public function cancelPaymentDetailsSetup(User $user, int $id, string $sessionId): void
    {
        $recurring = $this->owned($user, $id);

        Cache::lock('payment-details:'.$id, 120)->block(5, function () use ($recurring, $sessionId): void {
            $subscription = $this->paymentDetailsSubscription($recurring);
            if (($subscription->metadata->waterdefender_payment_setup ?? null) === $sessionId) {
                $this->payments->client()->subscriptions->update($subscription->id, [
                    'metadata' => ['waterdefender_payment_setup' => ''],
                ]);
            }
        });
    }

    public function completePaymentDetailsSetup(string $sessionId, ?User $user = null): bool
    {
        $stripe = $this->payments->client();
        $session = $stripe->checkout->sessions->retrieve($sessionId, []);
        $metadata = $session->metadata->toArray();
        $id = $metadata['recurring_donation_id'] ?? null;

        if ($session->mode !== 'setup' || $session->status !== 'complete'
            || ($metadata['flow'] ?? null) !== 'waterdefender_donation_v1'
            || ($metadata['type'] ?? null) !== 'payment_details_setup'
            || ! is_string($id) || ! ctype_digit($id)) {
            return false;
        }

        $recurring = $user === null
            ? RecurringDonation::query()->findOrFail((int) $id)
            : $this->owned($user, (int) $id);

        return Cache::lock('payment-details:'.$id, 120)->block(5, function () use ($stripe, $session, $recurring): bool {
            $subscription = $this->paymentDetailsSubscription($recurring);
            if (StripePaymentService::resourceId($session->customer) !== $recurring->stripe_customer_id
                || ($subscription->metadata->waterdefender_payment_setup ?? null) !== $session->id) {
                return false;
            }

            if (($subscription->metadata->waterdefender_payment_setup_applied ?? null) === $session->id) {
                return true;
            }

            $intentId = StripePaymentService::resourceId($session->setup_intent);
            if ($intentId === null) {
                return false;
            }
            $intent = $stripe->setupIntents->retrieve($intentId, []);
            if ($intent->status === 'processing') {
                throw new RuntimeException('Payment setup is still processing.');
            }
            $methodId = StripePaymentService::resourceId($intent->payment_method);
            $mandateId = StripePaymentService::resourceId($intent->mandate);
            if ($intent->status !== 'succeeded' || $intent->usage !== 'off_session'
                || StripePaymentService::resourceId($intent->customer) !== $recurring->stripe_customer_id
                || $methodId === null || $mandateId === null) {
                return false;
            }

            $method = $stripe->paymentMethods->retrieve($methodId, []);
            $mandate = $stripe->mandates->retrieve($mandateId, []);
            if ($mandate->status === 'pending') {
                throw new RuntimeException('Payment mandate is still pending.');
            }
            if ($method->type !== 'sepa_debit' || StripePaymentService::resourceId($method->customer) !== $recurring->stripe_customer_id
                || $mandate->status !== 'active' || $mandate->type !== 'multi_use'
                || StripePaymentService::resourceId($mandate->payment_method) !== $methodId) {
                return false;
            }

            $stripe->subscriptions->update($subscription->id, [
                'default_payment_method' => $methodId,
                'proration_behavior' => 'none',
                'metadata' => ['waterdefender_payment_setup_applied' => $session->id],
            ], ['idempotency_key' => 'payment-details:'.$session->id]);

            return true;
        });
    }

    private function paymentDetailsSubscription(RecurringDonation $recurring): Subscription
    {
        if ($recurring->stripe_customer_id === null || $recurring->stripe_subscription_id === null) {
            throw new RuntimeException('Stripe subscription is unavailable.');
        }

        $subscription = $this->payments->client()->subscriptions->retrieve($recurring->stripe_subscription_id, []);
        $metadata = $subscription->metadata->toArray();
        if (StripePaymentService::resourceId($subscription->customer) !== $recurring->stripe_customer_id
            || ($metadata['flow'] ?? null) !== 'waterdefender_donation_v1'
            || ($metadata['recurring_donation_id'] ?? null) !== (string) $recurring->id
            || in_array($subscription->status, ['canceled', 'incomplete_expired'], true)) {
            throw new RuntimeException('Stripe subscription does not match the donation.');
        }

        return $subscription;
    }

    public function synchronizeInvoiceFailure(Invoice $invoice): void
    {
        $invoice = $this->payments->client()->invoices->retrieve($invoice->id, []);
        $subscriptionId = StripePaymentService::resourceId($invoice->parent->subscription_details->subscription ?? null);
        if ($subscriptionId === null) {
            return;
        }

        $recurring = RecurringDonation::query()->where('stripe_subscription_id', $subscriptionId)->first();
        if ($recurring === null) {
            return;
        }

        $subscription = $this->payments->client()->subscriptions->retrieve($subscriptionId, []);
        $this->applySubscription($subscription, $recurring);

        $recurring->update(['last_failed_invoice_id' => $invoice->id]);
        if (in_array($subscription->status, ['canceled', 'incomplete_expired', 'unpaid'], true)) {
            PendingCheckout::query()
                ->where('recurring_donation_id', $recurring->id)
                ->whereNull('completed_at')
                ->update(['status' => 'failed']);
        }
        $email = $recurring->user->email ?? $recurring->donations()->withTrashed()->latest('id')->value('donor_email');
        if (is_string($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->emails->send(
                'recurring:'.$recurring->id.':payment_failed:'.$invoice->id,
                'recurring_payment_failed',
                $email,
                'A monthly donation payment failed',
                new RecurringDonationUpdate($recurring, 'Stripe could not collect this monthly donation. It may retry automatically. Please update your payment details if Stripe asks you to.', 'A monthly donation payment failed'),
                $recurring->user,
                null,
                $recurring,
            );
        }
    }

    private function sendLifecycleEmail(RecurringDonation $recurring, string $event, string $subject, string $body): void
    {
        $user = $recurring->user;
        $email = $user->email ?? $recurring->donations()->withTrashed()->latest('id')->value('donor_email');

        if (! is_string($email) || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return;
        }

        $this->emails->send(
            'recurring:'.$recurring->id.':'.$event,
            'recurring_'.$event,
            $email,
            $subject,
            new RecurringDonationUpdate($recurring, $body, $subject),
            $user,
            null,
            $recurring,
        );
    }

    private function owned(User $user, int $id): RecurringDonation
    {
        $recurring = RecurringDonation::query()->whereBelongsTo($user)->findOrFail($id);
        abort_unless($recurring->stripe_subscription_id !== null, 404);

        return $recurring;
    }

    private function subscriptionAmount(Subscription $subscription): ?string
    {
        $amount = $subscription->items->data[0]->price->unit_amount ?? null;

        return is_int($amount) ? number_format($amount / 100, 2, '.', '') : null;
    }

    private function pending(mixed $id): PendingCheckout
    {
        if (! is_string($id) || ! Str::isUuid($id)) {
            throw new RuntimeException('Recurring payment is missing a valid pending Checkout reference.');
        }

        return PendingCheckout::query()->whereKey($id)->firstOrFail();
    }
}
