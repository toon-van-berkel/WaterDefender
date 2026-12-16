<?php

use App\Enums\Role;
use Tests\Support\RouteAccess;

beforeEach(function (): void {
    $this->withoutVite();
});

it('enforces route access for admin', function (string $route, int $status): void {
    RouteAccess::assertAccess($this, $route, $status, Role::Admin);
})->with(fn () => RouteAccess::datasetForRole(Role::Admin));
