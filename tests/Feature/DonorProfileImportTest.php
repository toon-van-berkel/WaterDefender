<?php

use App\Livewire\Pages\Donate\CreateDonation;
use App\Livewire\Pages\Profile\ShowProfile;
use App\Models\Donation;
use App\Models\User;
use App\Services\GuestActivationService;
use App\Support\DonationCountries;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;

it('keeps fresh user and donation schemas aligned without a duplicate residential city', function () {
    foreach ([
        'first_name', 'last_name', 'place_of_residence', 'country', 'donor_type', 'company_name',
        'residential_address', 'residential_postal_code', 'billing_address', 'billing_postal_code', 'billing_city',
    ] as $column) {
        expect(Schema::hasColumn('users', $column))->toBeTrue();
    }

    expect(Schema::hasColumn('users', 'residential_city'))->toBeFalse();
    expect(Schema::hasColumn('donations', 'donor_company_name'))->toBeTrue();
});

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

it('imports only a reviewed eligible donation into a guest profile with explicit consent', function () {
    $user = User::factory()->create(['name' => 'Guest Donor', 'is_guest' => true, 'password' => null]);
    $user->forceFill(['first_name' => 'Existing', 'country' => 'BE'])->save();
    $donation = Donation::create([
        'user_id' => $user->id, 'amount' => '10.00', 'type' => 'one_time', 'payment_method' => 'ideal',
        'stripe_checkout_session_id' => 'cs_import_ok', 'stripe_payment_intent_id' => 'pi_import_ok',
        'donor_first_name' => 'Reviewed', 'donor_last_name' => 'Donor', 'donor_email' => $user->email,
        'donor_country' => 'NL', 'donor_type' => 'business', 'donor_company_name' => 'Reviewed Company',
        'donor_address' => 'Home street 1', 'donor_postal_code' => '1234AB',
        'donor_place_of_residence' => 'Delft', 'billing_address' => 'Office road 9',
        'billing_postal_code' => '5678CD', 'billing_city' => 'Rotterdam',
    ]);
    $url = URL::temporarySignedRoute('guest.activate.show', now()->addMinutes(30), [
        'user' => $user->id,
        'emailHash' => GuestActivationService::emailHash($user),
    ]);
    $review = $this->get($url)->assertOk()->assertSee('Reviewed Company')->assertSee('Office road 9');
    preg_match('/name="import_token" value="([^"]+)"/', $review->getContent(), $token);

    $this->post($url, [
        'password' => 'StrongPassword123!', 'password_confirmation' => 'StrongPassword123!',
        'import_donor_information' => '1', 'donation_id' => $donation->id, 'import_token' => $token[1],
    ])->assertRedirect(route('login.show'));

    expect($user->refresh()->getAttribute('first_name'))->toBe('Existing')
        ->and($user->getAttribute('country'))->toBe('BE')
        ->and($user->name)->toBe('Guest Donor')
        ->and($user->getAttribute('company_name'))->toBe('Reviewed Company')
        ->and($user->getAttribute('place_of_residence'))->toBe('Delft')
        ->and($user->getAttribute('billing_city'))->toBe('Rotterdam')
        ->and(Donation::findOrFail($donation->id)->getAttribute('donor_company_name'))->toBe('Reviewed Company');
});

it('does not import guest donation information without consent', function () {
    $user = User::factory()->create(['name' => 'Guest Donor', 'is_guest' => true, 'password' => null]);
    Donation::create([
        'user_id' => $user->id, 'amount' => '10.00', 'type' => 'one_time', 'payment_method' => 'ideal',
        'stripe_checkout_session_id' => 'cs_import_no', 'stripe_payment_intent_id' => 'pi_import_no',
        'donor_first_name' => 'Reviewed', 'donor_last_name' => 'Donor', 'donor_email' => $user->email,
        'donor_country' => 'NL', 'donor_type' => 'personal',
    ]);
    $url = URL::temporarySignedRoute('guest.activate.show', now()->addMinutes(30), [
        'user' => $user->id,
        'emailHash' => GuestActivationService::emailHash($user),
    ]);

    $this->post($url, ['password' => 'StrongPassword123!', 'password_confirmation' => 'StrongPassword123!'])
        ->assertRedirect(route('login.show'));

    expect($user->refresh()->getAttribute('first_name'))->toBeNull()
        ->and($user->getAttribute('country'))->toBeNull();
});

it('does not expose another account donation through the activation review', function () {
    $guest = User::factory()->create(['name' => 'Guest Donor', 'is_guest' => true, 'password' => null]);
    $other = User::factory()->create();
    $donation = Donation::create([
        'user_id' => $other->id, 'amount' => '10.00', 'type' => 'one_time', 'payment_method' => 'ideal',
        'stripe_checkout_session_id' => 'cs_private', 'stripe_payment_intent_id' => 'pi_private',
        'donor_first_name' => 'Private', 'donor_last_name' => 'Snapshot', 'donor_email' => $other->email,
    ]);
    $url = URL::temporarySignedRoute('guest.activate.show', now()->addMinutes(30), [
        'user' => $guest->id,
        'emailHash' => GuestActivationService::emailHash($guest),
    ]);

    $this->get($url)->assertOk()->assertDontSee('Private Snapshot')->assertDontSee('import_donor_information');
    $this->post($url, [
        'password' => 'StrongPassword123!', 'password_confirmation' => 'StrongPassword123!',
        'import_donor_information' => '1', 'donation_id' => $donation->id, 'import_token' => 'forged',
    ])->assertForbidden();

    expect($guest->refresh()->is_guest)->toBeTrue();
});
