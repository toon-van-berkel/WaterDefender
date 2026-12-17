<?php

namespace App\Actions\Fortify;

use App\Models\User;
use App\Services\GuestActivationService;
use App\Support\PersonalNames;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     *
     * @throws ValidationException
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'first_name' => PersonalNames::rules(),
            'last_name' => PersonalNames::rules(),
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
            ],
            'password' => $this->passwordRules(false),
        ])->validate();

        $email = Str::lower(trim($input['email']));

        $existingUser = User::withTrashed()
            ->whereRaw('LOWER(email) = ?', [$email])
            ->first();

        if ($existingUser !== null) {
            $this->handleExistingUser($existingUser);
        }

        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'first_name' => trim($input['first_name']),
                'last_name' => trim($input['last_name']),
                'name' => PersonalNames::fullName($input['first_name'], $input['last_name']),
                'password' => Hash::make($input['password']),
            ],
        );

        // Prevent authentication if another request created
        // an account with this email during registration.
        if (! $user->wasRecentlyCreated) {
            $this->handleExistingUser($user);
        }

        return $user;
    }

    private function handleExistingUser(User $user): never
    {
        if (
            $user->is_guest
            && $user->password === null
            && $user->getAttribute('deleted_at') === null
        ) {
            $this->sendActivation($user);
        }

        // Do not disclose whether the existing account is
        // a guest account or a fully registered account.
        throw ValidationException::withMessages([
            'email' => 'If this email has a pending account, an activation link will be sent. Check your inbox to complete registration, or log in if you already have an account.',
        ]);
    }

    private function sendActivation(User $user): void
    {
        $emailKey = 'registration-activation:email:'
            .hash('sha256', Str::lower($user->email));

        $ipKey = 'registration-activation:ip:'
            .request()->ip();

        // Limit activation requests by recipient and IP address
        // to reduce email flooding and automated abuse.
        if (
            RateLimiter::tooManyAttempts($emailKey, 3)
            || RateLimiter::tooManyAttempts($ipKey, 10)
        ) {
            return;
        }

        RateLimiter::hit($emailKey, 900);
        RateLimiter::hit($ipKey, 900);

        app(GuestActivationService::class)->send($user);
    }
}
