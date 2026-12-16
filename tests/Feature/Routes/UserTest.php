<?php

use App\Enums\Role;
use Tests\Support\RouteAccess;

beforeEach(function (): void {
    $this->withoutVite();
});

it('enforces route access for user', function (string $route, int $status): void {
    RouteAccess::assertAccess($this, $route, $status, Role::User);
})->with(fn () => RouteAccess::datasetForRole(Role::User));
