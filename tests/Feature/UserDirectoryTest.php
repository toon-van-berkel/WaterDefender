<?php

use App\Livewire\UserDirectory;
use App\Models\User;
use Livewire\Livewire;

it('shows only ordinary accounts in the support search', function (): void {
    $support = User::factory()->support()->create();
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create();

    $this->withoutVite()->actingAs($support)
        ->get(route('supporter.search'))
        ->assertOk()
        ->assertSee('Search Supporters')
        ->assertSee($user->email)
        ->assertDontSee($admin->email)
        ->assertDontSee($support->email)
        ->assertDontSee('Disable account');
});

it('shows management controls and all roles on the admin directory route', function (): void {
    $admin = User::factory()->admin()->create();
    $support = User::factory()->support()->create();

    $this->withoutVite()->actingAs($admin)
        ->get(route('admin.users'))
        ->assertOk()
        ->assertSee('Manage users')
        ->assertSee($support->email)
        ->assertSee('Disable account');

    $this->actingAs($support)->get(route('admin.users'))->assertForbidden();
});

it('keeps support searches restricted when the directory is updated', function (): void {
    $support = User::factory()->support()->create();
    $admin = User::factory()->admin()->create();

    Livewire::actingAs($support)->test(UserDirectory::class)
        ->set('search', $admin->email)
        ->assertViewHas('users', fn ($users): bool => $users->isEmpty());
});
