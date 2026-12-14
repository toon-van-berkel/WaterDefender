<?php

namespace App\Services;

use App\Mail\GuestAccountActivation;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;

class GuestActivationService
{
    public function send(User $user): void
    {
        // Never issue activation links for registered or deleted accounts.
        if (
            ! $user->is_guest
            || $user->password !== null
            || $user->getAttribute('deleted_at') !== null
        ) {
            return;
        }

        // Generate a signed URL that cannot be modified without
        // invalidating its signature and expires after 30 minutes.
        $activationUrl = URL::temporarySignedRoute(
            'guest.activate.show',
            now()->addMinutes(30),
            [
                'user' => $user->id,
                'emailHash' => self::emailHash($user),
            ],
        );

        Mail::to($user->email)
            ->send(new GuestAccountActivation($activationUrl));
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
