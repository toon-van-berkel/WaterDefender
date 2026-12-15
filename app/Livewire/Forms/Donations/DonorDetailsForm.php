<?php

namespace App\Livewire\Forms\Donations;

use App\Models\User;
use App\Support\DonationCountries;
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

    /** @return array<string, list<string>> */
    protected function rules(): array
    {
        return [
            'donorType' => ['required', 'in:personal,business'],
            'firstName' => ['required', 'string', 'max:100'],
            'lastName' => ['required', 'string', 'max:100'],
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
            if (! $this->hasDraftValue($draft, $edited, 'firstName')) {
                $this->firstName = $firstName;
            }
            if (! $this->hasDraftValue($draft, $edited, 'lastName')) {
                $this->lastName = $lastName;
            }
            if (! $this->hasDraftValue($draft, $edited, 'donorType')) {
                $this->donorType = (string) ($user->getAttribute('donor_type') ?: 'personal');
            }
            if (! $this->hasDraftValue($draft, $edited, 'companyName')) {
                $this->companyName = (string) $user->getAttribute('company_name');
            }
        }

        if (! $this->hasDraftValue($draft, $edited, 'country')) {
            $country = strtoupper(trim((string) $user?->getAttribute('country')));
            $this->country = array_key_exists($country, DonationCountries::options())
                ? $country
                : DonationCountries::detect();
        }

        $this->syncIdentity($user);
    }

    /**
     * @param  array<string, mixed>  $draft
     * @param  list<string>  $edited
     */
    private function hasDraftValue(array $draft, array $edited, string $field): bool
    {
        return array_key_exists($field, $draft)
            && (($draft[$field] ?? '') !== '' || in_array($field, $edited, true));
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

        $name = preg_split('/\s+/', trim((string) $user->name), 2) ?: [];
        $firstName = trim((string) $user->getAttribute('first_name'));
        $lastName = trim((string) $user->getAttribute('last_name'));

        return [
            $firstName !== '' ? $firstName : ($name[0] ?? ''),
            $lastName !== '' ? $lastName : ($name[1] ?? ''),
        ];
    }
}
