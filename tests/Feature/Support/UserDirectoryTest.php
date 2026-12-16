<?php

use App\Enums\Role;
use App\Livewire\UserDirectory;
use App\Models\User;
use App\Services\ActivityLogger;
use Livewire\Livewire;

// --- Granting and revoking ---

it('searches names and emails and filters by role for support', function (): void {
    $support = User::factory()->support()->create();
    $user = User::factory()->create(['name' => 'Directory Example', 'email' => 'directory@example.com']);

    Livewire::actingAs($support)->test(UserDirectory::class)
        ->set('search', 'directory@example.com')->assertSee($user->email)
        ->set('roleFilter', (string) Role::Admin->value)->assertDontSee($user->email)
        ->set('roleFilter', (string) Role::User->value)->assertSee($user->email)
        ->set('search', 'Directory Example')->assertSee($user->email);
});

it('lets support view a disabled account’s activity without management actions', function (): void {
    $support = User::factory()->support()->create();
    $user = User::factory()->create(['name' => 'Activity Example']);
    app(ActivityLogger::class)->log('user.profile_updated', $user->id, $user);
    $user->delete();

    $this->actingAs($support)->get(route('supporter.activity', $user))
        ->assertOk()->assertSee('Activity for Activity Example')->assertSee('Account disabled')
        ->assertSee('Personal information updated');

    $this->get(route('supporter.search'))->assertOk()
        ->assertDontSee('Grant admin')->assertDontSee('Disable account');
});

it('shows management controls on the separate admin page', function (): void {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create();

    $this->actingAs($admin)->get(route('admin.users'))
        ->assertOk()->assertSee('Manage users')->assertSee('Grant admin')->assertSee('Disable account')
        ->assertSeeHtml('popovertarget="user-actions-'.$user->id.'"')
        ->assertSeeHtml('id="user-actions-'.$user->id.'"');
});

it('uses shared pagination for the user directory and resets it when filtering', function (): void {
    $admin = User::factory()->admin()->create();
    User::factory()->count(21)->create();

    Livewire::actingAs($admin)->test(UserDirectory::class, ['manage' => true])
        ->assertSee('User pages')->assertSee('Showing 1–20 of 22 users')
        ->call('nextPage')->assertSet('paginators.page', 2)
        ->assertSee('Showing 21–22 of 22 users')
        ->set('roleFilter', (string) Role::Admin->value)
        ->assertSet('paginators.page', 1);
});
