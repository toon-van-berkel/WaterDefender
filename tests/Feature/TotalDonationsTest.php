<?php

use App\Models\Donation;
use App\Models\User;
use App\Livewire\Pages\Admin\ShowAdmin;
use Livewire\Livewire;

//  The total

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

//  Who can see it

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


// --- The charts ---

it('adds up donations per month for the charts', function (): void {
    $this->travelTo('2026-12-15 12:00:00');
    $admin = User::factory()->admin()->create();

    Donation::factory()->create(['amount' => 10.00, 'created_at' => '2026-12-01']);
    Donation::factory()->business()->create(['amount' => 30.00, 'created_at' => '2026-12-10']);
    Donation::factory()->create(['amount' => 20.00, 'created_at' => '2026-03-05']);

    $charts = Livewire::actingAs($admin)->test(ShowAdmin::class)->viewData('charts');

    expect($charts['labels'])->toHaveCount(12)
        ->and($charts['labels'][0])->toBe('Jan 2026')
        ->and($charts['labels'][11])->toBe('Dec 2026')
        ->and($charts['total'][11])->toBe(40.0)
        ->and($charts['personal'][11])->toBe(10.0)
        ->and($charts['business'][11])->toBe(30.0)
        ->and($charts['personal'][2])->toBe(20.0);
});

it('leaves out donations older than 12 months', function (): void {
    $this->travelTo('2026-12-15 12:00:00');
    $admin = User::factory()->admin()->create();

    Donation::factory()->create(['amount' => 99.00, 'created_at' => '2025-12-31']);

    $charts = Livewire::actingAs($admin)->test(ShowAdmin::class)->viewData('charts');

    expect(array_sum($charts['total']))->toBe(0.0);
});

it('counts donations without a donor type as personal', function (): void {
    $this->travelTo('2026-12-15 12:00:00');
    $admin = User::factory()->admin()->create();

    Donation::factory()->create(['amount' => 15.00, 'donor_type' => null, 'created_at' => '2026-12-01']);

    $charts = Livewire::actingAs($admin)->test(ShowAdmin::class)->viewData('charts');

    expect($charts['personal'][11])->toBe(15.0)
        ->and($charts['business'][11])->toBe(0.0);
});

it('shows the chart numbers as a table', function (): void {
    $this->travelTo('2026-12-15 12:00:00');
    $admin = User::factory()->admin()->create();

    Donation::factory()->business()->create(['amount' => 42.00, 'created_at' => '2026-12-01']);

    $this->actingAs($admin)
        ->get('/admin')
        ->assertSeeInOrder(['Show the numbers as a table', 'Dec 2026', '€0.00', '€42.00', '€42.00']);
});
