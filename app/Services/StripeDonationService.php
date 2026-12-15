<?php

namespace App\Services;

use App\Actions\Donations\RecordDonation;
use App\Models\Donation;
use App\Services\Stripe\StripeCheckoutStatusService;
use App\Services\Stripe\StripePaymentService;

class StripeDonationService
{
    public function __construct(
        private StripePaymentService $payments,
        private StripeCheckoutStatusService $statuses,
        private RecordDonation $recordDonation,
        private DonationNotificationService $notifications,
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

        if ($donation->trashed()) {
            return $donation;
        }

        $email = $donation->getAttribute('donor_email') ?? $session->customer_email;
        $name = trim((string) $donation->getAttribute('donor_first_name').' '.(string) $donation->getAttribute('donor_last_name'));
        $metadata = $session->metadata->toArray();

        // Send notifications only after the financial transaction has committed.
        if (is_string($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->notifications->sendConfirmation($donation, $email, $name !== '' ? $name : $payment['donorName']);

            if (
                ($metadata['donor_type'] ?? null) === 'guest'
                && ($metadata['create_account'] ?? null) === 'true'
            ) {
                $this->notifications->sendActivation($donation, $email);
            }
        }

        return $donation;
    }
}
