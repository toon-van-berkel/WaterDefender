<?php

use App\Livewire\Pages\Donate\DonationsOverview;
use App\Models\User;
use App\Services\EmailDeliveryService;
use App\Services\Stripe\StripePaymentService;
use App\Services\StripeRecurringDonationService;
use Livewire\Livewire;
use Stripe\StripeClient;
use Stripe\Subscription;

it('offers amount and payment changes and a pause alternative before cancellation', function (): void {
    $user = User::factory()->create();
    $subscription = createOverviewSubscription($user, '15.00');

    Livewire::actingAs($user)->test(DonationsOverview::class)
        ->call('changeDonation', $subscription->id)
        ->assertSeeHtml('wire:ignore.self')
        ->assertSeeHtml('aria-labelledby="change-subscription-'.$subscription->id.'-title"')
        ->assertSee('Monthly amount (€)')
        ->assertSee('Change payment method')
        ->call('stopDonation', $subscription->id)
        ->assertSeeHtml('aria-labelledby="stop-subscription-'.$subscription->id.'-title"')
        ->assertSee('Pause instead')
        ->assertSee('Cancel donation')
        ->call('requestPause', $subscription->id)
        ->assertSeeHtml('aria-labelledby="pause-subscription-'.$subscription->id.'-title"')
        ->assertSee('Pause donation')
        ->call('closePause')
        ->assertDontSee('Pause donation');
});

it('rejects resuming a historical subscription', function (): void {
    $user = User::factory()->create();
    $historical = createOverviewSubscription($user, '20.00', 'canceled');

    Livewire::actingAs($user)->test(DonationsOverview::class)
        ->call('resumeDonation', $historical->id)->assertNotFound();
});

it('keeps Stripe-paused subscriptions in sync when resumption is requested', function (string $status): void {
    $user = User::factory()->create();
    $donation = createOverviewSubscription($user, '10.00', 'paused');
    $stripeSubscription = Subscription::constructFrom([
        'id' => $donation->stripe_subscription_id,
        'status' => $status,
        'customer' => 'cus_test',
        'pause_collection' => null,
        'canceled_at' => null,
        'items' => ['data' => []],
    ]);
    $subscriptions = Mockery::mock();
    $subscriptions->shouldReceive('resume')->once()
        ->with($donation->stripe_subscription_id, ['billing_cycle_anchor' => 'unchanged', 'proration_behavior' => 'none'])
        ->andReturn($stripeSubscription);
    $stripe = Mockery::mock(StripeClient::class);
    $stripe->shouldReceive('getService')->with('subscriptions')->andReturn($subscriptions);
    $this->mock(StripePaymentService::class)->shouldReceive('client')->once()->andReturn($stripe);
    $this->mock(EmailDeliveryService::class)->shouldReceive('send')->times($status === 'active' ? 1 : 0);

    app(StripeRecurringDonationService::class)->resume($user, $donation->id);

    expect($donation->fresh()->status)->toBe($status)
        ->and($donation->fresh()->last_resumed_at !== null)->toBe($status === 'active');
})->with(['active', 'paused']);
