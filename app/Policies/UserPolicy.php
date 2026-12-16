<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    public function viewDonationHistory(User $user, User $supporter): Response
    {
        if (! in_array($user->roles, [Role::Support, Role::Admin], true)) {
            return Response::deny();
        }

        return $user->roles === Role::Support && $supporter->roles === Role::Admin
            ? Response::denyAsNotFound()
            : Response::allow();
    }

    public function manageNames(User $user, User $target): bool
    {
        return $user->roles === Role::Admin;
    }

    public function changeRole(User $user, User $target): bool
    {
        return $user->roles === Role::Admin
            && $user->id !== $target->id
            && $target->roles !== Role::Admin
            && ! $target->is_guest;
    }

    public function disable(User $user, User $target): bool
    {
        return $user->roles === Role::Admin && $user->id !== $target->id;
    }

    public function revokeAdmin(User $user, User $target): bool
    {
        return $user->roles === Role::Admin
            && $user->id !== $target->id
            && $target->roles === Role::Admin
            && ! $target->is_guest;
    }
}
