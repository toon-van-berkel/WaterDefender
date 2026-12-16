<?php

use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('role.{roleId}', function (User $user, int $roleId) {
    return $user->hasRoleOrHigher($roleId);
});

Broadcast::channel('chat.role.{roleId}.user.{userId}', function (User $user, int $roleId, int $userId) {
    return $user->id === $userId || $user->hasRoleOrHigher($roleId);
});
