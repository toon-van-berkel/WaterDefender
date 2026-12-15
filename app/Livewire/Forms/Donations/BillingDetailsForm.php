<?php

namespace App\Livewire\Forms\Donations;

use App\Models\User;
use Livewire\Form;

class BillingDetailsForm extends Form
{
    public string $address = '';

    public string $postalCode = '';

    public string $city = '';

    public string $residentialAddress = '';

    public string $residentialPostalCode = '';

    public string $residentialCity = '';

    public bool $sameAsResidence = false;

    public string $donationMessage = '';

    /** @param array<string, mixed> $draft */
    public function prefillProfile(?User $user, array $draft): void
    {
        if ($user === null) {
            return;
        }

        $profile = [];
        $edited = $draft['_edited'] ?? [];

        foreach ([
            'address' => 'billing_address',
            'postalCode' => 'billing_postal_code',
            'city' => 'billing_city',
            'residentialAddress' => 'residential_address',
            'residentialPostalCode' => 'residential_postal_code',
            'residentialCity' => 'place_of_residence',
        ] as $field => $column) {
            if (! array_key_exists($field, $draft)
                || (($draft[$field] ?? '') === '' && ! in_array($field, $edited, true))) {
                $profile[$field] = (string) $user->getAttribute($column);
            }
        }

        $this->fill($profile);
    }

    /** @return array<string, string> */
    public function snapshot(): array
    {
        return [
            'donor_address' => $this->residentialAddress,
            'donor_postal_code' => $this->residentialPostalCode,
            'donor_place_of_residence' => $this->residentialCity,
            'billing_address' => $this->sameAsResidence ? $this->residentialAddress : $this->address,
            'billing_postal_code' => $this->sameAsResidence ? $this->residentialPostalCode : $this->postalCode,
            'billing_city' => $this->sameAsResidence ? $this->residentialCity : $this->city,
            'message' => $this->donationMessage,
        ];
    }

    /** @return array<string, list<string>> */
    protected function rules(): array
    {
        $residential = $this->sameAsResidence ? 'required' : 'nullable';

        return [
            'address' => ['nullable', 'string', 'max:255'],
            'postalCode' => ['nullable', 'string', 'max:20'],
            'city' => ['nullable', 'string', 'max:150'],
            'residentialAddress' => [$residential, 'string', 'max:255'],
            'residentialPostalCode' => [$residential, 'string', 'max:20'],
            'residentialCity' => [$residential, 'string', 'max:150'],
            'sameAsResidence' => ['boolean'],
            'donationMessage' => ['nullable', 'string', 'max:500'],
        ];
    }
}
