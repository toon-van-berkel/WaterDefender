<?php

use App\Models\User;
use App\Services\GuestActivationService;
use Illuminate\Routing\ViewController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Livewire\Mechanisms\HandleRouting\LivewirePageController;
use Tests\Support\RouteAccess;

beforeEach(function (): void {
    $this->withoutVite();
});

it('enforces route access for guest', function (string $route, int $status): void {
    RouteAccess::assertAccess($this, $route, $status, null);
})->with(fn () => RouteAccess::datasetForRole(null));

it('rejects expired activation links', function (): void {
    $guest = User::factory()->create(['is_guest' => true, 'password' => null]);
    $url = URL::temporarySignedRoute('guest.activate.show', now()->subMinute(), [
        'user' => $guest,
        'emailHash' => GuestActivationService::emailHash($guest),
    ]);

    $this->get($url)->assertForbidden();
});

it('rejects donation results without browser authorization', function (): void {
    $this->get(route('donations.result', ['session_id' => 'cs_test_unknown']))->assertNotFound();
});

it('accounts for every application page route', function (): void {
    $pages = [];

    foreach (Route::getRoutes() as $route) {
        $action = ltrim($route->getActionName(), '\\');

        if (! in_array('GET', $route->methods(), true)) {
            continue;
        }

        if (str_starts_with($action, 'App\\') ||
            str_starts_with($action, LivewirePageController::class) ||
            str_starts_with($action, ViewController::class) ||
            in_array($route->getName(), RouteAccess::excludedPages(), true)) {
            $pages[] = $route->getName();
        }
    }

    expect($pages)->toEqualCanonicalizing([
        ...array_keys(RouteAccess::pages()),
        ...RouteAccess::excludedPages(),
    ]);
});
