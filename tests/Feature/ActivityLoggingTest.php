<?php

use App\Actions\Donations\RecordDonation;
use App\Actions\Fortify\UpdateUserProfileInformation;
use App\Livewire\Pages\Admin\ActivityIndex;
use App\Livewire\Pages\Profile\ShowLogin;
use App\Models\ActivityLog;
use App\Models\Donation;
use App\Models\PendingCheckout;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\GuestActivationService;
use App\Support\ActivityPresenter;
use Database\Seeders\ActivityLogSeeder;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Stripe\Checkout\Session;
use Stripe\PaymentIntent;

it('logs successful registration and login with user and subject relationships', function (): void {
    $user = User::factory()->create(['email' => 'activity-login@example.test', 'password' => 'password']);
    Livewire::test(ShowLogin::class)
        ->set('email', $user->email)
        ->set('password', 'password')
        ->call('login')
        ->assertHasNoErrors();

    $this->assertAuthenticatedAs($user);
    $this->actingAs($user)->post(route('logout'));

    expect(ActivityLog::query()->where('event', 'user.created')->whereBelongsTo($user, 'user')->exists())->toBeTrue();
    expect(ActivityLog::query()->where('event', 'auth.login')->whereBelongsTo($user, 'user')->exists())->toBeTrue();
    expect(ActivityLog::query()->where('event', 'auth.logout')->where('user_id', $user->id)->exists())->toBeTrue();

    Livewire::test(ShowLogin::class)
        ->set('email', 'activity-login@example.test')
        ->set('password', 'incorrect')
        ->call('login')
        ->assertHasErrors('email');
    expect(ActivityLog::query()->where('event', 'auth.login')->count())->toBe(1);
});

it('logs guest creation and successful activation once', function (): void {
    $guest = User::factory()->create(['email' => 'activation@example.test', 'is_guest' => true, 'password' => null]);
    expect(ActivityLog::query()->where('event', 'user.guest_created')->count())->toBe(1);

    $url = URL::temporarySignedRoute('guest.activate.store', now()->addMinutes(30), [
        'user' => $guest->id,
        'emailHash' => GuestActivationService::emailHash($guest),
    ]);
    $this->post($url, [
        'password' => 'StrongPassword123!',
        'password_confirmation' => 'StrongPassword123!',
    ])->assertRedirect();

    expect(ActivityLog::query()->where('event', 'user.activated')->count())->toBe(1);
});

it('logs only actual profile changes', function (): void {
    $user = User::factory()->create(['name' => 'Before']);
    $action = app(UpdateUserProfileInformation::class);
    $action->update($user, ['name' => 'Before', 'email' => $user->email]);
    expect(ActivityLog::query()->where('event', 'user.profile_updated')->count())->toBe(0);

    $action->update($user, ['name' => 'After', 'email' => $user->email]);
    expect(ActivityLog::query()->where('event', 'user.profile_updated')->count())->toBe(1);
});

it('records a verified donation once and rolls activity back with a failed transaction', function (): void {
    $pending = PendingCheckout::query()->create([
        'id' => (string) Str::uuid(),
        'amount_in_cents' => 2500,
        'currency' => 'EUR',
        'create_account' => false,
        'snapshot' => ['donor_email' => 'donor@example.test', 'donor_first_name' => 'Test'],
        'stripe_checkout_session_id' => 'cs_activity',
    ]);
    $session = Session::constructFrom([
        'id' => 'cs_activity',
        'currency' => 'eur',
        'customer_email' => 'donor@example.test',
        'metadata' => ['pending_checkout_id' => $pending->id, 'donor_type' => 'guest', 'create_account' => 'false'],
    ]);
    $intent = PaymentIntent::constructFrom(['id' => 'pi_activity']);

    $donation = app(RecordDonation::class)->execute($session, $intent, 2500, 'Test Donor');
    expect(ActivityLog::query()->where('event', 'donation.received')->count())->toBe(1);
    expect(ActivityLog::query()->where('event', 'donation.received')->first()?->subject->is($donation))->toBeTrue();

    app(RecordDonation::class)->execute($session, $intent, 2500, 'Test Donor');
    expect(ActivityLog::query()->where('event', 'donation.received')->count())->toBe(1);

    $this->mock(ActivityLogger::class)->shouldReceive('log')->andThrow(new RuntimeException('activity unavailable'));
    $pending->update(['stripe_checkout_session_id' => 'cs_activity_failure']);
    $failedSession = Session::constructFrom([
        'id' => 'cs_activity_failure',
        'currency' => 'eur',
        'customer_email' => 'donor@example.test',
        'metadata' => ['pending_checkout_id' => $pending->id, 'donor_type' => 'guest', 'create_account' => 'false'],
    ]);
    expect(fn () => app(RecordDonation::class)->execute($failedSession, $intent, 2500, 'Test Donor'))->toThrow(
        RuntimeException::class,
    );
    expect(Donation::query()->where('stripe_checkout_session_id', 'cs_activity_failure')->exists())->toBeFalse();
});

// it('restricts activity administration, paginates, and renders deleted subjects safely', function (): void {
//     $user = User::factory()->create(['roles' => 0]);
//     $this->actingAs($user)->get(route('admin.activity'))->assertForbidden();

//     $admin = User::factory()->create(['roles' => 1]);
//     $subject = User::factory()->create();
//     ActivityLog::query()->create([
//         'event' => 'user.created',
//         'user_id' => $admin->id,
//         'subject_type' => $subject->getMorphClass(),
//         'subject_id' => $subject->id,
//     ]);
//     $subject->delete();
//     foreach (range(1, 26) as $index) {
//         ActivityLog::query()->create([
//             'event' => 'auth.login',
//             'user_id' => $admin->id,
//             'created_at' => now()->subMinutes($index),
//         ]);
//     }
//     $response = $this->actingAs($admin)->get(route('admin.activity'));
//     $response
//         ->assertOk()
//         ->assertSee('An account was created for a user whose details are no longer available.')
//         ->assertSee('Activity pages')
//         ->assertSee('aria-current="page"', false)
//         ->assertSee('pagination__list', false)
//         ->assertSee('pagination__summary', false)
//         ->assertSee('scrollIntoView()', false)
//         ->assertSee('#activity-page-title', false)
//         ->assertSee('data-scroll-target="#activity-page-title"', false)
//         ->assertSee('wire:loading.attr="disabled"', false)
//         ->assertSee('wire:loading.class.remove="activity-page__loading--idle"', false)
//         ->assertSee('wire:key="activity-', false)
//         ->assertSee('data-activity-results', false)
//         ->assertSee('data-has-timeline', false)
//         ->assertSee('x-intersect.once', false)
//         ->assertSee('activity-page__feed--ready', false)
//         ->assertDontSee('IntersectionObserver', false)
//         ->assertDontSee('wire:transition', false);
//     $activities = Livewire::actingAs($admin)->test(ActivityIndex::class)->instance()->render()->getData()['activities'];
//     expect($activities->perPage())->toBe(25)->and($activities->lastPage())->toBe(2);
// });

it('presents activities in plain language and searches and filters the feed', function (): void {
    $admin = User::factory()->admin()->create();
    $person = User::factory()->create(['name' => 'Chanelle Schuster']);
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

it('blocks activity seeding outside local and testing environments', function (): void {
    config(['app.env' => 'production']);
    try {
        app(ActivityLogSeeder::class)->run();
        $this->fail('Production activity seeding should be blocked.');
    } catch (RuntimeException) {
        $this->assertTrue(true);
    }
});

it('seeds deterministic activity examples without duplicating them', function (): void {
    app(ActivityLogSeeder::class)->run();
    $initialCount = ActivityLog::query()->count();

    expect(User::query()->where('email', 'like', '%@activity-demo.example.test')->count())->toBe(70);
    expect(
        User::query()->where('email', 'like', 'guest-%@activity-demo.example.test')->where('is_guest', false)->count(),
    )->toBe(10);
    expect(
        Donation::withTrashed()->where('donor_email', 'like', 'donation-%@activity-demo.example.test')->count(),
    )->toBe(100);
    expect(ActivityLog::query()->where('idempotency_key', 'like', 'activity-seeder:%')->count())->toBe(405);
    expect(
        Donation::query()
            ->where('donor_type', 'personal')
            ->where('donor_email', 'like', 'donation-%@activity-demo.example.test')
            ->exists(),
    )->toBeTrue();
    expect(
        Donation::query()
            ->where('donor_type', 'business')
            ->where('donor_email', 'like', 'donation-%@activity-demo.example.test')
            ->exists(),
    )->toBeTrue();
    expect(
        Donation::query()
            ->where('donor_email', 'like', 'donation-%@activity-demo.example.test')
            ->where('payment_method', '!=', 'ideal')
            ->exists(),
    )->toBeFalse();

    $activation = ActivityLog::query()->where('idempotency_key', 'activity-seeder:guest:1:activated')->firstOrFail();
    expect($activation->subject)->toBeInstanceOf(User::class)->and($activation->subject->is_guest)->toBeFalse();

    $registration = ActivityLog::query()
        ->where('idempotency_key', 'activity-seeder:registered:1:created')
        ->value('created_at');
    $login = ActivityLog::query()
        ->where('idempotency_key', 'activity-seeder:registered:1:login:1')
        ->value('created_at');
    $logout = ActivityLog::query()
        ->where('idempotency_key', 'activity-seeder:registered:1:logout:1')
        ->value('created_at');
    expect($registration)->toBeLessThan($login)->and($login)->toBeLessThan($logout);

    app(ActivityLogSeeder::class)->run();

    expect(ActivityLog::query()->count())->toBe($initialCount);
    expect(ActivityLog::query()->where('event', 'user.created')->exists())->toBeTrue();
    expect(ActivityLog::query()->where('event', 'user.guest_created')->exists())->toBeTrue();
});
