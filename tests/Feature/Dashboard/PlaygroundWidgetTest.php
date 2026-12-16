<?php

use App\Models\Donation;
use App\Models\User;
use Illuminate\Support\Facades\Blade;

beforeEach(function (): void {
    $this->withoutVite();
});

it('uses consecutive decimal bottle equivalents for the object guide', function (): void {
    expect(array_column(config('donation-impact.objects'), 'bottles', 'name'))->toBe([
        'Bottle' => 1,
        'Small bag' => 10,
        'Cardboard box' => 100,
        'Wheelie bin' => 1000,
        'Car' => 10000,
        'Container' => 100000,
        'Truck' => 1000000,
        'Warehouse' => 10000000,
        'Cargo ship' => 100000000,
    ]);
});

it('shows an empty state without starting a scene for a donor with no contributions', function (): void {
    $this->actingAs(User::factory()->create())->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Your impact starts here')
        ->assertSee(route('donations.create'))
        ->assertDontSee('data-playground-start', false);
});

it('shows the calculated impact and guide for a donor', function (): void {
    $user = User::factory()->create();
    Donation::factory()->for($user)->create(['amount' => 135]);

    $this->actingAs($user)->get(route('dashboard'))
        ->assertOk()
        ->assertSee('data-donated-amount="7155"', false)
        ->assertSee('See your personal environmental impact')
        ->assertSee('Objects illustrate bottle equivalents')
        ->assertSee('Small bag');
});

it('only renders objects represented in the playground', function (int $amount, array $expected, bool $showHint): void {
    $html = Blade::render('<x-playground :donated-amount="$amount" />', ['amount' => $amount]);
    preg_match_all('/data-impact-object="([^"]+)"/', $html, $matches);

    expect($matches[1])->toBe($expected)
        ->and(str_contains($html, 'More objects to discover as your impact grows...'))->toBe($showHint);

    if ($amount > 0) {
        preg_match('/data-impact-objects="([^"]+)"/', $html, $payload);
        $objects = json_decode(html_entity_decode($payload[1], ENT_QUOTES), true, flags: JSON_THROW_ON_ERROR);
        expect(array_keys($objects))->toBe($expected);
    }
})->with([
    'zero' => [0, [], true],
    'one bottle' => [1, ['bottle'], true],
    'one bin' => [1000, ['wheelie-bin'], true],
    'mixed' => [7155, ['bottle', 'bag', 'cardboard-box', 'wheelie-bin'], true],
    'all types' => [111111111, ['bottle', 'bag', 'cardboard-box', 'wheelie-bin', 'car', 'container', 'truck', 'warehouse', 'cargo-ship'], false],
]);
