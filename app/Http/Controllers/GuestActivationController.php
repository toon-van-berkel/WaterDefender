<?php

namespace App\Http\Controllers;

use App\Actions\Fortify\PasswordValidationRules;
use App\Models\User;
use App\Services\GuestActivationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;

class GuestActivationController extends Controller
{
    use PasswordValidationRules;

    public function show(User $user, string $emailHash): Response
    {
        $this->ensureActivatable($user, $emailHash);

        // Opening the activation link must not activate the account.
        // Email security scanners may open links automatically.
        return response()
            ->view('pages.user.activate')
            ->header('Cache-Control', 'no-store')
            ->header('Referrer-Policy', 'no-referrer');
    }

    public function store(
        Request $request,
        User $user,
        string $emailHash,
    ): RedirectResponse {
        $this->ensureActivatable($user, $emailHash);

        // Reuse Fortify's existing password requirements to keep
        // regular registration and guest activation consistent.
        $request->validate([
            'password' => $this->passwordRules(),
        ]);

        // Activate the existing guest account instead of creating
        // a new user, preserving the original donation history.
        //
        // The conditional update prevents concurrent activation
        // requests from overwriting an already activated account.
        $updated = User::query()
            ->whereKey($user->id)
            ->where('email', $user->email)
            ->where('is_guest', true)
            ->whereNull('password')
            ->whereNull('deleted_at')
            ->update([
                'password' => Hash::make(
                    $request->string('password')->toString()
                ),
                'email_verified_at' => now(),
                'is_guest' => false,
                'remember_token' => null,
            ]);

        abort_unless($updated === 1, 403);

        return redirect()->route('login.show');
    }

    private function ensureActivatable(
        User $user,
        string $emailHash,
    ): void {
        // Bind the activation link to the user's email address.
        // Changing the email invalidates existing activation links.
        $expectedHash = GuestActivationService::emailHash($user);

        // Only inactive, non-deleted guest accounts without
        // authentication credentials are eligible for activation.
        abort_unless(
            $user->is_guest
            && $user->password === null
            && $user->getAttribute('deleted_at') === null
            && hash_equals($expectedHash, $emailHash),
            403,
        );
    }
}
