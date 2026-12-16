<?php

use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

test('only users with the target role can join its support channel', function () {
    $authorize = Broadcast::getChannels()->get('role.{roleId}');

    expect($authorize(User::factory()->create(['roles' => 1]), 1))->toBeTrue()
        ->and($authorize(User::factory()->create(['roles' => 0]), 1))->toBeFalse();
});
