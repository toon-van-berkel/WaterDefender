<?php

use App\Enums\Role;
use App\Livewire\Pages\Admin\ActivityIndex;
use App\Livewire\Pages\Donate\DonationsOverview;
use App\Livewire\Pages\Support\SupportInbox;
use App\Models\User;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Livewire;

it('denies admin updates after the role is removed', function (): void {
    $admin = User::factory()->admin()->create();
    $component = Livewire::actingAs($admin)->test(ActivityIndex::class);

    $admin->forceFill(['roles' => Role::User])->save();
    auth()->setUser($admin->fresh());

    $component->call('clearFilters')->assertForbidden();
});

it('denies support inbox updates after the role is removed', function (): void {
    $support = User::factory()->support()->create();
    $component = Livewire::actingAs($support)->test(SupportInbox::class);

    $support->forceFill(['roles' => Role::User])->save();
    auth()->setUser($support->fresh());

    $component->call('loadMore')->assertForbidden();
});

it('rejects changes to protected inbox state', function (): void {
    $component = Livewire::actingAs(User::factory()->support()->create())->test(SupportInbox::class);

    expect(fn () => $component->set('role', 2))->toThrow(CannotUpdateLockedPropertyException::class);
});

it('rejects personal component updates after logout', function (): void {
    $component = Livewire::actingAs(User::factory()->create())->test(DonationsOverview::class);
    auth()->logout();

    $component->call('closeChange')->assertForbidden();
});

it('rejects old component state after the session is invalidated', function (): void {
    $component = Livewire::actingAs(User::factory()->create())->test(DonationsOverview::class);
    session()->invalidate();

    $component->call('closeChange')->assertForbidden();
});
