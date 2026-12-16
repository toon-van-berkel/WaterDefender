<?php

namespace App\Services;

use App\Mail\GuestAccountActivation;
use App\Models\Donation;
use App\Models\User;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class GuestActivationService
{
    public function __construct(private EmailDeliveryService $emails) {}

    public function send(User $user, ?Donation $donation = null): bool
    {
        // Never issue activation links for registered or deleted accounts.
        if (
            ! $user->is_guest
            || $user->password !== null
            || $user->getAttribute('deleted_at') !== null
        ) {
            return false;
        }

        $token = Str::random(64);
        $updated = User::query()->whereKey($user->id)
            ->where('is_guest', true)->whereNull('password')
            ->where('email', $user->email)
            ->update(['guest_activation_token_hash' => hash('sha256', $token)]);

        if ($updated !== 1) {
            return false;
        }

        // Generate a signed URL that cannot be modified without
        // invalidating its signature and expires after 30 minutes.
        $activationUrl = URL::temporarySignedRoute(
            'guest.activate.show',
            now()->addMinutes(30),
            [
                'user' => $user->id,
                'emailHash' => self::emailHash($user),
                'token' => $token,
            ],
        );

        return $this->emails->send(
            'guest-activation:'.$user->id.':'.hash('sha256', $token),
            'guest_activation',
            $user->email,
            'Activate your WaterDefender account',
            new GuestAccountActivation($activationUrl),
            $user,
            $donation,
            $donation?->recurringDonation,
        );
    }

    public static function emailHash(User $user): string
    {
        // Bind the activation link to the current email address.
        // Existing links become invalid if the email address changes.
        return hash_hmac(
            'sha256',
            $user->email,
            (string) config('app.key'),
        );
    }
}
