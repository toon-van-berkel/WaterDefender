<?php

use App\Livewire\Pages\Profile\ShowProfile;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;

it('sends a password reset link to the current profile email', function (): void {
    Notification::fake();
    $user = User::factory()->create();

    Livewire::actingAs($user)->test(ShowProfile::class)
        ->assertSee('Reset password')
        ->call('sendPasswordChangeLink')
        ->assertHasNoErrors();

    Notification::assertSentTo($user, ResetPassword::class);
});

it('requires both profile names', function (): void {
    $user = User::factory()->create(['first_name' => 'Jane', 'last_name' => 'Doe']);

    Livewire::actingAs($user)->test(ShowProfile::class)
        ->set('profile.first_name', '')
        ->set('profile.last_name', '   ')
        ->call('saveProfile')
        ->assertHasErrors(['profile.first_name', 'profile.last_name']);

    expect($user->refresh()->first_name)->toBe('Jane')->and($user->last_name)->toBe('Doe');
});

it('ignores equivalent email changes', function (string $email): void {
    $user = User::factory()->create(['email' => 'jane@example.com']);
    $verifiedAt = $user->email_verified_at;

    Livewire::actingAs($user)->test(ShowProfile::class)
        ->set('profile.email', $email)
        ->assertDontSee('Enter your current password to confirm this email address change.')
        ->call('saveProfile')
        ->assertHasNoErrors();

    expect($user->refresh()->email)->toBe('jane@example.com')
        ->and($user->email_verified_at->equalTo($verifiedAt))->toBeTrue();
})->with([
    'unchanged' => 'jane@example.com',
    'capitalization' => 'JANE@EXAMPLE.COM',
    'whitespace' => '  Jane@example.com  ',
]);

it('requires the current password for an actual email change', function (?string $password): void {
    $user = User::factory()->create(['email' => 'jane@example.com']);

    Livewire::actingAs($user)->test(ShowProfile::class)
        ->set('profile.email', '  new@example.com  ')
        ->set('currentPassword', $password ?? '')
        ->call('saveProfile')
        ->assertHasErrors(['currentPassword']);

    expect($user->refresh()->email)->toBe('jane@example.com');
})->with(['missing' => null, 'incorrect' => 'wrong-password']);

it('saves a real email change with the current password', function (): void {
    $user = User::factory()->create(['email' => 'jane@example.com']);

    Livewire::actingAs($user)->test(ShowProfile::class)
        ->set('profile.email', '  new@example.com  ')
        ->set('currentPassword', 'password')
        ->call('saveProfile')
        ->assertHasNoErrors()
        ->assertRedirect(route('dashboard.profile'));

    expect($user->refresh()->email)->toBe('new@example.com');
});

it('compares email changes with the persisted address even when display state is tampered with', function (): void {
    $user = User::factory()->create(['email' => 'jane@example.com']);

    Livewire::actingAs($user)->test(ShowProfile::class)
        ->set('email', 'other@example.com')
        ->set('profile.email', 'other@example.com')
        ->call('saveProfile')
        ->assertHasErrors(['currentPassword' => 'required']);

    expect($user->refresh()->email)->toBe('jane@example.com');
});

it('requires missing legacy names when saving a profile', function (): void {
    $user = User::factory()->create(['first_name' => null, 'last_name' => null, 'name' => '']);

    Livewire::actingAs($user)->test(ShowProfile::class)
        ->set('profile.place_of_residence', 'Utrecht')
        ->call('saveProfile')
        ->assertHasErrors(['profile.first_name', 'profile.last_name']);
});

it('splits a legacy combined name when both structured names are missing', function (): void {
    $user = User::factory()->create(['name' => 'Jane van Doe', 'first_name' => null, 'last_name' => null]);

    Livewire::actingAs($user)->test(ShowProfile::class)
        ->assertSet('profile.first_name', 'Jane')
        ->assertSet('profile.last_name', 'van Doe')
        ->set('profile.first_name', 'Janet')
        ->call('saveProfile')
        ->assertHasNoErrors();

    expect($user->refresh()->first_name)->toBe('Janet')
        ->and($user->last_name)->toBe('van Doe')
        ->and($user->name)->toBe('Janet van Doe');

    Livewire::actingAs($user)->test(ShowProfile::class)
        ->assertSet('profile.first_name', 'Janet')
        ->assertSet('profile.last_name', 'van Doe');
});
