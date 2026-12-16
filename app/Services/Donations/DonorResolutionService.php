<?php

namespace App\Services\Donations;

use App\Models\PendingCheckout;
use App\Models\RecurringDonation;
use App\Models\User;
use App\Services\GuestUserService;
use Illuminate\Support\Arr;
use RuntimeException;
use Stripe\Checkout\Session;

class DonorResolutionService
{
    private const SNAPSHOT_FIELDS = [
        'donor_first_name', 'donor_last_name', 'donor_email', 'donor_place_of_residence',
        'donor_address', 'donor_postal_code', 'donor_country', 'donor_type',
        'donor_company_name', 'billing_address', 'billing_postal_code', 'billing_city', 'message',
    ];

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

        return $this->guest(
            $email,
            $snapshot['donor_first_name'] ?? $donorName,
            $snapshot['donor_last_name'] ?? '',
        );
    }

    public function guest(string $email, string $firstName, string $lastName): ?User
    {
        $user = $this->guests->findOrCreate($email, $firstName, $lastName);

        // Guest checkout does not prove ownership of an existing registered account.
        if (! $user->is_guest || $user->getAttribute('deleted_at') !== null) {
            return null;
        }

        return $user;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, string|null>
     */
    public function snapshot(array $data): array
    {
        return Arr::only($data, self::SNAPSHOT_FIELDS);
    }

    /** @return array<string, string|null> */
    public function recurringSnapshot(RecurringDonation $recurring, ?PendingCheckout $pending, bool $isInitialPayment): array
    {
        if ($isInitialPayment && ! empty($pending->snapshot)) {
            return $this->snapshot($pending->snapshot);
        }

        $user = $recurring->user;
        $previous = $pending?->snapshot;
        if (! is_array($previous) || $previous === []) {
            $previous = $recurring->donations()->withTrashed()->latest('id')->first()?->getAttributes() ?? [];
        }

        if ($user !== null && ! $user->is_guest) {
            $snapshot = [
                'donor_first_name' => $user->first_name ?: (explode(' ', trim((string) $user->name), 2)[0] ?: ($previous['donor_first_name'] ?? null)),
                'donor_last_name' => $user->last_name ?: ((explode(' ', trim((string) $user->name), 2)[1] ?? null) ?: ($previous['donor_last_name'] ?? null)),
                'donor_email' => $user->email,
                'donor_country' => $user->country ?: ($previous['donor_country'] ?? null),
                'donor_type' => $user->donor_type ?: ($previous['donor_type'] ?? 'personal'),
                'donor_company_name' => $user->company_name ?: ($previous['donor_company_name'] ?? null),
                'message' => $isInitialPayment ? ($previous['message'] ?? null) : null,
            ];

            foreach (DonorProfileService::ADDRESS_FIELDS as $field => $column) {
                $snapshot[$field] = $user->getAttribute($column) ?: ($previous[$field] ?? null);
            }

            return $snapshot;
        }

        if (! $isInitialPayment) {
            $previous['message'] = null;
        }

        return $this->snapshot($previous);
    }
}
