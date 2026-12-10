<?php

use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (string) $user->id === (string) $id;
});

Broadcast::channel('role.{roleId}', function (User $user, int $roleId) {
    return $user->hasRole($roleId);
});

Broadcast::channel('chat.role.{roleId}.user.{userId}', function (User $user, int $roleId, int $userId) {
    return $user->id === $userId || $user->hasRole($roleId);
});
