<?php

use App\Models\Donation;
use App\Models\User;

// --- The total ---

it('shows the total of all donations to an admin', function (): void {
    $admin = User::factory()->admin()->create();

    Donation::factory()->create(['amount' => 10.00]);
    Donation::factory()->create(['amount' => 25.50]);
    Donation::factory()->create(['amount' => 100.00]);

    $this->actingAs($admin)
        ->get('/admin')
        ->assertOk()
        ->assertSee('€135.50');
});

it('formats large totals with a thousands separator', function (): void {
    $admin = User::factory()->admin()->create();

    Donation::factory()->create(['amount' => 1250.00]);

    $this->actingAs($admin)
        ->get('/admin')
        ->assertSee('€1,250.00');
});

it('shows €0.00 when there are no donations', function (): void {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get('/admin')
        ->assertSee('€0.00');
});

it('includes donations from deleted supporters', function (): void {
    $admin = User::factory()->admin()->create();
    $supporter = User::factory()->create();

    Donation::factory()->create(['user_id' => $supporter->id, 'amount' => 40.00]);
    Donation::factory()->create(['amount' => 10.00]);

    $supporter->delete();

    $this->actingAs($admin)
        ->get('/admin')
        ->assertSee('€50.00');
});

// --- Who can see it ---

it('blocks normal users from the total', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)->get('/admin')->assertForbidden();
});

it('blocks support users from the total', function (): void {
    $support = User::factory()->support()->create();

    $this->actingAs($support)->get('/admin')->assertForbidden();
});

it('sends guests to the login page', function (): void {
    $this->get('/admin')->assertRedirect();
});
