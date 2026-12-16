<?php

use App\Livewire\Pages\Admin\ActivityIndex;
use App\Models\ActivityLog;
use App\Models\Donation;
use App\Models\User;
use Livewire\Livewire;

it('presents activities in plain language and searches and filters the feed', function (): void {
    $admin = User::factory()->admin()->create();
    $person = User::factory()->create(['name' => 'Chanelle Schuster']);
    $deleted = User::factory()->create();
    ActivityLog::query()->create([
        'event' => 'user.created',
        'user_id' => $deleted->id,
        'subject_type' => $deleted->getMorphClass(),
        'subject_id' => $deleted->id,
    ]);
    $deleted->delete();
    $donation = Donation::query()->create([
        'amount' => '25.00',
        'type' => 'one_time',
        'payment_method' => 'ideal',
        'donor_first_name' => 'Guest',
        'donor_last_name' => 'Example',
        'donor_email' => 'guest@example.test',
    ]);
    ActivityLog::query()->create(['event' => 'auth.login', 'user_id' => $person->id]);
    ActivityLog::query()->create([
        'event' => 'donation.received',
        'subject_type' => $donation->getMorphClass(),
        'subject_id' => $donation->id,
        'created_at' => now()->subDay(),
    ]);

    $this->actingAs($admin)
        ->get(route('admin.activity'))
        ->assertOk()
        ->assertSee('Chanelle Schuster logged into their account.')
        ->assertSee('Guest Example donated €25.00 using iDEAL.')
        ->assertSee('Signed in')
        ->assertSee('Donation received')
        ->assertSee('Today')
        ->assertSee('Yesterday')
        ->assertSee('An account was created for a user whose details are no longer available.')
        ->assertDontSee('auth.login')
        ->assertDontSee('App\\Models\\Donation')
        ->assertDontSee('Activity ID');

    Livewire::actingAs($admin)
        ->test(ActivityIndex::class)
        ->set('search', 'Chanelle')
        ->assertSee('Chanelle Schuster logged into their account.')
        ->assertDontSee('Guest Example donated');

    Livewire::actingAs($admin)
        ->test(ActivityIndex::class)
        ->set('typeFilter', 'donation-received')
        ->assertSee('Guest Example donated €25.00 using iDEAL.')
        ->assertDontSee('Chanelle Schuster logged into their account.');
});

it('resets pagination when filters change and preserves them while navigating', function (): void {
    $admin = User::factory()->admin()->create();

    foreach (range(1, 26) as $index) {
        ActivityLog::query()->create([
            'event' => 'auth.login',
            'user_id' => $admin->id,
            'created_at' => now()->subMinutes($index),
        ]);
    }

    $this->actingAs($admin)->get(route('admin.activity'))
        ->assertOk()
        ->assertSee('Activity pages')
        ->assertSee('aria-current="page"', false)
        ->assertSee('pagination__list', false)
        ->assertSee('pagination__summary', false)
        ->assertSee('scrollIntoView()', false)
        ->assertSee('data-scroll-target="#activity-page-title"', false)
        ->assertSee('data-activity-results', false)
        ->assertSee('data-has-timeline', false);

    $activities = Livewire::actingAs($admin)->test(ActivityIndex::class)->instance()->render()->getData()['activities'];
    expect($activities->perPage())->toBe(25)->and($activities->lastPage())->toBe(2);

    Livewire::actingAs($admin)
        ->test(ActivityIndex::class)
        ->set('search', 'signed')
        ->call('gotoPage', 2)
        ->assertSet('search', 'signed')
        ->assertSet('paginators.page', 2)
        ->set('typeFilter', 'auth-logout')
        ->assertSet('typeFilter', 'auth-logout')
        ->assertSet('paginators.page', 1);
});
