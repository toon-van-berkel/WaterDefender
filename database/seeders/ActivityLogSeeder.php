<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Donation;
use App\Models\User;
use App\Services\ActivityLogger;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;
use RuntimeException;

class ActivityLogSeeder extends Seeder
{
    private const REGISTERED_USERS = 50;

    private const GUEST_USERS = 20;

    private const DONATIONS = 100;

    private const ACTIVATED_GUESTS = 10;

    private const DEMO_EMAIL_DOMAIN = 'activity-demo.example.test';

    public function run(): void
    {
        if (! App::environment(['local', 'testing'])) {
            throw new RuntimeException('ActivityLogSeeder may only run in local or testing environments.');
        }

        $logger = app(ActivityLogger::class);
        $faker = fake();
        $registrationStart = now()->subDays(90);
        $registrationEnd = now()->subDays(5);
        $registeredUsers = [];
        $guestUsers = [];
        $accountCreatedAt = [];

        foreach (range(1, self::REGISTERED_USERS) as $index) {
            $user = $this->demoUser('registered', $index, guest: false);
            $idempotencyKey = "activity-seeder:registered:{$index}:created";
            $createdAt = $this->activityDate($idempotencyKey, $registrationStart, $registrationEnd);

            $logger->log('user.created', $user->id, $user, $idempotencyKey, $createdAt);
            $registeredUsers[] = $user;
            $accountCreatedAt[$user->id] = $createdAt;
            $this->seedAccountTimeline($logger, $user, $index, $createdAt);
        }

        foreach (range(1, self::GUEST_USERS) as $index) {
            $guest = $this->demoUser('guest', $index, guest: true);
            $idempotencyKey = "activity-seeder:guest:{$index}:created";
            $createdAt = $this->activityDate($idempotencyKey, $registrationStart, $registrationEnd);

            $logger->log('user.guest_created', null, $guest, $idempotencyKey, $createdAt);
            $guestUsers[] = $guest;
            $accountCreatedAt[$guest->id] = $createdAt;

            if ($index <= self::ACTIVATED_GUESTS) {
                $this->activateGuest($logger, $guest, $index, $createdAt);
            }
        }

        $donors = [...$registeredUsers, ...array_slice($guestUsers, 0, self::ACTIVATED_GUESTS)];

        foreach (range(1, self::DONATIONS) as $index) {
            $donationKey = "activity-seeder:donation:{$index}";
            $donor = $faker->boolean(70) ? $faker->randomElement($donors) : null;
            $earliest = $donor === null
                ? $registrationStart
                : $accountCreatedAt[$donor->id];
            $donatedAt = $this->activityDate($donationKey, $earliest, now());
            $donorType = $faker->randomElement(['personal', 'business']);
            $firstName = $faker->firstName();
            $lastName = $faker->lastName();
            $email = sprintf('donation-%03d@%s', $index, self::DEMO_EMAIL_DOMAIN);
            $donation = Donation::withTrashed()->firstOrCreate(
                ['donor_email' => $email],
                [
                    'user_id' => $donor?->id,
                    'amount' => number_format($faker->randomFloat(2, 5, 500), 2, '.', ''),
                    'type' => $faker->boolean(20) ? 'monthly' : 'one_time',
                    'payment_method' => 'ideal',
                    'donor_first_name' => $firstName,
                    'donor_last_name' => $lastName,
                    'donor_email' => $email,
                    'donor_place_of_residence' => $faker->city(),
                    'donor_country' => $faker->randomElement(['NL', 'BE', 'DE', 'FR', 'GB', 'ES', 'PT', 'IT', 'DK', 'SE']),
                    'donor_type' => $donorType,
                    'donor_company_name' => $donorType === 'business' ? $faker->company() : null,
                ],
            );

            if ($donation->wasRecentlyCreated) {
                $donation->forceFill(['created_at' => $donatedAt, 'updated_at' => $donatedAt])->saveQuietly();
            }

            $logger->log('donation.received', $donation->user_id, $donation, $donationKey, $donatedAt);
        }
    }

    private function demoUser(string $kind, int $index, bool $guest): User
    {
        $email = sprintf('%s-%03d@%s', $kind, $index, self::DEMO_EMAIL_DOMAIN);
        $user = User::query()->where('email', $email)->first();

        if ($user !== null) {
            return $user;
        }

        return User::factory()->createQuietly([
            'email' => $email,
            'name' => fake()->name(),
            'is_guest' => $guest,
            'password' => $guest ? null : fake()->password(12),
        ]);
    }

    private function seedAccountTimeline(ActivityLogger $logger, User $user, int $index, CarbonImmutable $createdAt): void
    {
        $faker = fake();
        $cursor = $createdAt->addHour();
        $latestFirstLogin = now()->subDay();
        $loginAt = $this->activityDate("activity-seeder:registered:{$index}:login:1", $cursor, $latestFirstLogin);
        $logoutAt = $loginAt->addMinutes($faker->numberBetween(10, 90));

        $logger->log('auth.login', $user->id, $user, "activity-seeder:registered:{$index}:login:1", $loginAt);
        $logger->log('auth.logout', $user->id, $user, "activity-seeder:registered:{$index}:logout:1", $logoutAt);
        $cursor = $logoutAt;

        if ($index <= 25) {
            $profileKey = "activity-seeder:registered:{$index}:profile-updated";
            $profileAt = $this->activityDate($profileKey, $cursor->addMinutes(1), now()->subHours(3));

            if (! ActivityLog::query()->where('idempotency_key', $profileKey)->exists()) {
                $user->forceFill(['name' => fake()->name()])->saveQuietly();
            }

            $logger->log('user.profile_updated', $user->id, $user, $profileKey, $profileAt);
            $cursor = $profileAt;
        }

        $secondLoginKey = "activity-seeder:registered:{$index}:login:2";
        $secondLoginAt = $this->activityDate($secondLoginKey, $cursor->addMinutes(1), now()->subHours(2));
        $secondLogoutAt = $secondLoginAt->addMinutes($faker->numberBetween(10, 90));

        $logger->log('auth.login', $user->id, $user, $secondLoginKey, $secondLoginAt);
        $logger->log('auth.logout', $user->id, $user, "activity-seeder:registered:{$index}:logout:2", $secondLogoutAt);
    }

    private function activateGuest(ActivityLogger $logger, User $guest, int $index, CarbonImmutable $createdAt): void
    {
        $idempotencyKey = "activity-seeder:guest:{$index}:activated";
        $activatedAt = $this->activityDate($idempotencyKey, $createdAt->addDay(), now());

        if ($guest->is_guest) {
            $guest->forceFill([
                'is_guest' => false,
                'password' => fake()->password(12),
                'email_verified_at' => $activatedAt,
            ])->saveQuietly();
        }

        $logger->log('user.activated', $guest->id, $guest, $idempotencyKey, $activatedAt);
    }

    private function activityDate(string $key, CarbonImmutable $start, CarbonImmutable $end): CarbonImmutable
    {
        $existing = ActivityLog::query()->where('idempotency_key', $key)->value('created_at');

        if ($existing !== null) {
            return CarbonImmutable::parse($existing);
        }

        if ($start->greaterThan($end)) {
            $start = $end->subMinute();
        }

        return CarbonImmutable::instance(fake()->dateTimeBetween($start->toDateTimeString(), $end->toDateTimeString()));
    }
}
