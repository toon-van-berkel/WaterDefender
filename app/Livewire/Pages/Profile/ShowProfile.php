<?php

namespace App\Livewire\Pages\Profile;

use App\Models\User;
use App\Support\DonationCountries;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.dashboard'), Title('Profile')]
class ShowProfile extends Component
{
    public string $name = '';

    public string $email = '';

    public string $initials = '';

    public bool $isPublic = false;

    public function mount(): void
    {
        $user = auth()->user();

        if ($user === null) {
            return;
        }

        $profileName = trim(
            trim((string) $user->getAttribute('first_name')).' '.trim((string) $user->getAttribute('last_name')),
        );
        $this->name = $profileName !== '' ? $profileName : trim((string) $user->name);
        $this->email = trim((string) $user->email);
        $this->initials = $this->makeInitials($this->name, $this->email);
    }

    protected function makeInitials(string $name, string $email): string
    {
        $parts = preg_split('/\s+/', trim($name), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        if (count($parts) >= 2) {
            return mb_strtoupper(mb_substr($parts[0], 0, 1).mb_substr($parts[array_key_last($parts)], 0, 1));
        }

        if (count($parts) === 1) {
            return mb_strtoupper(mb_substr($parts[0], 0, 1));
        }

        $email = trim($email);

        if ($email === '') {
            return '';
        }

        return mb_strtoupper(mb_substr($email, 0, 1).'@'.mb_substr($email, -1));
    }

    public function render(): View
    {
        $user = auth()->user();
        abort_unless($user instanceof User && ! $user->is_guest, 403);
        $country = (string) $user->getAttribute('country');

        return view('pages.profile.show', [
            'countryName' => DonationCountries::options()[$country] ?? '',
            'donorType' => (string) $user->getAttribute('donor_type'),
            'companyName' => (string) $user->getAttribute('company_name'),
            'residentialAddress' => (string) $user->getAttribute('residential_address'),
            'residentialPostalCode' => (string) $user->getAttribute('residential_postal_code'),
            'residentialCity' => (string) $user->getAttribute('place_of_residence'),
            'billingAddress' => (string) $user->getAttribute('billing_address'),
            'billingPostalCode' => (string) $user->getAttribute('billing_postal_code'),
            'billingCity' => (string) $user->getAttribute('billing_city'),
        ]);
    }
}
