<?php

use App\Models\Donation;
use App\Models\User;
use App\Support\DonationImpact;

beforeEach(function (): void {
    $this->withoutVite();
});

it('converts between euros, bottles and kilograms using the configured rates', function (): void {
    config([
        'donation-impact.bottles_per_euro' => 10,
        'donation-impact.kilograms_per_bottle' => 0.1,
    ]);

    expect(DonationImpact::bottlesForEuros(2.5))->toBe(25)
        ->and(DonationImpact::kilogramsForBottles(25))->toBe(2.5)
        ->and(DonationImpact::eurosForBottles(25))->toBe(2.5);
});

it('shows the signed-in donor impact including cents', function (): void {
    config([
        'donation-impact.bottles_per_euro' => 10,
        'donation-impact.kilograms_per_bottle' => 0.1,
    ]);

    $user = User::factory()->create();
    Donation::factory()->for($user)->create(['amount' => 2.50]);
    Donation::factory()->create(['amount' => 100]);

    $this->actingAs($user)->get(route('dashboard'))
        ->assertOk()
        ->assertSee('data-donated-amount="25"', false)
        ->assertSee('2.50')
        ->assertSee('Bottle equivalent');
});
