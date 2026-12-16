<?php

use App\Livewire\Pages\Donate\CreateDonation;
use App\Models\User;
use Illuminate\Support\Facades\Session;
use Livewire\Livewire;

it('falls back from empty drafts to saved profile information', function () {
    $user = User::factory()->create(['name' => 'Draft Fallback']);
    $user->forceFill([
        'first_name' => 'Saved',
        'last_name' => 'Donor',
        'country' => 'BE',
        'residential_address' => 'Home street 1',
        'residential_postal_code' => '1000',
        'place_of_residence' => 'Brussels',
        'billing_address' => 'Work street 2',
        'billing_postal_code' => '2000',
        'billing_city' => 'Antwerp',
    ])->save();
    $this->actingAs($user);
    Session::put('donation.draft.'.$user->id, [
        'firstName' => '', 'lastName' => '', 'country' => '',
        'residentialAddress' => '', 'residentialPostalCode' => '', 'residentialCity' => '',
        'address' => '', 'postalCode' => '', 'city' => '',
    ]);

    Livewire::test(CreateDonation::class)
        ->assertSet('donor.firstName', 'Saved')
        ->assertSet('donor.lastName', 'Donor')
        ->assertSet('donor.country', 'BE')
        ->assertSet('billing.residentialAddress', 'Home street 1')
        ->assertSet('billing.residentialCity', 'Brussels')
        ->assertSet('billing.address', 'Work street 2')
        ->assertSet('billing.city', 'Antwerp');
});

it('preserves an explicitly cleared field in a saved draft', function () {
    $user = User::factory()->create(['name' => 'Draft Fallback']);
    $user->forceFill(['first_name' => 'Saved'])->save();
    $this->actingAs($user);
    Session::put('donation.draft.'.$user->id, [
        'firstName' => '',
        '_edited' => ['firstName'],
    ]);

    Livewire::test(CreateDonation::class)
        ->assertSet('donor.firstName', '')
        ->assertSet('step', 1);
});
