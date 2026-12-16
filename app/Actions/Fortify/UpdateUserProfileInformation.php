<?php

namespace App\Actions\Fortify;

use App\Models\User;
use App\Services\ActivityLogger;
use App\Support\PersonalNames;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\UpdatesUserProfileInformation;

class UpdateUserProfileInformation implements UpdatesUserProfileInformation
{
    /**
     * Validate and update the given user's profile information.
     *
     * @param  array<string, string>  $input
     *
     * @throws ValidationException
     */
    public function update(User $user, array $input): void
    {
        Validator::make($input, [
            'first_name' => PersonalNames::rules(),
            'last_name' => PersonalNames::rules(),

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'current_password' => ($input['email'] ?? null) !== $user->email
                ? ['required', 'current_password:web']
                : ['nullable', 'string'],
        ])->validateWithBag('updateProfileInformation');

        if ($input['email'] !== $user->email &&
            $user instanceof MustVerifyEmail) {
            $this->updateVerifiedUser($user, $input);
        } else {
            $user->forceFill([
                'name' => PersonalNames::fullName($input['first_name'], $input['last_name']),
                'first_name' => trim($input['first_name']),
                'last_name' => trim($input['last_name']),
                'email' => $input['email'],
            ])->save();
        }

        if ($user->wasChanged(['name', 'email'])) {
            try {
                app(ActivityLogger::class)->log('user.profile_updated', $user->getKey(), $user);
            } catch (\Throwable $exception) {
                report($exception);
            }
        }
    }

    /**
     * Update the given verified user's profile information.
     *
     * @param  array<string, string>  $input
     */
    protected function updateVerifiedUser(User $user, array $input): void
    {
        $user->forceFill([
            'name' => PersonalNames::fullName($input['first_name'], $input['last_name']),
            'first_name' => trim($input['first_name']),
            'last_name' => trim($input['last_name']),
            'email' => $input['email'],
            'email_verified_at' => null,
        ])->save();

        $user->sendEmailVerificationNotification();
    }
}
