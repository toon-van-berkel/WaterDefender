<?php

use App\Actions\Fortify\UpdateUserProfileInformation;
use App\Models\User;
use Tests\Support\ActivityLogs;

it('logs only actual profile changes', function (): void {
    $user = User::factory()->create(['name' => 'Before']);
    $action = app(UpdateUserProfileInformation::class);
    $action->update($user, ['name' => 'Before', 'email' => $user->email]);
    expect(ActivityLogs::forEvent('user.profile_updated')->count())->toBe(0);

    $action->update($user, ['name' => 'After', 'email' => $user->email]);
    expect(ActivityLogs::forEvent('user.profile_updated')->count())->toBe(1);
});
