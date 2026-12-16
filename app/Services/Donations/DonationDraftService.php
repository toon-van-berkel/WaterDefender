<?php

namespace App\Services\Donations;

use Illuminate\Support\Arr;

class DonationDraftService
{
    /**
     * @param  array<string, mixed>  $draft
     * @param  list<string>  $edited
     */
    public static function hasFieldValue(array $draft, array $edited, string $field): bool
    {
        return array_key_exists($field, $draft)
            && (($draft[$field] ?? '') !== '' || in_array($field, $edited, true));
    }

    private const RETENTION_MINUTES = 30;

    // Only persist the intended form state, not arbitrary Livewire properties.
    private const FIELDS = [
        'step',
        'amount',
        'frequency',
        'currency',
        'donorType',
        'firstName',
        'lastName',
        'email',
        'country',
        'companyName',
        'billingAddressOpen',
        'residentialAddressOpen',
        'residentialAddress',
        'residentialPostalCode',
        'residentialCity',
        'sameAsResidence',
        'address',
        'postalCode',
        'city',
        'messageOpen',
        'donationMessage',
        'createAccount',
    ];

    /**
     * @return array<string, mixed>
     */
    public function load(): array
    {
        $draft = session()->get($this->key());

        if (! is_array($draft)) {
            return [];
        }

        $expiresAt = $draft['_expires_at'] ?? null;

        if (is_numeric($expiresAt) && $expiresAt < now()->timestamp) {
            session()->forget($this->key());

            return [];
        }

        if (! is_numeric($expiresAt)) {
            $draft['_expires_at'] = now()->addMinutes(self::RETENTION_MINUTES)->timestamp;
            session()->put($this->key(), $draft);
        }

        $data = Arr::only($draft, self::FIELDS);

        if (isset($draft['_edited']) && is_array($draft['_edited'])) {
            $data['_edited'] = array_values(array_filter($draft['_edited'], 'is_string'));
        }

        return $data;
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  list<string>  $edited
     */
    public function save(array $data, array $edited = []): void
    {
        $data = Arr::only($data, self::FIELDS);
        $edited = array_values(array_unique(array_filter($edited, static fn (string $field): bool => in_array($field, self::FIELDS, true))));
        $current = session()->get($this->key());

        // Changed form data must not be cleared by an older payment result.
        if (is_array($current) && Arr::only($current, self::FIELDS) === $data && ($current['_edited'] ?? []) === $edited) {
            $current['_expires_at'] = now()->addMinutes(self::RETENTION_MINUTES)->timestamp;
            session()->put($this->key(), $current);

            return;
        }

        // Navigation alone does not change the payment's donor snapshot or amount.
        $navigation = ['step', 'billingAddressOpen', 'residentialAddressOpen', 'messageOpen'];
        $sessionId = is_array($current) ? ($current['checkout_session_id'] ?? null) : null;

        if (is_string($sessionId)
            && Arr::except(Arr::only($current, self::FIELDS), $navigation) === Arr::except($data, $navigation)) {
            $data['checkout_session_id'] = $sessionId;
        }

        if ($edited !== []) {
            $data['_edited'] = $edited;
        }

        $data['_expires_at'] = now()->addMinutes(self::RETENTION_MINUTES)->timestamp;

        session()->put($this->key(), $data);
    }

    public function rememberCheckout(string $sessionId): void
    {
        session()->put($this->key().'.checkout_session_id', $sessionId);
        $this->allowResult($sessionId);
    }

    public function allowResult(string $sessionId): void
    {
        $allowed = session()->get($this->accessKey(), []);
        $allowed = is_array($allowed) ? $allowed : [];

        // Keep recent results accessible without granting access to arbitrary Stripe IDs.
        session()->put($this->accessKey(), array_slice(array_values(array_unique([...$allowed, $sessionId])), -20));
    }

    public function canViewResult(string $sessionId): bool
    {
        $allowed = session()->get($this->accessKey(), []);

        return is_array($allowed) && in_array($sessionId, $allowed, true);
    }

    public function clearCompleted(string $sessionId): void
    {
        if (session()->get($this->key().'.checkout_session_id') === $sessionId) {
            session()->forget($this->key());
        }
    }

    public function checkoutScope(): string
    {
        // Never store the raw browser session identifier in the database.
        return hash_hmac('sha256', session()->getId().'|'.(auth()->id() ?? 'guest'), (string) config('app.key'));
    }

    private function accessKey(): string
    {
        return 'donation.checkout_access.'.(auth()->id() ?? 'guest');
    }

    private function key(): string
    {
        return 'donation.draft.'.(auth()->id() ?? 'guest');
    }
}
