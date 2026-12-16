<?php

use App\Enums\Role;
use Tests\Support\RouteAccess;

beforeEach(function (): void {
    $this->withoutVite();
});

it('enforces route access for support', function (string $route, int $status): void {
    RouteAccess::assertAccess($this, $route, $status, Role::Support);
})->with(fn () => RouteAccess::datasetForRole(Role::Support));
