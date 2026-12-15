<?php

namespace App\Services\Donations;

use App\Models\User;
use App\Services\GuestUserService;
use RuntimeException;
use Stripe\Checkout\Session;

class DonorResolutionService
{
    public function __construct(private GuestUserService $guests) {}

    /** @param array<string, string|null> $snapshot */
    public function resolve(Session $session, string $donorName, array $snapshot): ?User
    {
        $metadata = $session->metadata->toArray();
        $donorType = $metadata['donor_type'] ?? null;

        if ($donorType === 'authenticated') {
            $userId = $metadata['user_id'] ?? null;

            if (! is_string($userId) || ! ctype_digit($userId)) {
                throw new RuntimeException('Invalid authenticated donor ID.');
            }

            return User::query()
                ->whereKey($userId)
                ->where('is_guest', false)
                ->whereNull('deleted_at')
                ->first();
        }

        if ($donorType !== 'guest') {
            throw new RuntimeException('Unknown donor type.');
        }

        $email = $session->customer_email;

        if (! is_string($email) || $email === '') {
            throw new RuntimeException('Missing donor email.');
        }

        $user = $this->guests->findOrCreate(
            $email,
            $snapshot['donor_first_name'] ?? $donorName,
            $snapshot['donor_last_name'] ?? '',
        );

        // Guest checkout does not prove ownership of an existing registered account.
        if (! $user->is_guest || $user->getAttribute('deleted_at') !== null) {
            return null;
        }

        return $user;
    }
}
