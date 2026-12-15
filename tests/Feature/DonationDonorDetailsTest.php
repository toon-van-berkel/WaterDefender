<?php

use App\Livewire\Pages\Donate\CreateDonation;
use App\Models\User;
use Illuminate\Support\Facades\Session;
use Livewire\Livewire;

it('prefills an authenticated profile and always presents the donor review step', function () {
    $user = User::factory()->create(['name' => 'Original Donor']);
    $user->forceFill(['first_name' => 'Original', 'last_name' => 'Donor'])->save();
    $this->actingAs($user);

    Livewire::test(CreateDonation::class)
        ->assertSet('donor.firstName', 'Original')
        ->assertSet('donor.lastName', 'Donor')
        ->assertSet('donor.email', $user->email)
        ->call('nextStep')
        ->assertSet('step', 2)
        ->set('donor.firstName', 'Corrected')
        ->set('donor.email', 'other@example.com')
        ->set('billing.address', 'Example street 10')
        ->set('billing.postalCode', '1234AB')
        ->set('billing.city', 'Rotterdam')
        ->set('billing.donationMessage', 'Thank you')
        ->call('nextStep')
        ->assertHasNoErrors()
        ->assertSet('step', 3)
        ->assertSet('donor.firstName', 'Corrected')
        ->assertSet('donor.email', $user->email)
        ->call('previousStep')
        ->assertSet('step', 2);

    expect($user->refresh()->name)->toBe('Original Donor');
    expect(Session::get('donation.draft.'.$user->id.'.city'))->toBe('Rotterdam');
    expect(Session::get('donation.draft.'.$user->id.'.donationMessage'))->toBe('Thank you');

    Livewire::test(CreateDonation::class)
        ->assertSet('donor.firstName', 'Corrected')
        ->assertSet('step', 1);
});

it('updates only the current authenticated profile name when explicitly requested', function () {
    $user = User::factory()->create(['name' => 'Original Donor']);
    $this->actingAs($user);
    $email = $user->email;

    Livewire::test(CreateDonation::class)
        ->call('nextStep')
        ->set('donor.firstName', 'Updated')
        ->set('donor.lastName', 'Donor')
        ->set('donor.email', 'other@example.com')
        ->set('saveProfile', true)
        ->call('nextStep')
        ->assertHasNoErrors()
        ->assertSet('step', 3)
        ->assertSet('saveProfile', false);

    $user->refresh();
    expect($user->name)->toBe('Updated Donor');
    expect($user->getAttribute('first_name'))->toBe('Updated');
    expect($user->getAttribute('last_name'))->toBe('Donor');
    expect($user->email)->toBe($email);
});

it('does not update a registered account when a guest submits the same email', function () {
    $user = User::factory()->create(['name' => 'Original Donor']);

    Livewire::test(CreateDonation::class)
        ->call('nextStep')
        ->set('donor.firstName', 'Other')
        ->set('donor.lastName', 'Person')
        ->set('donor.email', $user->email)
        ->set('donor.country', 'NL')
        ->set('saveProfile', true)
        ->call('nextStep')
        ->assertHasNoErrors()
        ->assertSet('step', 3);

    expect($user->refresh()->name)->toBe('Original Donor');
});
