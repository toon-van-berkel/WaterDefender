<?php

use App\Livewire\Pages\Support\ShowSupporterProfile;
use App\Models\Donation;
use App\Models\User;
use Livewire\Livewire;

it('lets an admin view a supporter\'s donation history', function (): void {
    $admin = User::factory()->admin()->create();
    $supporter = User::factory()->create(['name' => 'Jane Supporter']);

    Donation::factory()->create(['user_id' => $supporter->id, 'amount' => 42.50]);

    $this->actingAs($admin)
        ->get(route('admin.supporters.donations', $supporter))
        ->assertOk()
        ->assertSee('Jane Supporter')
        ->assertSee('42.50');
});

it('returns 404 for a supporter that does not exist', function (): void {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('admin.supporters.donations', ['supporter' => 99999]))
        ->assertNotFound();
});

it('shows only this supporter\'s donations', function (): void {
    $admin = User::factory()->admin()->create();
    $supporter = User::factory()->create();
    $someoneElse = User::factory()->create();

    $ownedDonations = Donation::factory()->count(3)->create(['user_id' => $supporter->id]);
    $otherDonations = Donation::factory()->count(2)->create(['user_id' => $someoneElse->id]);

    Livewire::actingAs($admin)
        ->test(ShowSupporterProfile::class, ['supporter' => $supporter])
        ->assertViewHas('donations', fn ($donations) => $donations->getCollection()->pluck('id')->sort()->values()->all() === $ownedDonations->pluck('id')->sort()->values()->all()
            && $donations->getCollection()->pluck('id')->intersect($otherDonations->modelKeys())->isEmpty());
});

it('still shows donations of a deleted supporter', function (): void {
    $admin = User::factory()->admin()->create();
    $supporter = User::factory()->create();
    Donation::factory()->count(2)->create(['user_id' => $supporter->id]);

    $supporter->delete();

    $this->actingAs($admin)
        ->get(route('admin.supporters.donations', $supporter))
        ->assertOk()
        ->assertSee('Account deleted');

    expect($supporter->fresh()->trashed())->toBeTrue()
        ->and($supporter->donations()->count())->toBe(2);
});
