<?php

use App\Enums\Role;
use App\Livewire\Pages\Profile\ShowLogin;
use App\Livewire\UserDirectory;
use App\Models\User;
use Livewire\Livewire;
use Tests\Support\ActivityLogs;

it('normalizes admin-created emails so the new account can log in', function (): void {
    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)->test(UserDirectory::class, ['manage' => true])
        ->call('editAccount')
        ->set([
            'accountFirstName' => 'Jane',
            'accountLastName' => 'Donor',
            'accountEmail' => ' Jane.Donor@example.com ',
            'accountPassword' => 'StrongPassword123!',
            'accountPasswordConfirmation' => 'StrongPassword123!',
        ])
        ->call('saveAccount')
        ->assertHasNoErrors();

    $user = User::query()->where('email', 'jane.donor@example.com')->firstOrFail();
    auth()->logout();
    Livewire::test(ShowLogin::class)
        ->set('email', 'Jane.Donor@example.com')
        ->set('password', 'StrongPassword123!')
        ->call('login')
        ->assertDispatched('auth-success');

    $this->assertAuthenticatedAs($user);
});

it('rejects email case variants of existing accounts', function (bool $disabled): void {
    $admin = User::factory()->admin()->create();
    $existing = User::factory()->create(['email' => 'Jane.Donor@example.com']);
    if ($disabled) {
        $existing->delete();
    }

    Livewire::actingAs($admin)->test(UserDirectory::class, ['manage' => true])
        ->call('editAccount')
        ->set([
            'accountFirstName' => 'Jane',
            'accountLastName' => 'Donor',
            'accountEmail' => 'jane.donor@example.com',
            'accountPassword' => 'StrongPassword123!',
            'accountPasswordConfirmation' => 'StrongPassword123!',
        ])
        ->call('saveAccount')
        ->assertHasErrors(['accountEmail']);

    $this->assertDatabaseCount('users', 2);
})->with([
    'active account' => [false],
    'soft-deleted account' => [true],
]);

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

it('revokes another admin without deleting the account', function (): void {
    $admin = User::factory()->admin()->create();
    $otherAdmin = User::factory()->admin()->create();

    $page = Livewire::actingAs($admin)
        ->test(UserDirectory::class, ['manage' => true])
        ->assertSee('Revoke admin')
        ->call('requestAdminPermissions', $otherAdmin->id, false)
        ->assertSee('Revoke administrator permissions?')
        ->assertSee('Revoke permissions');

    expect($otherAdmin->fresh()->roles)->toBe(Role::Admin);
    $page->call('confirmAdminPermissions');

    expect($otherAdmin->fresh()->roles)->toBe(Role::User)
        ->and($otherAdmin->fresh()->trashed())->toBeFalse();
});

it('prevents an admin from changing another admin to support', function (): void {
    $admin = User::factory()->admin()->create();
    $otherAdmin = User::factory()->admin()->create();

    Livewire::actingAs($admin)
        ->test(UserDirectory::class, ['manage' => true])
        ->call('changeRole', $otherAdmin->id, Role::Support->value)
        ->assertForbidden();

    expect($otherAdmin->fresh()->roles)->toBe(Role::Admin);
});

it('lets an admin grant administrator access', function (): void {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create();

    $page = Livewire::actingAs($admin)->test(UserDirectory::class, ['manage' => true])
        ->call('requestAdminPermissions', $user->id, true)
        ->assertSee('Grant administrator permissions?')
        ->assertSee('Grant permissions');

    expect($user->fresh()->roles)->toBe(Role::User);
    $page->call('confirmAdminPermissions');

    expect($user->fresh()->roles)->toBe(Role::Admin);
});

it('cancels administrator permission changes without logging them', function (bool $grant): void {
    $admin = User::factory()->admin()->create();
    $target = $grant ? User::factory()->create() : User::factory()->admin()->create();
    $originalRole = $target->roles;

    Livewire::actingAs($admin)->test(UserDirectory::class, ['manage' => true])
        ->call('requestAdminPermissions', $target->id, $grant)
        ->assertSet('adminPermissionUserId', $target->id)
        ->call('cancelAdminPermissions')
        ->assertSet('adminPermissionUserId', null);

    expect($target->fresh()->roles)->toBe($originalRole)
        ->and(ActivityLogs::forEvent('user.role_updated')->count())->toBe(0);
})->with([true, false]);

it('requires confirmation for administrator changes and logs each change once', function (): void {
    $admin = User::factory()->admin()->create();
    $target = User::factory()->create();

    Livewire::actingAs($admin)->test(UserDirectory::class, ['manage' => true])
        ->call('changeRole', $target->id, Role::Admin->value)->assertForbidden();

    Livewire::actingAs($admin)->test(UserDirectory::class, ['manage' => true])
        ->call('requestAdminPermissions', $target->id, true)
        ->call('confirmAdminPermissions')
        ->assertSet('adminPermissionUserId', null)
        ->call('confirmAdminPermissions')->assertNotFound();

    expect($target->fresh()->roles)->toBe(Role::Admin)
        ->and(ActivityLogs::forEvent('user.role_updated')->count())->toBe(1);
});

it('rejects unauthorized administrator confirmation requests', function (): void {
    $admin = User::factory()->admin()->create();
    $otherAdmin = User::factory()->admin()->create();
    $support = User::factory()->support()->create();

    Livewire::actingAs($admin)->test(UserDirectory::class, ['manage' => true])
        ->call('requestAdminPermissions', $admin->id, false)->assertForbidden();

    Livewire::actingAs($support)->test(UserDirectory::class)
        ->call('requestAdminPermissions', $otherAdmin->id, false)->assertForbidden();

    Livewire::actingAs($admin)->test(UserDirectory::class, ['manage' => true])
        ->call('changeRole', $otherAdmin->id, Role::User->value)->assertForbidden();

    expect($admin->fresh()->roles)->toBe(Role::Admin)
        ->and($otherAdmin->fresh()->roles)->toBe(Role::Admin);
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
