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

    public function synchronizeAdjustment(Refund|Dispute $adjustment): void
    {
        $donation = $this->adjustedDonation($adjustment);
        if ($donation === null) {
            return;
        }

        DonationAdjustment::query()->updateOrCreate(['stripe_object_id' => $adjustment->id], [
            'donation_id' => $donation->id,
            'type' => $adjustment instanceof Refund ? 'refund' : 'dispute',
            'status' => $adjustment->status ?? 'pending',
            'amount' => $adjustment->amount ?? 0,
            'currency' => $adjustment->currency ?? 'eur',
            'reason' => $adjustment->toArray()['reason'] ?? null,
        ]);

        if ($adjustment instanceof Refund && $adjustment->status === 'succeeded' && $donation->donor_email !== null) {
            $this->emails->send(
                'donation.refund:'.$adjustment->id,
                'donation_refund',
                $donation->donor_email,
                'A donation refund was issued',
                new DonationAdjustmentNotice($donation, 'A refund of €'.number_format(($adjustment->amount ?? 0) / 100, 2).' was issued for this donation.', 'A donation refund was issued'),
                $donation->user,
                $donation,
                $donation->recurringDonation,
            );
        }
    }

    private function adjustedDonation(Refund|Dispute $adjustment): ?Donation
    {
        $intentId = StripePaymentService::resourceId($adjustment->payment_intent ?? null);
        $chargeId = StripePaymentService::resourceId($adjustment->charge ?? null);

        if ($intentId === null && $chargeId !== null) {
            $intentId = StripePaymentService::resourceId($this->payments->client()->charges->retrieve($chargeId, [])->payment_intent);
        }

        return $intentId === null ? null : Donation::withTrashed()->where('stripe_payment_intent_id', $intentId)->first();
    }
}
