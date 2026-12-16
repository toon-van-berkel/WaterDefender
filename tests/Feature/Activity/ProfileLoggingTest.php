<?php

use App\Actions\Fortify\UpdateUserProfileInformation;
use App\Models\User;
use Tests\Support\ActivityLogs;

it('logs only actual profile changes', function (): void {
    $user = User::factory()->create(['name' => 'Before Donor', 'first_name' => 'Before', 'last_name' => 'Donor']);
    $action = app(UpdateUserProfileInformation::class);
    $action->update($user, ['first_name' => 'Before', 'last_name' => 'Donor', 'email' => $user->email]);
    expect(ActivityLogs::forEvent('user.profile_updated')->count())->toBe(0);

    $action->update($user, ['first_name' => 'After', 'last_name' => 'Donor', 'email' => $user->email]);
    expect(ActivityLogs::forEvent('user.profile_updated')->count())->toBe(1);
});
