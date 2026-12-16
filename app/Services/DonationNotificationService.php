<?php

namespace App\Services;

use App\Mail\DonationConfirmation;
use App\Models\Donation;
use Illuminate\Support\Facades\DB;

class DonationNotificationService
{
    public function __construct(private EmailDeliveryService $emails) {}

    public function sendForDonation(Donation $donation, ?string $email, string $fallbackName, bool $activate): void
    {
        if ($donation->trashed() || $email === null || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return;
        }

        DB::afterCommit(function () use ($donation, $email, $fallbackName, $activate): void {
            $name = trim((string) $donation->donor_first_name.' '.(string) $donation->donor_last_name);
            $this->sendConfirmation($donation, $email, $name !== '' ? $name : $fallbackName);

            if ($activate) {
                $this->sendActivation($donation, $email);
            }
        });
    }

    public function sendConfirmation(
        Donation $donation,
        string $email,
        string $donorName,
    ): void {
        if ($donation->confirmation_sent_at !== null || ! app(DonationReceiptService::class)->canGenerate($donation)) {
            return;
        }

        $sent = $this->emails->send(
            'donation.confirmation:'.$donation->id,
            'donation_confirmation',
            $email,
            'Thank you for your WaterDefender donation!',
            new DonationConfirmation($donation, $donorName),
            $donation->user,
            $donation,
            $donation->recurringDonation,
        );
        if ($sent) {
            $donation->update(['confirmation_sent_at' => now()]);
        }
    }

    public function sendActivation(
        Donation $donation,
        string $email,
    ): void {
        if ($donation->activation_sent_at !== null) {
            return;
        }

        $user = $donation->user;

        if ($user === null || ! $user->is_guest || $user->password !== null
            || $user->getAttribute('deleted_at') !== null || strcasecmp($user->email, $email) !== 0) {
            return;
        }

        if (app(GuestActivationService::class)->send($user, $donation)) {
            $donation->update(['activation_sent_at' => now()]);
        }
    }
}
