<?php

use App\Livewire\UserDirectory;
use App\Models\Donation;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Livewire;

// --- Granting and revoking ---

it('requires confirmation and soft deletes disabled accounts without removing their records', function (): void {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create();
    $user->donations()->save(Donation::factory()->make());

    $component = Livewire::actingAs($admin)->test(UserDirectory::class, ['manage' => true])
        ->call('requestDisable', $user->id)
        ->assertSee('Disable account');

    expect($user->fresh()->trashed())->toBeFalse();
    $component->call('confirmDisable')->assertSee('account has been disabled');
    expect($user->fresh()->trashed())->toBeTrue()
        ->and($user->donations()->count())->toBe(1);

    Auth::forgetGuards();
    expect(Auth::guard()->attempt(['email' => $user->email, 'password' => 'password']))->toBeFalse();
});

it('does not let an administrator disable their own account', function (): void {
    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)->test(UserDirectory::class, ['manage' => true])
        ->call('requestDisable', $admin->id)->assertForbidden();
});

it('allows an administrator to reactivate a disabled account without losing its records', function (): void {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create();
    $user->donations()->save(Donation::factory()->make());
    $user->delete();

    Livewire::actingAs($admin)->test(UserDirectory::class, ['manage' => true])
        ->call('requestActivate', $user->id)
        ->assertSee('Activate account')
        ->call('confirmActivate')
        ->assertSee('account has been activated');

    expect($user->fresh()->trashed())->toBeFalse()
        ->and($user->donations()->count())->toBe(1);

    Auth::forgetGuards();
    expect(Auth::guard()->attempt(['email' => $user->email, 'password' => 'password']))->toBeTrue();
});

it('does not allow support users to reactivate accounts', function (): void {
    $support = User::factory()->support()->create();
    $user = User::factory()->create();
    $user->delete();

    Livewire::actingAs($support)->test(UserDirectory::class)
        ->call('requestActivate', $user->id)->assertForbidden();

    expect($user->fresh()->trashed())->toBeTrue();
});
