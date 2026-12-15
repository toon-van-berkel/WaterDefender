<?php

use App\Enums\Role;
use App\Livewire\Pages\Admin\ShowAdmin;
use App\Models\User;
use Livewire\Livewire;

// --- Granting and revoking ---

it('lets an admin grant support access', function (): void {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create();

    Livewire::actingAs($admin)
        ->test(ShowAdmin::class)
        ->call('grantSupport', $user->id);

    expect($user->fresh()->roles)->toBe(Role::Support);
});

it('revokes support access without deleting the account', function (): void {
    $admin = User::factory()->admin()->create();
    $support = User::factory()->support()->create();

    Livewire::actingAs($admin)
        ->test(ShowAdmin::class)
        ->call('revokeSupport', $support->id);

    expect($support->fresh())->not->toBeNull()
        ->and($support->fresh()->roles)->toBe(Role::User);
});

// --- Security ---

it('does not let a normal user grant support access', function (): void {
    $user = User::factory()->create();
    $other = User::factory()->create();

    Livewire::actingAs($user)
        ->test(ShowAdmin::class)
        ->call('grantSupport', $other->id)
        ->assertForbidden();

    expect($other->fresh()->roles)->toBe(Role::User);
});

it('does not let an admin change another admin', function (): void {
    $admin = User::factory()->admin()->create();
    $otherAdmin = User::factory()->admin()->create();

    Livewire::actingAs($admin)
        ->test(ShowAdmin::class)
        ->call('revokeSupport', $otherAdmin->id)
        ->assertForbidden();

    expect($otherAdmin->fresh()->roles)->toBe(Role::Admin);
});
