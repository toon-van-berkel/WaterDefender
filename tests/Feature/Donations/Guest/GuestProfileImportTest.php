<?php

use App\Models\Donation;
use App\Models\User;
use App\Services\GuestActivationService;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\URL;

it('imports only a reviewed eligible donation into a guest profile with explicit consent', function () {
    $user = User::factory()->create(['name' => 'Guest Donor', 'is_guest' => true, 'password' => null]);
    $user->forceFill(['first_name' => 'Guest', 'last_name' => 'Donor', 'country' => 'BE'])->save();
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
    $this->get($url)->assertOk()->assertDontSee('Reviewed Company')->assertDontSee('Office road 9');
    $snapshot = Arr::only($donation->fresh()->getAttributes(), [
        'donor_first_name', 'donor_last_name', 'donor_email', 'donor_place_of_residence',
        'donor_address', 'donor_postal_code', 'donor_country', 'donor_type',
        'donor_company_name', 'billing_address', 'billing_postal_code', 'billing_city',
    ]);
    $token = hash_hmac('sha256', $donation->id.'|'.json_encode($snapshot, JSON_THROW_ON_ERROR), (string) config('app.key'));

    $this->post($url, [
        'first_name' => 'Guest', 'last_name' => 'Donor', 'password' => 'StrongPassword123!', 'password_confirmation' => 'StrongPassword123!',
        'import_donor_information' => '1', 'donation_id' => $donation->id, 'import_token' => $token,
    ])->assertRedirect(route('login.show'));

    expect($user->refresh()->getAttribute('first_name'))->toBe('Guest')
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

    $this->post($url, ['first_name' => 'Guest', 'last_name' => 'Donor', 'password' => 'StrongPassword123!', 'password_confirmation' => 'StrongPassword123!'])
        ->assertRedirect(route('login.show'));

    expect($user->refresh()->getAttribute('first_name'))->toBe('Guest')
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
        'first_name' => 'Guest', 'last_name' => 'Donor', 'password' => 'StrongPassword123!', 'password_confirmation' => 'StrongPassword123!',
        'import_donor_information' => '1', 'donation_id' => $donation->id, 'import_token' => 'forged',
    ])->assertForbidden();

    expect($guest->refresh()->is_guest)->toBeTrue();
});
