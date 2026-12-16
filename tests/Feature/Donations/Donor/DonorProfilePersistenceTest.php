<?php

use App\Livewire\Pages\Donate\CreateDonation;
use App\Livewire\Pages\Profile\ShowProfile;
use App\Models\User;
use App\Support\DonationCountries;
use Livewire\Livewire;

it('clears only explicitly edited address fields when saving a profile', function () {
    $user = User::factory()->create(['name' => 'Address Donor']);
    $user->forceFill([
        'residential_address' => 'Home street 1',
        'residential_postal_code' => '1000',
        'place_of_residence' => 'Brussels',
        'billing_address' => 'Work street 2',
        'billing_postal_code' => '2000',
        'billing_city' => 'Antwerp',
    ])->save();
    $this->actingAs($user);

    Livewire::test(CreateDonation::class)
        ->call('nextStep')
        ->set('billing.residentialAddress', '')
        ->set('saveProfile', true)
        ->call('nextStep')
        ->assertHasNoErrors();

    expect($user->refresh()->getAttribute('residential_address'))->toBeNull()
        ->and($user->getAttribute('residential_postal_code'))->toBe('1000')
        ->and($user->getAttribute('place_of_residence'))->toBe('Brussels')
        ->and($user->getAttribute('billing_address'))->toBe('Work street 2')
        ->and($user->getAttribute('billing_postal_code'))->toBe('2000')
        ->and($user->getAttribute('billing_city'))->toBe('Antwerp');
});

it('renders populated profile information from the database', function () {
    $user = User::factory()->create(['name' => 'Profile Donor']);
    $user->forceFill([
        'first_name' => 'Profile', 'last_name' => 'Details',
        'country' => 'NL', 'donor_type' => 'business', 'company_name' => 'Water Works',
        'residential_address' => 'Home street 1', 'residential_postal_code' => '1234AB',
        'place_of_residence' => 'Delft', 'billing_address' => 'Office road 9',
        'billing_postal_code' => '5678CD', 'billing_city' => 'Rotterdam',
    ])->save();
    $this->actingAs($user);

    Livewire::test(ShowProfile::class)
        ->assertSee('Profile Details')
        ->assertSee(DonationCountries::options()['NL'])
        ->assertSee('Business')
        ->assertSee('Water Works')
        ->assertSee('Home street 1')
        ->assertSee('Delft')
        ->assertSee('Office road 9')
        ->assertSee('Rotterdam');
});

it('persists and prefills company details without carrying them into personal donations', function () {
    $user = User::factory()->create(['name' => 'Business Donor']);
    $user->forceFill(['donor_type' => 'business', 'company_name' => 'Original Company'])->save();
    $this->actingAs($user);

    Livewire::test(CreateDonation::class)
        ->assertSet('donor.donorType', 'business')
        ->assertSet('donor.companyName', 'Original Company')
        ->call('nextStep')
        ->set('donor.companyName', 'Updated Company')
        ->set('saveProfile', true)
        ->call('nextStep')
        ->assertHasNoErrors();

    expect($user->refresh()->getAttribute('company_name'))->toBe('Updated Company');

    Livewire::test(CreateDonation::class)
        ->call('nextStep')
        ->set('donor.donorType', 'personal')
        ->assertSet('donor.companyName', 'Updated Company')
        ->set('donor.companyName', '')
        ->set('saveProfile', true)
        ->call('nextStep')
        ->assertHasNoErrors();

    expect($user->refresh()->getAttribute('company_name'))->toBeNull()
        ->and($user->getAttribute('donor_type'))->toBe('personal');
});

it('keeps residential and billing addresses independent', function () {
    $user = User::factory()->create(['name' => 'Address Donor']);
    $this->actingAs($user);

    Livewire::test(CreateDonation::class)
        ->call('nextStep')
        ->set('billing.residentialAddress', 'Home street 1')
        ->set('billing.residentialPostalCode', '1000')
        ->set('billing.residentialCity', 'Brussels')
        ->set('billing.address', 'Office road 9')
        ->set('billing.postalCode', '2000')
        ->set('billing.city', 'Antwerp')
        ->set('saveProfile', true)
        ->call('nextStep')
        ->assertHasNoErrors();

    expect($user->refresh()->getAttribute('residential_address'))->toBe('Home street 1')
        ->and($user->getAttribute('place_of_residence'))->toBe('Brussels')
        ->and($user->getAttribute('billing_address'))->toBe('Office road 9')
        ->and($user->getAttribute('billing_city'))->toBe('Antwerp');
});
