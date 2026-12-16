<?php

namespace Tests\Support;

use App\Enums\Role;
use App\Models\Donation;
use App\Models\PendingCheckout;
use App\Models\User;
use App\Services\Donations\DonationDraftService;
use App\Services\GuestActivationService;
use Illuminate\Support\Facades\URL;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class RouteAccess
{
    /** @return array<string, list<int>> */
    public static function pages(): array
    {
        return [
            'home' => [200, 200, 200, 200],
            'about' => [200, 200, 200, 200],
            'donations.create' => [200, 200, 200, 200],
            'pages.support.faq' => [200, 200, 200, 200],
            'privacy-policy' => [200, 200, 200, 200],
            'donation-terms' => [200, 200, 200, 200],
            'login.show' => [200, 302, 302, 302],
            'register.show' => [200, 302, 302, 302],
            'dashboard' => [302, 200, 200, 200],
            'dashboard.profile' => [302, 200, 200, 200],
            'dashboard.profile.edit' => [302, 200, 200, 200],
            'dashboard.donations' => [302, 200, 200, 200],
            'dashboard.donations.show' => [302, 200, 200, 200],
            'dashboard.donations.retry' => [302, 404, 404, 404],
            'monthly-donations' => [302, 200, 200, 200],
            'logout.show' => [302, 200, 200, 200],
            'support.inbox' => [302, 403, 200, 200],
            'supporter.search' => [302, 403, 200, 200],
            'supporter.profile' => [302, 403, 200, 200],
            'supporter.activity' => [302, 403, 200, 200],
            'admin.show' => [302, 403, 403, 200],
            'admin.activity' => [302, 403, 403, 200],
            'admin.users' => [302, 403, 403, 200],
            'admin.supporters.donations' => [302, 403, 403, 200],
            'guest.activate.show' => [200, 302, 302, 302],
            'donations.result' => [200, 200, 200, 200],
        ];
    }

    /** @return list<string> */
    public static function excludedPages(): array
    {
        return [
            // NOTE: This will be implemented when we have a bigger scope of the site.
            'password.request',
            // NOTE: This will be implemented when we have a bigger scope of the site.
            'password.reset',
            // NOTE: This will be implemented when we have a bigger scope of the site.
            'password.confirm',
            // NOTE: This will be implemented when we have a bigger scope of the site.
            'two-factor.login',
        ];
    }

    /** @return array<string, array{string, int}> */
    public static function dataset(?Role $role): array
    {
        $index = $role === null ? 0 : $role->value + 1;
        $cases = [];

        foreach (self::pages() as $name => $statuses) {
            $cases[$name] = [$name, $statuses[$index]];
        }

        return $cases;
    }

    public static function request(TestCase $test, string $name, ?Role $role): TestResponse
    {
        if ($role !== null) {
            $user = match ($role) {
                Role::User => User::factory()->create(),
                Role::Support => User::factory()->support()->create(),
                Role::Admin => User::factory()->admin()->create(),
            };
            $test->actingAs($user);
        }

        if ($name === 'guest.activate.show') {
            $guest = User::factory()->create(['is_guest' => true, 'password' => null]);
            $url = URL::temporarySignedRoute($name, now()->addMinutes(30), [
                'user' => $guest,
                'emailHash' => GuestActivationService::emailHash($guest),
            ]);

            return $test->get($url);
        }

        if ($name === 'donations.result') {
            $sessionId = 'cs_test_route_access';
            PendingCheckout::create([
                'user_id' => $user->id ?? null,
                'amount_in_cents' => 1000,
                'currency' => 'EUR',
                'snapshot' => [],
                'stripe_checkout_session_id' => $sessionId,
                'status' => 'paid',
                'completed_at' => now(),
            ]);
            app(DonationDraftService::class)->rememberCheckout($sessionId);

            return $test->get(route($name, ['session_id' => $sessionId]));
        }

        $parameters = match ($name) {
            'supporter.profile', 'supporter.activity', 'admin.supporters.donations' => ['supporter' => User::factory()->create()],
            'dashboard.donations.show' => ['donation' => isset($user)
                ? Donation::factory()->create(['user_id' => $user->id])
                : 999999],
            'dashboard.donations.retry' => ['retryDonation' => 999999],
            default => [],
        };

        return $test->get(route($name, $parameters));
    }

    public static function assertAccess(TestCase $test, string $name, int $status, ?Role $role): void
    {
        $response = self::request($test, $name, $role);

        if ($status === 302 && $role === null) {
            $response->assertRedirectToRoute('login.show');
        } else {
            $response->assertStatus($status);
        }
    }
}
