<?php

use App\Livewire\Pages\Profile\ShowProfile;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Livewire\Livewire;

function resetPasswordPayload(string $email, string $token): array
{
    return [
        'email' => $email,
        'token' => $token,
        'password' => 'NewPassword123!',
        'password_confirmation' => 'NewPassword123!',
    ];
}

it('sends a reset link only to the signed in profile owner', function () {
    Notification::fake();
    $user = User::factory()->create();

    Livewire::actingAs($user)->test(ShowProfile::class)
        ->call('sendPasswordChangeLink')
        ->assertSet('passwordMessage', trans(Password::RESET_LINK_SENT));

    Notification::assertSentTo($user, ResetPassword::class);
});

it('opens and completes the emailed reset while signed in', function () {
    $user = User::factory()->create();
    $token = Password::broker()->createToken($user);

    $this->actingAs($user)->get(route('password.reset', ['token' => $token, 'email' => $user->email]))
        ->assertOk()->assertSee('Choose a new password');
    $this->post(route('password.update'), resetPasswordPayload($user->email, $token))
        ->assertRedirect('/login')->assertSessionHas('status', trans(Password::PASSWORD_RESET));

    expect(Hash::check('NewPassword123!', $user->fresh()->password))->toBeTrue();
    $this->assertGuest();
    $this->get(route('login.show'))->assertOk()->assertSee(trans(Password::PASSWORD_RESET));
});

it('completes a guest reset and rejects reuse of the token', function () {
    $user = User::factory()->create();
    $token = Password::broker()->createToken($user);
    $payload = resetPasswordPayload($user->email, $token);

    $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))->assertOk();
    $this->post(route('password.update'), $payload)->assertRedirect('/login');
    expect(Hash::check('NewPassword123!', $user->fresh()->password))->toBeTrue();
    $this->assertGuest();

    $this->from(route('password.reset', ['token' => $token, 'email' => $user->email]))
        ->post(route('password.update'), $payload)->assertSessionHasErrors('email');
});

it('rejects invalid and expired reset tokens', function (bool $expired) {
    $user = User::factory()->create();
    $token = Password::broker()->createToken($user);
    if ($expired) {
        $this->travel(61)->minutes();
    }

    $this->from('/forgot-password')->post(route('password.update'),
        resetPasswordPayload($user->email, $expired ? $token : 'invalid-token')
    )->assertSessionHasErrors('email');

    expect(Hash::check('password', $user->fresh()->password))->toBeTrue();
})->with([false, true]);

it('requires explicit confirmation to reset a different account while signed in', function () {
    $signedIn = User::factory()->create();
    $recipient = User::factory()->create();
    $token = Password::broker()->createToken($recipient);
    $payload = resetPasswordPayload($recipient->email, $token);
    $url = route('password.reset', ['token' => $token, 'email' => $recipient->email]);

    $this->actingAs($signedIn)->get($url)->assertOk()->assertSee('different account');
    $this->from($url)->post(route('password.update'), $payload)
        ->assertSessionHasErrors('confirm_different_account');
    expect(Hash::check('password', $recipient->fresh()->password))->toBeTrue();

    $this->post(route('password.update'), $payload + ['confirm_different_account' => '1'])
        ->assertRedirect('/login');
    expect(Hash::check('NewPassword123!', $recipient->fresh()->password))->toBeTrue()
        ->and(Hash::check('password', $signedIn->fresh()->password))->toBeTrue();
});

it('does not disclose whether an email belongs to an account and throttles requests', function () {
    Notification::fake();
    $user = User::factory()->create();

    $this->from('/forgot-password')->post(route('password.email'), ['email' => $user->email])
        ->assertSessionHas('status', trans(Password::RESET_LINK_SENT));
    $this->from('/forgot-password')->post(route('password.email'), ['email' => 'missing@example.test'])
        ->assertSessionHas('status', trans(Password::RESET_LINK_SENT));

    for ($i = 0; $i < 4; $i++) {
        $this->post(route('password.email'), ['email' => 'missing@example.test'])->assertRedirect();
    }
    $this->post(route('password.email'), ['email' => 'missing@example.test'])->assertTooManyRequests();
    Notification::assertSentToTimes($user, ResetPassword::class, 1);
});

it('invalidates sessions using the old password hash after a reset', function () {
    $user = User::factory()->create();
    $this->actingAs($user)->get('/dashboard')->assertOk();
    $oldSessionHash = session('password_hash_web');
    expect($oldSessionHash)->not->toBeNull();
    $token = Password::broker()->createToken($user);
    $this->post(route('password.update'), resetPasswordPayload($user->email, $token))->assertRedirect('/login');
    Auth::forgetGuards();

    $this->actingAs($user->fresh())->withSession(['password_hash_web' => $oldSessionHash])
        ->get('/dashboard')->assertRedirect(route('login.show'));
    $this->assertGuest();
});
