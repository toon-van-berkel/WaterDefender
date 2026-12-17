<?php

use App\Livewire\Pages\Donate\DonationsOverview;
use App\Models\User;
use App\Services\StripeRecurringDonationService;
use Livewire\Livewire;

it('allows supporters to pause automatic donation updates', function (): void {
    $user = User::factory()->create();
    createOverviewSubscription($user, '12.50');

    Livewire::actingAs($user)->test(DonationsOverview::class)
        ->assertSeeHtml('wire:poll.30s.visible')
        ->set('pauseAutomaticUpdates', true)
        ->assertDontSeeHtml('wire:poll.30s.visible')
        ->assertSee('Pause automatic updates')
        ->set('pauseAutomaticUpdates', false)
        ->assertSeeHtml('wire:poll.30s.visible');
});

it('shows the combined summary only for multiple active subscriptions', function (int $activeCount, bool $showSummary): void {
    $user = User::factory()->create();
    for ($index = 0; $index < $activeCount; $index++) {
        createOverviewSubscription($user, '12.50');
    }
    createOverviewSubscription($user, '50.00', 'active', true);
    createOverviewSubscription($user, '60.00', 'canceled');
    createOverviewSubscription($user, '70.00', 'incomplete');
    createOverviewSubscription($user, '80.00', 'incomplete_expired');

    $overview = Livewire::actingAs($user)->test(DonationsOverview::class);

    if ($showSummary) {
        $overview->assertSee('Combined active monthly donations')->assertSeeHtml('<strong>€25.00</strong>');
    } else {
        $overview->assertDontSee('Combined active monthly donations');
    }
})->with([
    'zero active' => [0, false],
    'one active' => [1, false],
    'two active' => [2, true],
]);

it('prioritises active and paused subscriptions and reveals history on request', function (): void {
    $user = User::factory()->create();
    $active = createOverviewSubscription($user, '11.00');
    $paused = createOverviewSubscription($user, '22.00', 'active', true);
    $canceled = createOverviewSubscription($user, '33.00', 'canceled');
    $expired = createOverviewSubscription($user, '44.00', 'incomplete_expired');

    $overview = Livewire::actingAs($user)->test(DonationsOverview::class)
        ->assertSeeInOrder(['€11.00 / month', '€22.00 / month'])
        ->assertSee('Show historical donations (2)')
        ->assertDontSee('€33.00 / month')
        ->assertDontSee('€44.00 / month')
        ->assertSeeHtml('wire:click="requestPause('.$active->id.')"')
        ->assertSeeHtml('wire:click="resumeDonation('.$paused->id.')"');

    $overview->set('showHistorical', true)
        ->assertSee('€33.00 / month')
        ->assertSee('€44.00 / month')
        ->assertDontSeeHtml('wire:click="stopDonation('.$canceled->id.')"')
        ->assertDontSeeHtml('wire:click="changeDonation('.$expired->id.')"');
});

it('refreshes the summary after subscription lifecycle changes', function (): void {
    $user = User::factory()->create();
    $first = createOverviewSubscription($user, '10.00');
    $second = createOverviewSubscription($user, '20.00');
    $subscriptions = $this->mock(StripeRecurringDonationService::class);
    $subscriptions->shouldReceive('pause')->once()->andReturnUsing(fn () => $second->update(['paused_at' => now()]));
    $subscriptions->shouldReceive('resume')->once()->andReturnUsing(fn () => $second->update(['paused_at' => null]));
    $subscriptions->shouldReceive('updateAmount')->once()->andReturnUsing(fn () => $first->update(['amount' => '15.00']));
    $subscriptions->shouldReceive('cancel')->once()->andReturnUsing(fn () => $second->update(['status' => 'canceled']));

    Livewire::actingAs($user)->test(DonationsOverview::class)
        ->assertSeeHtml('<strong>€30.00</strong>')
        ->call('pauseDonation', $second->id)
        ->assertDontSee('Combined active monthly donations')
        ->call('resumeDonation', $second->id)
        ->assertSeeHtml('<strong>€30.00</strong>')
        ->set('amountChanges.'.$first->id, '15.00')
        ->call('saveAmount', $first->id)
        ->assertSeeHtml('<strong>€35.00</strong>')
        ->call('cancelDonation', $second->id)
        ->assertDontSee('Combined active monthly donations')
        ->assertSee('Show historical donations (1)');

    $this->assertDatabaseHas('recurring_donations', ['id' => $second->id, 'status' => 'canceled']);
});

it('shows the summary when a new active subscription appears', function (): void {
    $user = User::factory()->create();
    createOverviewSubscription($user, '10.00');
    $overview = Livewire::actingAs($user)->test(DonationsOverview::class)
        ->assertDontSee('Combined active monthly donations');

    createOverviewSubscription($user, '12.50');

    $overview->call('$refresh')->assertSeeHtml('<strong>€22.50</strong>');
});
