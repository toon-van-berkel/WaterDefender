<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Str;

class GuestUserService
{
    public function findOrCreate(
        string $email,
        string $firstName,
        string $lastName,
    ): User {
        $email = Str::lower(trim($email));

        $existingUser = User::withTrashed()
            ->whereRaw('LOWER(email) = ?', [$email])
            ->first();

        if ($existingUser !== null) {
            return $existingUser;
        }

        return User::withTrashed()->firstOrCreate(
            ['email' => $email],
            [
                'name' => trim($firstName.' '.$lastName),
                'first_name' => trim($firstName),
                'last_name' => trim($lastName),
                'password' => null,
                'is_guest' => true,
            ],
        );

    }
}
