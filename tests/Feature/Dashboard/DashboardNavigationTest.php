<?php

use App\Enums\Role;
use App\Models\User;

beforeEach(function (): void {
    $this->withoutVite();
});

it('shows only the dashboard links available to the assigned role', function (Role $role, bool $support, bool $admin): void {
    $user = User::factory()->create(['roles' => $role]);

    $response = $this->actingAs($user)->get(route('dashboard'));

    $response->assertOk();

    foreach (['dashboard', 'dashboard.profile', 'dashboard.donations'] as $route) {
        $response->assertSee('href="'.route($route).'"', false);
    }

    foreach (['support.inbox', 'supporter.search'] as $route) {
        $support
            ? $response->assertSee('href="'.route($route).'"', false)
            : $response->assertDontSee('href="'.route($route).'"', false);
    }

    foreach (['admin.show', 'admin.activity'] as $route) {
        $admin
            ? $response->assertSee('href="'.route($route).'"', false)
            : $response->assertDontSee('href="'.route($route).'"', false);
    }

})->with([
    'user' => [Role::User, false, false],
    'support' => [Role::Support, true, false],
    'admin' => [Role::Admin, true, true],
]);
