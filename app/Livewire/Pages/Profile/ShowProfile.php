<?php

namespace App\Livewire\Pages\Profile;

use App\Livewire\Concerns\ProtectsAuthenticatedState;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Support\DonationCountries;
use App\Support\PersonalNames;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.dashboard'), Title('Profile')]
class ShowProfile extends Component
{
    use ProtectsAuthenticatedState;

    public string $name = '';

    public string $email = '';

    public string $initials = '';

    #[Locked]
    public bool $editingProfile = false;

    /** @var array<string, string> */
    public array $profile = [];

    public string $currentPassword = '';

    public ?string $profileMessage = null;

    public ?string $passwordMessage = null;

    #[Computed]
    public function emailChanged(): bool
    {
        $user = $this->currentUser()->fresh();
        abort_if($user === null, 403);

        $email = $this->profile['email'] ?? '';

        return strtolower(trim($email)) !== strtolower(trim($user->email));
    }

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
        $this->loadProfile($user);
        $this->editingProfile = request()->routeIs('dashboard.profile.edit');
        $this->profileMessage = session('profile_message');
    }

    public function saveProfile(): void
    {
        $user = $this->currentUser();
        if (isset($this->profile['email'])) {
            $this->profile['email'] = trim($this->profile['email']);
        }
        $current = $this->profileValues($user);
        $changed = array_filter(
            array_intersect_key($this->profile, $current),
            fn (mixed $value, string $field): bool => $field === 'email'
                ? $this->emailChanged()
                : (string) $value !== ($current[$field] ?? ''),
            ARRAY_FILTER_USE_BOTH,
        );

        $this->validate([
            'profile.first_name' => PersonalNames::rules(),
            'profile.last_name' => PersonalNames::rules(),
        ]);

        if ($changed === [] && $user->first_name !== null && $user->last_name !== null) {
            $this->profileMessage = 'There are no profile changes to save.';

            return;
        }

        $rules = [
            'profile.first_name' => PersonalNames::rules(),
            'profile.last_name' => PersonalNames::rules(),
            'profile.email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'profile.country' => ['nullable', Rule::in(array_keys(DonationCountries::options()))],
            'profile.donor_type' => ['nullable', Rule::in(['personal', 'business'])],
            'profile.company_name' => ['nullable', 'string', 'max:255'],
            'profile.residential_address' => ['nullable', 'string', 'max:255'],
            'profile.residential_postal_code' => ['nullable', 'string', 'max:50'],
            'profile.place_of_residence' => ['nullable', 'string', 'max:150'],
            'profile.billing_address' => ['nullable', 'string', 'max:255'],
            'profile.billing_postal_code' => ['nullable', 'string', 'max:50'],
            'profile.billing_city' => ['nullable', 'string', 'max:150'],
        ];

        $validationRules = array_intersect_key($rules, array_fill_keys(array_map(fn (string $field): string => 'profile.'.$field, array_keys($changed)), true));

        if (array_key_exists('email', $changed)) {
            $validationRules['currentPassword'] = ['required', 'current_password:web'];
        }

        $this->validate($validationRules, [
            'currentPassword.current_password' => 'The current password is incorrect.',
        ]);

        $attributes = [];
        foreach ($changed as $field => $value) {
            $value = trim((string) $value);
            $attributes[$field] = $value === '' ? null : $value;
        }

        if (($changed['donor_type'] ?? null) === 'personal') {
            $attributes['company_name'] = null;
        }

        if (array_key_exists('first_name', $changed) || array_key_exists('last_name', $changed) || $user->first_name === null || $user->last_name === null) {
            $firstName = trim((string) ($changed['first_name'] ?? $current['first_name']));
            $lastName = trim((string) ($changed['last_name'] ?? $current['last_name']));
            $attributes['first_name'] = $firstName;
            $attributes['last_name'] = $lastName;

            $attributes['name'] = PersonalNames::fullName($firstName, $lastName);
        }

        $user->forceFill($attributes)->save();

        if (array_key_exists('name', $attributes) || array_key_exists('email', $attributes)) {
            try {
                app(ActivityLogger::class)->log('user.profile_updated', $user->getKey(), $user);
            } catch (\Throwable $exception) {
                report($exception);
            }
        }

        $profileName = trim((string) $user->getAttribute('first_name').' '.(string) $user->getAttribute('last_name'));
        $this->name = $profileName !== '' ? $profileName : trim((string) $user->name);
        $this->email = (string) $user->email;
        $this->initials = $this->makeInitials($this->name, $this->email);
        $this->loadProfile($user);
        $this->currentPassword = '';
        $this->editingProfile = false;
        session()->flash('profile_message', 'Your profile has been updated.');
        $this->redirectRoute('dashboard.profile', navigate: true);
    }

    public function sendPasswordChangeLink(): void
    {
        $user = $this->currentUser();
        $status = Password::sendResetLink(['email' => $user->email]);

        $this->passwordMessage = __($status);
        if ($status !== Password::RESET_LINK_SENT) {
            $this->addError('passwordReset', __($status));
        } else {
            $this->resetValidation('passwordReset');
        }
    }

    private function currentUser(): User
    {
        $user = auth()->user();
        abort_unless($user instanceof User && ! $user->is_guest, 403);

        return $user;
    }

    /** @return array<string, string> */
    private function profileValues(User $user): array
    {
        $firstName = $user->first_name;
        $lastName = $user->last_name;

        if ($firstName === null && $lastName === null && $user->name !== $user->email) {
            $parts = preg_split('/\s+/u', trim((string) $user->name), 2) ?: [];
            if (isset($parts[1])) {
                [$firstName, $lastName] = $parts;
            }
        }

        return [
            'first_name' => $firstName ?? '',
            'last_name' => $lastName ?? '',
            'email' => (string) $user->email,
            'country' => (string) $user->getAttribute('country'),
            'donor_type' => (string) $user->getAttribute('donor_type'),
            'company_name' => (string) $user->getAttribute('company_name'),
            'residential_address' => (string) $user->getAttribute('residential_address'),
            'residential_postal_code' => (string) $user->getAttribute('residential_postal_code'),
            'place_of_residence' => (string) $user->getAttribute('place_of_residence'),
            'billing_address' => (string) $user->getAttribute('billing_address'),
            'billing_postal_code' => (string) $user->getAttribute('billing_postal_code'),
            'billing_city' => (string) $user->getAttribute('billing_city'),
        ];
    }

    private function loadProfile(User $user): void
    {
        $this->profile = $this->profileValues($user);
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
        $user = $this->currentUser();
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
            'countries' => DonationCountries::options(),
        ]);
    }
}
