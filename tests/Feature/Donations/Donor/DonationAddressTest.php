<?php

use App\Livewire\Pages\Donate\CreateDonation;
use App\Models\User;
use App\Support\DonationCountries;
use Livewire\Livewire;

it('prefills profile addresses and prefers the saved country over location', function () {
    $user = User::factory()->create(['name' => 'Test Donor']);
    $user->forceFill([
        'country' => 'BE',
        'residential_address' => 'Residential street 1',
        'residential_postal_code' => '1000',
        'place_of_residence' => 'Brussels',
        'billing_address' => 'Billing street 2',
        'billing_postal_code' => '1001',
        'billing_city' => 'Brussels',
    ])->save();
    $this->actingAs($user);

    Livewire::test(CreateDonation::class)
        ->assertSet('donor.country', 'BE')
        ->assertSet('billing.residentialAddress', 'Residential street 1')
        ->assertSet('billing.residentialCity', 'Brussels')
        ->assertSet('billing.address', 'Billing street 2');
});

it('uses only the country code from the location header as a default', function () {
    request()->headers->set('CF-IPCountry', 'DE');
    expect(DonationCountries::detect())->toBe('DE');
});

it('saves residential and effective billing addresses only with explicit profile consent', function () {
    $user = User::factory()->create(['name' => 'Test Donor']);
    $this->actingAs($user);

    $component = Livewire::test(CreateDonation::class)
        ->call('nextStep')
        ->set('donor.country', 'BE')
        ->set('billing.residentialAddress', 'Example street 10')
        ->set('billing.residentialPostalCode', '1000')
        ->set('billing.residentialCity', 'Brussels')
        ->set('billing.sameAsResidence', true)
        ->call('nextStep')
        ->assertHasNoErrors();

    expect($user->refresh()->getAttribute('billing_address'))->toBeNull();

    $component->call('previousStep')
        ->set('saveProfile', true)
        ->call('nextStep')
        ->assertHasNoErrors();

    expect($user->refresh()->getAttribute('residential_address'))->toBe('Example street 10');
    expect($user->getAttribute('billing_address'))->toBe('Example street 10');
    expect($user->getAttribute('billing_postal_code'))->toBe('1000');
    expect($user->getAttribute('billing_city'))->toBe('Brussels');
    expect($user->getAttribute('country'))->toBe('BE');
});

it('requires a complete residential address when it is also used for billing', function () {
    $this->actingAs(User::factory()->create(['name' => 'Test Donor']));

    Livewire::test(CreateDonation::class)
        ->call('nextStep')
        ->set('billing.sameAsResidence', true)
        ->call('nextStep')
        ->assertHasErrors(['billing.residentialAddress', 'billing.residentialPostalCode', 'billing.residentialCity'])
        ->assertSet('step', 2);
});
