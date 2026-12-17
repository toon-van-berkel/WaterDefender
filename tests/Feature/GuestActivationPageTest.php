<?php

use App\Models\Donation;
use App\Models\User;
use App\Services\GuestActivationService;
use Illuminate\Support\Facades\URL;

it('activates with entered names without showing donation information', function () {
    $user = User::factory()->unverified()->create([
        'name' => 'Guest',
        'first_name' => null,
        'last_name' => null,
        'is_guest' => true,
        'password' => null,
    ]);
    Donation::create([
        'user_id' => $user->id,
        'amount' => '10.00',
        'type' => 'one_time',
        'payment_method' => 'ideal',
        'stripe_checkout_session_id' => 'cs_page_review',
        'stripe_payment_intent_id' => 'pi_page_review',
        'donor_first_name' => 'Alexandra',
        'donor_last_name' => 'Review',
        'donor_email' => $user->email,
        'donor_country' => 'NL',
        'donor_type' => 'personal',
        'donor_company_name' => null,
    ]);
    $url = URL::temporarySignedRoute('guest.activate.show', now()->addMinutes(30), [
        'user' => $user->id,
        'emailHash' => GuestActivationService::emailHash($user),
    ]);

    $this->get($url)
        ->assertOk()
        ->assertSeeInOrder(['Activate your account', 'Confirm password', 'Activate account'])
        ->assertSee('name="first_name"', false)
        ->assertSee('name="last_name"', false)
        ->assertDontSee('Import donation information into my profile')
        ->assertDontSee('Review donation information')
        ->assertDontSee('Alexandra Review');

    $this->post($url, [
        'first_name' => 'Jane',
        'last_name' => 'Donor',
        'password' => 'StrongPassword123!',
        'password_confirmation' => 'DifferentPassword123!',
    ])->assertSessionHasErrors('password');

    expect($user->refresh()->is_guest)->toBeTrue();

    $this->post($url, [
        'first_name' => 'Jane',
        'last_name' => 'Donor',
        'password' => 'StrongPassword123!',
        'password_confirmation' => 'StrongPassword123!',
    ])->assertRedirect(route('login.show'));

    expect($user->refresh()->is_guest)->toBeFalse()
        ->and($user->first_name)->toBe('Jane')
        ->and($user->last_name)->toBe('Donor');
});

it('requires stored names when activating without name fields', function () {
    $user = User::factory()->unverified()->create([
        'name' => 'Guest',
        'first_name' => null,
        'last_name' => null,
        'is_guest' => true,
        'password' => null,
    ]);
    $url = URL::temporarySignedRoute('guest.activate.show', now()->addMinutes(30), [
        'user' => $user->id,
        'emailHash' => GuestActivationService::emailHash($user),
    ]);

    $this->post($url, [
        'password' => 'StrongPassword123!',
        'password_confirmation' => 'StrongPassword123!',
    ])->assertSessionHasErrors(['first_name', 'last_name']);

    expect($user->refresh()->is_guest)->toBeTrue();
});
