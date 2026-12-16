<?php

use App\Livewire\Pages\Donate\DonationsOverview;
use App\Models\Donation;
use App\Models\RecurringDonation;
use App\Models\User;
use Livewire\Livewire;

it('rejects an overview snapshot after switching accounts', function (): void {
    $first = User::factory()->create();
    $second = User::factory()->create();
    $subscription = RecurringDonation::create(['user_id' => $first->id, 'amount' => 42.50, 'status' => 'active', 'stripe_subscription_id' => 'sub_test']);
    $response = $this->actingAs($first)->get(route('dashboard.donations'))->assertOk();
    $document = new DOMDocument;
    $document->loadHTML($response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
    $snapshot = null;
    foreach ($document->getElementsByTagName('*') as $element) {
        if ($element->getAttribute('wire:name') === 'pages.donate.donations-overview') {
            $snapshot = $element->getAttribute('wire:snapshot');
            break;
        }
    }
    expect($snapshot)->not->toBeNull();
    $update = $this->postJson(app('livewire')->getUpdateUri(), [
        'components' => [[
            'snapshot' => $snapshot,
            'updates' => [],
            'calls' => [['path' => '', 'method' => 'changeDonation', 'params' => [$subscription->id]]],
        ]],
    ], ['X-Livewire' => 'true'])->assertOk();

    $this->actingAs($second)->postJson(app('livewire')->getUpdateUri(), [
        'components' => [[
            'snapshot' => $update->json('components.0.snapshot'),
            'updates' => ['showHistorical' => true],
            'calls' => [],
        ]],
    ], ['X-Livewire' => 'true'])->assertForbidden();
});

it('keeps overlapping donation and subscription identifiers separate', function (): void {
    $donor = User::factory()->create();
    $other = User::factory()->create();
    $donation = Donation::factory()->create(['id' => 8, 'user_id' => $other->id, 'amount' => 9876.54]);
    $subscription = RecurringDonation::forceCreate(['id' => 8, 'user_id' => $donor->id, 'amount' => 15, 'status' => 'incomplete']);
    $foreign = RecurringDonation::create(['user_id' => $other->id, 'amount' => 8765.43, 'status' => 'active']);

    $this->actingAs($donor)->get(route('dashboard.donations'))
        ->assertOk()->assertDontSee(route('dashboard.donations.show', $donation))->assertDontSee('9,876.54');
    $this->get(route('dashboard.donations.show', $donation))->assertForbidden();

    Livewire::actingAs($donor)->test(DonationsOverview::class)
        ->assertViewHas('subscriptions', fn ($subscriptions): bool => $subscriptions->pluck('id')->all() === [$subscription->id])
        ->assertDontSee('8,765.43');

    foreach (['changeDonation', 'stopDonation', 'requestPause', 'resumeDonation', 'cancelDonation', 'pauseDonation', 'retryDonation', 'updatePaymentDetails', 'saveAmount'] as $action) {
        Livewire::actingAs($donor)->test(DonationsOverview::class)->call($action, $foreign->id)->assertNotFound();
    }
});

it('keeps the personal overview and Livewire responses scoped for every role', function (string $role): void {
    $user = match ($role) {
        'admin' => User::factory()->admin()->create(),
        'support' => User::factory()->support()->create(),
        default => User::factory()->create(),
    };
    $own = Donation::factory()->create(['user_id' => $user->id, 'amount' => 12.34]);
    $other = Donation::factory()->create(['user_id' => User::factory()->create()->id, 'amount' => 9876.54]);

    $response = $this->actingAs($user)->get(route('dashboard.donations'))
        ->assertOk()->assertSee(route('dashboard.donations.show', $own))
        ->assertDontSee(route('dashboard.donations.show', $other))->assertDontSee('9,876.54');

    $document = new DOMDocument;
    $document->loadHTML($response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
    $snapshot = null;
    foreach ($document->getElementsByTagName('*') as $element) {
        if ($element->getAttribute('wire:name') === 'pages.donate.donations-overview') {
            $snapshot = $element->getAttribute('wire:snapshot');
            break;
        }
    }
    expect($snapshot)->not->toBeNull();
    $update = $this->postJson(app('livewire')->getUpdateUri(), [
        'components' => [[
            'snapshot' => $snapshot,
            'updates' => ['showHistorical' => true],
            'calls' => [],
        ]],
    ], ['X-Livewire' => 'true'])->assertOk();

    $component = $update->json('components.0');
    expect($component['effects']['html'])->toContain(route('dashboard.donations.show', $own))
        ->not->toContain(route('dashboard.donations.show', $other))
        ->not->toContain('9,876.54');
    expect($component['snapshot'])->not->toContain('9876.54');

    if ($role === 'admin') {
        Livewire::actingAs($user)->test(DonationsOverview::class)
            ->assertViewHas('donations', fn (array $donations): bool => array_column($donations, 'id') === [$own->id]);
    }

    $this->get(route('dashboard.donations.show', $other))->assertForbidden();
})->with(['user', 'admin', 'support']);

it('shows a donation to its owner and denies other users', function (): void {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $donation = Donation::factory()->create(['user_id' => $owner->id]);

    $this->actingAs($owner)->get(route('dashboard.donations.show', $donation))
        ->assertOk()->assertSee('Donation '.$donation->id);

    $this->actingAs($other)->get(route('dashboard.donations.show', $donation))
        ->assertForbidden();
});
