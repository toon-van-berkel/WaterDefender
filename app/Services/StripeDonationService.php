<?php

namespace App\Services;

use App\Actions\Donations\RecordDonation;
use App\Mail\DonationAdjustmentNotice;
use App\Models\Donation;
use App\Models\DonationAdjustment;
use App\Services\Stripe\StripeCheckoutStatusService;
use App\Services\Stripe\StripePaymentService;
use Stripe\Dispute;
use Stripe\Refund;

class StripeDonationService
{
    public function __construct(
        private StripePaymentService $payments,
        private StripeCheckoutStatusService $statuses,
        private RecordDonation $recordDonation,
        private DonationNotificationService $notifications,
        private EmailDeliveryService $emails,
    ) {}

    public function process(string $sessionId): ?Donation
    {
        $session = $this->payments->retrieve($sessionId);
        $payment = $this->payments->verifyPaid($session);

        if ($payment === null) {
            $this->statuses->sync($session);

            return null;
        }

        $session = $payment['session'];
        $donation = $this->recordDonation->execute(
            $session,
            $payment['intent'],
            $payment['amountInCents'],
            $payment['donorName'],
        );

        $metadata = $session->metadata->toArray();
        $this->notifications->sendForDonation(
            $donation,
            $donation->donor_email ?? $session->customer_email,
            $payment['donorName'],
            ($metadata['donor_type'] ?? null) === 'guest' && ($metadata['create_account'] ?? null) === 'true',
        );

        return $donation;
    }

    public function synchronizeRefund(Refund $refund): void
    {
        $donation = $this->adjustedDonation($refund);
        if ($donation === null) {
            return;
        }

        DonationAdjustment::query()->updateOrCreate(['stripe_object_id' => $refund->id], [
            'donation_id' => $donation->id,
            'type' => 'refund',
            'status' => $refund->status ?? 'pending',
            'amount' => $refund->amount ?? 0,
            'currency' => $refund->currency ?? 'eur',
            'reason' => $refund->toArray()['reason'] ?? null,
        ]);

        if ($refund->status === 'succeeded' && $donation->donor_email !== null) {
            $this->emails->send(
                'donation.refund:'.$refund->id,
                'donation_refund',
                $donation->donor_email,
                'A donation refund was issued',
                new DonationAdjustmentNotice($donation, 'A refund of €'.number_format(($refund->amount ?? 0) / 100, 2).' was issued for this donation.', 'A donation refund was issued'),
                $donation->user,
                $donation,
                $donation->recurringDonation,
            );
        }
    }

    public function synchronizeDispute(Dispute $dispute): void
    {
        $donation = $this->adjustedDonation($dispute);
        if ($donation === null) {
            return;
        }

        DonationAdjustment::query()->updateOrCreate(['stripe_object_id' => $dispute->id], [
            'donation_id' => $donation->id,
            'type' => 'dispute',
            'status' => $dispute->status,
            'amount' => $dispute->amount,
            'currency' => $dispute->currency,
            'reason' => $dispute->reason,
        ]);
    }

    private function adjustedDonation(Refund|Dispute $adjustment): ?Donation
    {
        $intentId = $this->id($adjustment->payment_intent ?? null);
        $chargeId = $this->id($adjustment->charge ?? null);

        if ($intentId === null && $chargeId !== null) {
            $intentId = $this->id($this->payments->client()->charges->retrieve($chargeId, [])->payment_intent);
        }

        return $intentId === null ? null : Donation::withTrashed()->where('stripe_payment_intent_id', $intentId)->first();
    }

    private function id(mixed $resource): ?string
    {
        if (is_string($resource)) {
            return $resource;
        }

        return is_object($resource) && is_string($resource->id ?? null) ? $resource->id : null;
    }
}
