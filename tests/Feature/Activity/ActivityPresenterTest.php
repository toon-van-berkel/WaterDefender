<?php

use App\Models\ActivityLog;
use App\Models\Donation;
use App\Models\User;
use App\Support\ActivityPresenter;

it('uses friendly fallbacks for anonymous actions, missing details, and empty names', function (): void {
    $user = User::factory()->create(['name' => '', 'email' => 'fallback@example.test']);
    $activity = ActivityLog::query()->create([
        'event' => 'auth.login',
        'user_id' => $user->id,
        'subject_type' => $user->getMorphClass(),
        'subject_id' => $user->id,
    ]);
    $presenter = app(ActivityPresenter::class);

    expect($presenter->present($activity)['description'])->toBe('fallback@example.test logged into their account.');

    $anonymous = ActivityLog::query()->create(['event' => 'auth.login']);
    expect($presenter->present($anonymous)['description'])->toBe('An anonymous visitor logged into an account.');

    $user->delete();
    expect($presenter->present($activity->refresh()->load('user'))['description'])->toBe(
        'A deleted user logged into their account.',
    );

    $unavailable = ActivityLog::query()->create(['event' => 'donation.received']);
    expect($presenter->present($unavailable)['description'])->toBe(
        'A donation was received, but its details are unavailable.',
    );

    $anonymousDonation = Donation::query()->create([
        'amount' => '10.00',
        'type' => 'one_time',
        'payment_method' => 'ideal',
    ]);
    $anonymousDonationActivity = ActivityLog::query()->create([
        'event' => 'donation.received',
        'subject_type' => $anonymousDonation->getMorphClass(),
        'subject_id' => $anonymousDonation->id,
    ]);
    expect($presenter->present($anonymousDonationActivity)['description'])->toBe(
        'An anonymous supporter donated €10.00 using iDEAL.',
    );
});
