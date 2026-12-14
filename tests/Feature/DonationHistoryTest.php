<?php

use App\Livewire\Pages\Admin\ShowDonationHistory;
use App\Models\Donation;
use App\Models\User;
use Livewire\Livewire;

// --- Who can open the page ---

it('lets an admin view a supporter\'s donation history', function (): void {
    $admin = User::factory()->admin()->create();
    $supporter = User::factory()->create(['name' => 'Jane Supporter']);

    $this->actingAs($admin)
        ->get(route('admin.supporters.donations', $supporter))
        ->assertOk()
        ->assertSee('Jane Supporter');
});

it('blocks normal users', function (): void {
    $user = User::factory()->create();
    $supporter = User::factory()->create();

    $this->actingAs($user)
        ->get(route('admin.supporters.donations', $supporter))
        ->assertForbidden();
});

it('blocks support users', function (): void {
    $support = User::factory()->support()->create();
    $supporter = User::factory()->create();

    $this->actingAs($support)
        ->get(route('admin.supporters.donations', $supporter))
        ->assertForbidden();
});

it('sends guests to the login page', function (): void {
    $supporter = User::factory()->create();

    $this->get(route('admin.supporters.donations', $supporter))
        ->assertRedirect();
});

it('returns 404 for a supporter that does not exist', function (): void {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get('/admin/supporters/99999/donations')
        ->assertNotFound();
});

// --- The right donations ---

it('shows only this supporter\'s donations', function (): void {
    $admin = User::factory()->admin()->create();
    $supporter = User::factory()->create();
    $someoneElse = User::factory()->create();

    Donation::factory()->count(3)->create(['user_id' => $supporter->id]);
    Donation::factory()->count(2)->create(['user_id' => $someoneElse->id]);

    Livewire::actingAs($admin)
        ->test(ShowDonationHistory::class, ['supporter' => $supporter])
        ->assertViewHas('donations', fn ($donations) => $donations->count() === 3);
});

it('shows the donation amount', function (): void {
    $admin = User::factory()->admin()->create();
    $supporter = User::factory()->create();

    Donation::factory()->create(['user_id' => $supporter->id, 'amount' => 42.50]);

    $this->actingAs($admin)
        ->get(route('admin.supporters.donations', $supporter))
        ->assertSee('42.50');
});

// --- Deleted supporters (team decision) ---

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

// --- Stripe link ---

it('builds a Stripe test-mode link', function (): void {
    config(['services.stripe.secret' => 'sk_test_fake']);

    $donation = Donation::factory()->make(['stripe_payment_intent_id' => 'pi_123']);

    expect($donation->stripeDashboardUrl())
        ->toBe('https://dashboard.stripe.com/test/payments/pi_123');
});

it('builds a Stripe live-mode link', function (): void {
    config(['services.stripe.secret' => 'sk_live_fake']);

    $donation = Donation::factory()->make(['stripe_payment_intent_id' => 'pi_123']);

    expect($donation->stripeDashboardUrl())
        ->toBe('https://dashboard.stripe.com/payments/pi_123');
});

it('has no Stripe link without a payment intent', function (): void {
    $donation = Donation::factory()->make(['stripe_payment_intent_id' => null]);

    expect($donation->stripeDashboardUrl())->toBeNull();
});
