<?php

namespace App\Services;

use App\Mail\DonationConfirmation;
use App\Models\Donation;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;

class DonationNotificationService
{
    public function sendConfirmation(
        Donation $donation,
        string $email,
        string $donorName,
    ): void {
        // Prevent concurrent webhook requests from sending duplicate emails.
        Cache::lock('donation-confirmation:'.$donation->id, 120)
            ->block(5, function () use ($donation, $email, $donorName) {
                $donation = Donation::findOrFail($donation->id);

                if ($donation->confirmation_sent_at !== null) {
                    return;
                }

                Mail::to($email)->send(
                    new DonationConfirmation($donation, $donorName),
                );

                $donation->update([
                    'confirmation_sent_at' => now(),
                ]);
            });
    }

    public function sendActivation(
        Donation $donation,
        string $email,
    ): void {
        Cache::lock('donation-activation:'.$donation->id, 120)
            ->block(5, function () use ($donation, $email) {
                $donation = Donation::findOrFail($donation->id);

                if ($donation->activation_sent_at !== null) {
                    return;
                }

                $user = $donation->user;

                // Only activate eligible guest accounts associated
                // with the original donation email.
                if (
                    $user === null
                    || ! $user->is_guest
                    || $user->password !== null
                    || $user->getAttribute('deleted_at') !== null
                    || strcasecmp($user->email, $email) !== 0
                ) {
                    return;
                }

                app(GuestActivationService::class)->send($user);

                $donation->update([
                    'activation_sent_at' => now(),
                ]);
            });
    }
}
