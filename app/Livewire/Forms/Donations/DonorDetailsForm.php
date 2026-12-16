<?php

namespace App\Livewire\Forms\Donations;

use App\Models\User;
use App\Services\Donations\DonationDraftService;
use App\Support\DonationCountries;
use App\Support\PersonalNames;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Form;

class DonorDetailsForm extends Form
{
    public string $donorType = 'personal';

    public string $firstName = '';

    public string $lastName = '';

    public string $email = '';

    public string $country = '';

    public string $companyName = '';

    public bool $createAccount = false;

    /** @return array<string, array<mixed>> */
    protected function rules(): array
    {
        return [
            'donorType' => ['required', 'in:personal,business'],
            'firstName' => PersonalNames::rules(),
            'lastName' => PersonalNames::rules(),
            'email' => ['required', 'email', 'max:255'],
            'country' => ['required', 'string', Rule::in(array_keys(DonationCountries::options()))],
            'companyName' => [$this->donorType === 'business' ? 'required' : 'nullable', 'string', 'max:150'],
            'createAccount' => ['boolean'],
        ];
    }

    /** @param array<string, mixed> $draft */
    public function prefillProfile(?User $user, array $draft): void
    {
        $edited = $draft['_edited'] ?? [];

        if ($user !== null) {
            [$firstName, $lastName] = $this->profileNames($user);

            // Restore intentional draft edits instead of overwriting them on navigation.
            if (! DonationDraftService::hasFieldValue($draft, $edited, 'firstName')) {
                $this->firstName = $firstName;
            }
            if (! DonationDraftService::hasFieldValue($draft, $edited, 'lastName')) {
                $this->lastName = $lastName;
            }
            if (! DonationDraftService::hasFieldValue($draft, $edited, 'donorType')) {
                $this->donorType = (string) ($user->getAttribute('donor_type') ?: 'personal');
            }
            if (! DonationDraftService::hasFieldValue($draft, $edited, 'companyName')) {
                $this->companyName = (string) $user->getAttribute('company_name');
            }
        }

        if (! DonationDraftService::hasFieldValue($draft, $edited, 'country')) {
            $country = strtoupper(trim((string) $user?->getAttribute('country')));
            $this->country = array_key_exists($country, DonationCountries::options())
                ? $country
                : DonationCountries::detect();
        }

        $this->syncIdentity($user);
    }

    public function syncIdentity(?User $user): void
    {
        $this->firstName = trim($this->firstName);
        $this->lastName = trim($this->lastName);

        if ($user === null) {
            $this->email = Str::lower(trim($this->email));

            return;
        }

        // The account identity is authoritative, but donation names are editable.
        $this->email = $user->email;
        $this->createAccount = false;
    }

    /** @return array<string, string|null> */
    public function snapshot(?User $user): array
    {
        return [
            'donor_first_name' => $this->firstName,
            'donor_last_name' => $this->lastName,
            'donor_email' => $user->email ?? $this->email,
            'donor_country' => $this->country,
            'donor_type' => $this->donorType,
            'donor_company_name' => $this->donorType === 'business' ? $this->companyName : null,
        ];
    }

    /** @return array{string, string} */
    private function profileNames(?User $user): array
    {
        if ($user === null) {
            return ['', ''];
        }

        $firstName = trim((string) $user->getAttribute('first_name'));
        $lastName = trim((string) $user->getAttribute('last_name'));

        if ($user->first_name === null && $user->last_name === null && $user->name !== $user->email) {
            $parts = preg_split('/\s+/u', trim((string) $user->name), 2) ?: [];
            if (isset($parts[1])) {
                return [$parts[0], $parts[1]];
            }
        }

        return [$firstName, $lastName];
    }
}
