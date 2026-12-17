<?php

use App\Mail\GuestAccountActivation;
use App\Models\Donation;
use App\Models\RecurringDonation;
use App\Models\User;
use App\Services\GuestActivationService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

function recoveryGuest(): User
{
    return User::factory()->create([
        'email' => 'recovery@example.test',
        'is_guest' => true,
        'password' => null,
        'email_verified_at' => null,
    ]);
}

function recoveryRegistration(): array
{
    return ['first_name' => 'Jane', 'last_name' => 'Donor', 'email' => 'recovery@example.test', 'password' => 'StrongPassword123!'];
}

it('replaces expired and still valid links without changing donation ownership', function (bool $expired): void {
    Mail::fake();
    $guest = recoveryGuest();
    $donation = Donation::factory()->create(['user_id' => $guest->id]);
    $recurring = RecurringDonation::query()->create([
        'user_id' => $guest->id,
        'amount' => 10,
        'status' => 'active',
        'stripe_customer_id' => 'cus_recovery',
        'stripe_subscription_id' => 'sub_recovery',
    ]);
    app(GuestActivationService::class)->send($guest);
    $original = Mail::sent(GuestAccountActivation::class)->last()->activationUrl;

    if ($expired) {
        $this->travel(31)->minutes();
        $this->get($original)->assertForbidden();
    } else {
        $this->get($original)->assertOk();
    }

    $this->post('/register', recoveryRegistration())->assertSessionHasErrors('email');
    $this->assertGuest();
    Mail::assertSent(GuestAccountActivation::class, 2);
    $replacement = Mail::sent(GuestAccountActivation::class)->last()->activationUrl;
    $this->get($original)->assertForbidden();
    $this->get($replacement)->assertOk();
    $this->post($replacement, [
        'first_name' => 'Jane',
        'last_name' => 'Donor',
        'password' => 'NewPassword123!',
        'password_confirmation' => 'NewPassword123!',
    ])->assertRedirect(route('login.show'));
    expect($guest->refresh()->is_guest)->toBeFalse()
        ->and(Hash::check('NewPassword123!', $guest->password))->toBeTrue()
        ->and($donation->refresh()->user_id)->toBe($guest->id);
    expect($recurring->refresh()->user_id)->toBe($guest->id)
        ->and($recurring->stripe_customer_id)->toBe('cus_recovery')
        ->and($recurring->stripe_subscription_id)->toBe('sub_recovery');
    $this->assertDatabaseCount('users', 1);
    $this->get($replacement)->assertForbidden();
})->with([true, false]);

it('does not alter or authenticate an existing registered account', function (): void {
    Mail::fake();
    $user = User::factory()->create(['email' => 'recovery@example.test']);
    $password = $user->password;
    $this->post('/register', recoveryRegistration())->assertSessionHasErrors('email');
    $this->assertGuest();
    expect($user->refresh()->password)->toBe($password);
    Mail::assertNothingSent();
    $this->assertDatabaseCount('users', 1);
});

it('limits repeated recovery emails', function (): void {
    Mail::fake();
    recoveryGuest();
    for ($attempt = 0; $attempt < 5; $attempt++) {
        $this->post('/register', recoveryRegistration())->assertSessionHasErrors('email');
    }
    Mail::assertSent(GuestAccountActivation::class, 3);
    $this->assertGuest();
});

it('registers a new account normally', function (): void {
    $this->post('/register', recoveryRegistration())->assertRedirect();
    $this->assertAuthenticated();
    $this->assertDatabaseCount('users', 1);
});
