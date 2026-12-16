<?php

namespace App\Services\Donations;

use App\Models\User;

class DonorProfileService
{
    public const ADDRESS_FIELDS = [
        'donor_address' => 'residential_address',
        'donor_postal_code' => 'residential_postal_code',
        'donor_place_of_residence' => 'place_of_residence',
        'billing_address' => 'billing_address',
        'billing_postal_code' => 'billing_postal_code',
        'billing_city' => 'billing_city',
    ];

    /**
     * @param  array<string, string|null>  $snapshot
     * @param  list<string>  $editedAddressFields
     */
    public function update(User $user, array $snapshot, array $editedAddressFields = [], bool $preserveName = false): void
    {
        abort_if($user->is_guest || $user->getAttribute('deleted_at') !== null, 403);

        $firstName = trim((string) ($snapshot['donor_first_name'] ?? ''));
        $lastName = trim((string) ($snapshot['donor_last_name'] ?? ''));
        $attributes = [
            'first_name' => $firstName,
            'last_name' => $lastName,
            'name' => $preserveName && trim((string) $user->name) !== ''
                ? $user->name
                : trim($firstName.' '.$lastName),
            'country' => $snapshot['donor_country'] ?? null,
            'donor_type' => $snapshot['donor_type'] ?? 'personal',
            'company_name' => ($snapshot['donor_type'] ?? 'personal') === 'business'
                ? (($snapshot['donor_company_name'] ?? '') ?: null)
                : null,
        ];

        foreach (self::ADDRESS_FIELDS as $snapshotKey => $column) {
            if (in_array($snapshotKey, $editedAddressFields, true)) {
                $value = trim((string) ($snapshot[$snapshotKey] ?? ''));
                $attributes[$column] = $value === '' ? null : $value;
            }
        }

        $user->forceFill($attributes)->save();
    }

    /** @param array<string, string|null> $snapshot */
    public function import(User $user, array $snapshot): void
    {
        abort_if($user->is_guest || $user->getAttribute('deleted_at') !== null, 403);

        $profileSnapshot = [
            'donor_first_name' => $user->getAttribute('first_name') ?: ($snapshot['donor_first_name'] ?? ''),
            'donor_last_name' => $user->getAttribute('last_name') ?: ($snapshot['donor_last_name'] ?? ''),
            'donor_country' => $user->getAttribute('country') ?: ($snapshot['donor_country'] ?? null),
            'donor_type' => $user->getAttribute('donor_type') ?: ($snapshot['donor_type'] ?? 'personal'),
            'donor_company_name' => $user->getAttribute('company_name') ?: ($snapshot['donor_company_name'] ?? null),
        ];

        foreach (self::ADDRESS_FIELDS as $field => $column) {
            if (! $user->getAttribute($column)) {
                $profileSnapshot[$field] = $snapshot[$field] ?? null;
            }
        }

        $this->update($user, $profileSnapshot, array_values(array_intersect(array_keys(self::ADDRESS_FIELDS), array_keys($profileSnapshot))), true);
    }
}
