<?php

use App\Models\ActivityLog;
use App\Models\Donation;
use App\Models\User;
use Database\Seeders\ActivityLogSeeder;
use Tests\Support\ActivityLogs;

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
    expect(ActivityLogs::forEvent('user.created')->exists())->toBeTrue();
    expect(ActivityLogs::forEvent('user.guest_created')->exists())->toBeTrue();
});
