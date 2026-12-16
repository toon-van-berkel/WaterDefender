<?php

use App\Enums\Role;
use App\Livewire\Pages\Donate\ShowDonation;
use App\Livewire\Pages\Support\ShowSupporterProfile;
use App\Livewire\UserDirectory;
use App\Models\Donation;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Livewire\Livewire;

it('restricts user management and donation history by role and target', function (): void {
    $user = User::factory()->create();
    $support = User::factory()->support()->create();
    $admin = User::factory()->admin()->create();
    $guest = User::factory()->create(['is_guest' => true]);

    expect(Gate::forUser($user)->allows('viewDonationHistory', $user))->toBeFalse()
        ->and(Gate::forUser($support)->allows('viewDonationHistory', $user))->toBeTrue()
        ->and(Gate::forUser($support)->inspect('viewDonationHistory', $admin)->status())->toBe(404)
        ->and(Gate::forUser($admin)->allows('viewDonationHistory', $admin))->toBeTrue()
        ->and(Gate::forUser($support)->allows('changeRole', $user))->toBeFalse()
        ->and(Gate::forUser($admin)->allows('changeRole', $user))->toBeTrue()
        ->and(Gate::forUser($admin)->allows('changeRole', $admin))->toBeFalse()
        ->and(Gate::forUser($admin)->allows('changeRole', $guest))->toBeFalse()
        ->and(Gate::forUser($admin)->allows('disable', $admin))->toBeFalse()
        ->and(Gate::forUser($admin)->allows('disable', $support))->toBeTrue()
        ->and(Gate::forUser($support)->allows('disable', $user))->toBeFalse();
});

it('only allows the owner to view a donation', function (): void {
    $owner = User::factory()->create();
    $admin = User::factory()->admin()->create();
    $donation = Donation::factory()->create(['user_id' => $owner->id]);
    $unlinked = Donation::factory()->create(['user_id' => null]);

    expect(Gate::forUser($owner)->allows('view', $donation))->toBeTrue()
        ->and(Gate::forUser($admin)->allows('view', $donation))->toBeFalse()
        ->and(Gate::forUser($owner)->allows('view', $unlinked))->toBeFalse();

    Livewire::actingAs($admin)->test(ShowDonation::class, ['donation' => $donation->id])->assertForbidden();
});

it('hides admin supporter profiles from support users', function (): void {
    $support = User::factory()->support()->create();
    $admin = User::factory()->admin()->create();

    Livewire::actingAs($support)->test(ShowSupporterProfile::class, ['supporter' => $admin])->assertNotFound();
});

it('rejects unauthorized role changes and disabling through Livewire actions', function (): void {
    $support = User::factory()->support()->create();
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create();

    Livewire::actingAs($support)->test(UserDirectory::class)
        ->call('changeRole', $user->id, Role::Support->value)->assertForbidden();

    Livewire::actingAs($admin)->test(UserDirectory::class, ['manage' => true])
        ->call('changeRole', $admin->id, Role::User->value)->assertForbidden();

    Livewire::actingAs($admin)->test(UserDirectory::class, ['manage' => true])
        ->call('requestDisable', $admin->id)->assertForbidden();

    expect($user->fresh()->roles)->toBe(Role::User)
        ->and($admin->fresh()->trashed())->toBeFalse();
});
