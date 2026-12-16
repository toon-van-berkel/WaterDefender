<?php

use App\Enums\Role;
use App\Livewire\UserDirectory;
use App\Models\User;
use Livewire\Livewire;

// --- Granting and revoking ---

it('lets an admin grant support access', function (): void {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create();

    Livewire::actingAs($admin)
        ->test(UserDirectory::class, ['manage' => true])
        ->call('changeRole', $user->id, Role::Support->value);

    expect($user->fresh()->roles)->toBe(Role::Support);
});

it('revokes support access without deleting the account', function (): void {
    $admin = User::factory()->admin()->create();
    $support = User::factory()->support()->create();

    Livewire::actingAs($admin)
        ->test(UserDirectory::class, ['manage' => true])
        ->call('changeRole', $support->id, Role::User->value);

    expect($support->fresh())->not->toBeNull()
        ->and($support->fresh()->roles)->toBe(Role::User);
});

// --- Security ---

it('does not let a normal user grant support access', function (): void {
    $user = User::factory()->create();
    $other = User::factory()->create();

    Livewire::actingAs($user)
        ->test(UserDirectory::class)
        ->assertForbidden();

    expect($other->fresh()->roles)->toBe(Role::User);
});

it('does not let an admin change another admin', function (): void {
    $admin = User::factory()->admin()->create();
    $otherAdmin = User::factory()->admin()->create();

    Livewire::actingAs($admin)
        ->test(UserDirectory::class, ['manage' => true])
        ->call('changeRole', $otherAdmin->id, Role::User->value)
        ->assertForbidden();

    expect($otherAdmin->fresh()->roles)->toBe(Role::Admin);
});

it('lets an admin grant administrator access', function (): void {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create();

    Livewire::actingAs($admin)->test(UserDirectory::class, ['manage' => true])
        ->call('changeRole', $user->id, Role::Admin->value);

    expect($user->fresh()->roles)->toBe(Role::Admin);
});

it('prevents support from changing roles or disabling accounts', function (string $action): void {
    $support = User::factory()->support()->create();
    $user = User::factory()->create();

    $component = Livewire::actingAs($support)->test(UserDirectory::class);
    $action === 'changeRole'
        ? $component->call($action, $user->id, Role::Admin->value)
        : $component->call($action, $user->id);
    $component->assertForbidden();

    expect($user->fresh()->roles)->toBe(Role::User)
        ->and($user->fresh()->trashed())->toBeFalse();
})->with(['changeRole', 'requestDisable']);
