<?php

use App\Livewire\Pages\Admin\ShowAdmin;
use App\Models\Donation;
use App\Models\User;
use Livewire\Livewire;

//  The total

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
        ->get(route('admin.show'))
        ->assertSeeInOrder(['Show the numbers as a table', 'Dec 2026', '€0.00', '€42.00', '€42.00']);
});
