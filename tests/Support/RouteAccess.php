<?php

namespace Tests\Support;

use App\Enums\Role;
use App\Models\PendingCheckout;
use App\Models\User;
use App\Services\Donations\DonationDraftService;
use App\Services\GuestActivationService;
use Illuminate\Support\Facades\URL;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class RouteAccess
{
    /** @return array<string, array{guest: int, user: int, support: int, admin: int}> */
    public static function pages(): array
    {
        return [
            'home' => ['guest' => 200, 'user' => 200, 'support' => 200, 'admin' => 200],
            'about' => ['guest' => 200, 'user' => 200, 'support' => 200, 'admin' => 200],
            'donations.create' => ['guest' => 200, 'user' => 200, 'support' => 200, 'admin' => 200],
            'pages.support.faq' => ['guest' => 200, 'user' => 200, 'support' => 200, 'admin' => 200],
            'privacy-policy' => ['guest' => 200, 'user' => 200, 'support' => 200, 'admin' => 200],
            'donation-terms' => ['guest' => 200, 'user' => 200, 'support' => 200, 'admin' => 200],
            'login.show' => ['guest' => 200, 'user' => 302, 'support' => 302, 'admin' => 302],
            'register.show' => ['guest' => 200, 'user' => 302, 'support' => 302, 'admin' => 302],
            'dashboard' => ['guest' => 302, 'user' => 200, 'support' => 200, 'admin' => 200],
            'dashboard.profile' => ['guest' => 302, 'user' => 200, 'support' => 200, 'admin' => 200],
            'dashboard.profile.edit' => ['guest' => 302, 'user' => 200, 'support' => 200, 'admin' => 200],
            'dashboard.donations' => ['guest' => 302, 'user' => 200, 'support' => 200, 'admin' => 200],
            'monthly-donations' => ['guest' => 302, 'user' => 200, 'support' => 200, 'admin' => 200],
            'logout.show' => ['guest' => 302, 'user' => 200, 'support' => 200, 'admin' => 200],
            'support.inbox' => ['guest' => 302, 'user' => 403, 'support' => 200, 'admin' => 200],
            'supporter.search' => ['guest' => 302, 'user' => 403, 'support' => 200, 'admin' => 200],
            'supporter.profile' => ['guest' => 302, 'user' => 403, 'support' => 200, 'admin' => 200],
            'supporter.activity' => ['guest' => 302, 'user' => 403, 'support' => 200, 'admin' => 200],
            'admin.show' => ['guest' => 302, 'user' => 403, 'support' => 403, 'admin' => 200],
            'admin.users' => ['guest' => 302, 'user' => 403, 'support' => 403, 'admin' => 200],
            'admin.activity' => ['guest' => 302, 'user' => 403, 'support' => 403, 'admin' => 200],
            'admin.supporters.donations' => ['guest' => 302, 'user' => 403, 'support' => 403, 'admin' => 200],
            'guest.activate.show' => ['guest' => 200, 'user' => 302, 'support' => 302, 'admin' => 302],
            'donations.result' => ['guest' => 200, 'user' => 200, 'support' => 200, 'admin' => 200],
        ];
    }

    /** @return list<string> */
    public static function excludedPages(): array
    {
        return [
            // These routes require an owned donation or subscription fixture.
            'donations.receipt',
            'dashboard.donations.show',
            'dashboard.donations.retry',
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

    /** @return array<string, array{string, int, ?Role}> */
    public static function dataset(): array
    {
        $cases = [];

        foreach (self::pages() as $name => $statuses) {
            foreach (['guest' => null, 'user' => Role::User, 'support' => Role::Support, 'admin' => Role::Admin] as $label => $role) {
                $cases[$label.' / '.$name] = [$name, $statuses[$label], $role];
            }
        }

        return $cases;
    }

    /** @return array<string, array{string, int}> */
    public static function datasetForRole(?Role $role): array
    {
        $label = match ($role) {
            null => 'guest',
            Role::User => 'user',
            Role::Support => 'support',
            Role::Admin => 'admin',
        };

        $cases = [];

        foreach (self::pages() as $name => $statuses) {
            $cases[$name] = [$name, $statuses[$label]];
        }

        return $cases;
    }

    public static function request(TestCase $test, string $name, ?Role $role): TestResponse
    {
        if ($role === null) {
            $test->actingAsGuest();
            $test->assertGuest('web');
        } else {
            $user = match ($role) {
                Role::User => User::factory()->create(),
                Role::Support => User::factory()->support()->create(),
                Role::Admin => User::factory()->admin()->create(),
            };
            $test->actingAs($user, 'web');
            $test->assertAuthenticatedAs($user, 'web');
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
