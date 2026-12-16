<?php

use App\Livewire\Pages\Donate\CreateDonation;
use App\Models\Donation;
use App\Models\User;
use App\Services\Donations\DonorResolutionService;
use Livewire\Livewire;

it('preserves submitted details for the initial monthly payment', function () {
    $user = User::factory()->create(['first_name' => 'Profile', 'last_name' => 'Donor']);
    $user->forceFill(['country' => 'NL', 'residential_address' => 'Profile street'])->save();
    [$recurring, $pending] = createIncompleteOverviewCheckout($user);
    $submitted = [
        'donor_first_name' => 'Checkout',
        'donor_last_name' => 'Name',
        'donor_email' => $user->email,
        'donor_country' => 'BE',
        'donor_type' => 'business',
        'donor_company_name' => 'Checkout Company',
        'donor_address' => 'Checkout street',
        'billing_city' => 'Brussels',
        'message' => 'For clean water',
    ];
    $pending->update(['snapshot' => $submitted]);

    $snapshot = app(DonorResolutionService::class)->recurringSnapshot($recurring, $pending, true);

    expect($snapshot)->toBe($submitted)
        ->and($user->fresh()->first_name)->toBe('Profile')
        ->and($user->fresh()->residential_address)->toBe('Profile street');
});

it('uses updated profile details for subsequent monthly payments', function () {
    $user = User::factory()->create(['first_name' => 'Original', 'last_name' => 'Donor']);
    [$recurring, $pending] = createIncompleteOverviewCheckout($user);
    Donation::factory()->create([
        'user_id' => $user->id,
        'recurring_donation_id' => $recurring->id,
        'type' => 'monthly',
        'donor_first_name' => 'Checkout',
        'donor_address' => 'Checkout street',
        'message' => 'Initial message',
    ]);
    $pending->update(['snapshot' => [], 'snapshot_purged_at' => now()]);
    $user->forceFill(['first_name' => 'Updated', 'residential_address' => 'New street'])->save();

    $snapshot = app(DonorResolutionService::class)->recurringSnapshot($recurring, $pending, false);

    expect($snapshot['donor_first_name'])->toBe('Updated')
        ->and($snapshot['donor_address'])->toBe('New street')
        ->and($snapshot['message'])->toBeNull();
});

it('falls back to profile details for an initial payment without a checkout snapshot', function (bool $hasPending) {
    $user = User::factory()->create(['first_name' => 'Profile', 'last_name' => 'Donor']);
    $user->forceFill(['residential_address' => 'Profile street'])->save();
    [$recurring, $pending] = createIncompleteOverviewCheckout($user);
    $pending->update(['snapshot' => [], 'snapshot_purged_at' => now()]);

    $snapshot = app(DonorResolutionService::class)->recurringSnapshot(
        $recurring,
        $hasPending ? $pending : null,
        true,
    );

    expect($snapshot['donor_first_name'])->toBe('Profile')
        ->and($snapshot['donor_last_name'])->toBe('Donor')
        ->and($snapshot['donor_address'])->toBe('Profile street');
})->with([
    'empty snapshot' => [true],
    'missing checkout' => [false],
]);

it('keeps checkout edits out of the profile when saving is declined', function () {
    $user = User::factory()->create(['first_name' => 'Profile', 'last_name' => 'Donor']);
    $user->forceFill(['residential_address' => 'Profile street'])->save();

    Livewire::actingAs($user)->test(CreateDonation::class)
        ->call('nextStep')
        ->set('donor.firstName', 'Checkout')
        ->set('billing.residentialAddress', 'Checkout street')
        ->set('saveProfile', false)
        ->call('nextStep')
        ->assertHasNoErrors();

    expect($user->fresh()->first_name)->toBe('Profile')
        ->and($user->fresh()->residential_address)->toBe('Profile street');
});
