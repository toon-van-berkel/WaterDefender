<?php

namespace App\Http\Controllers;

use App\Actions\Fortify\PasswordValidationRules;
use App\Models\Donation;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\Donations\DonorProfileService;
use App\Services\GuestActivationService;
use App\Support\PersonalNames;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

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

        if (! $request->has('first_name') || ! $request->has('last_name')) {
            $donation = (! $user->first_name || ! $user->last_name) ? $this->eligibleDonation($user) : null;
            $request->merge([
                'first_name' => $request->input('first_name', $user->first_name ?: $donation?->donor_first_name),
                'last_name' => $request->input('last_name', $user->last_name ?: $donation?->donor_last_name),
            ]);
        }

        // Reuse Fortify's existing password requirements to keep
        // regular registration and guest activation consistent.
        $validated = $request->validate([
            'first_name' => PersonalNames::rules(),
            'last_name' => PersonalNames::rules(),
            'password' => $this->passwordRules(),
            'import_donor_information' => ['nullable', 'boolean'],
            'donation_id' => ['nullable', 'integer', 'required_if:import_donor_information,1'],
            'import_token' => ['nullable', 'string', 'required_if:import_donor_information,1'],
        ]);

        $importDonation = null;

        if ($request->boolean('import_donor_information')) {
            $importDonation = $this->eligibleDonation($user, (int) $validated['donation_id']);
            abort_unless(
                $importDonation !== null
                && hash_equals($this->snapshotToken($importDonation, $this->donationSnapshot($importDonation)), (string) $validated['import_token']),
                403,
            );
        }

        // Activate the existing guest account instead of creating
        // a new user, preserving the original donation history.
        //
        // The conditional update prevents concurrent activation
        // requests from overwriting an already activated account.
        DB::transaction(function () use ($user, $request, $importDonation, $validated): void {
            $updated = User::query()
                ->whereKey($user->id)
                ->where('email', $user->email)
                ->where('is_guest', true)
                ->whereNull('password')
                ->whereNull('deleted_at')
                ->where('guest_activation_token_hash', $user->guest_activation_token_hash)
                ->update([
                    'first_name' => trim($validated['first_name']),
                    'last_name' => trim($validated['last_name']),
                    'name' => PersonalNames::fullName($validated['first_name'], $validated['last_name']),
                    'password' => Hash::make($request->string('password')->toString()),
                    'email_verified_at' => now(),
                    'is_guest' => false,
                    'remember_token' => null,
                    'guest_activation_token_hash' => null,
                ]);

            abort_unless($updated === 1, 403);

            try {
                app(ActivityLogger::class)->log('user.activated', $user->id, $user, 'user.activated:'.$user->id);
            } catch (\Throwable $exception) {
                report($exception);
            }

            if ($importDonation !== null) {
                $currentDonation = $this->eligibleDonation($user, $importDonation->id, lock: true);
                abort_unless(
                    $currentDonation !== null
                    && hash_equals($this->snapshotToken($currentDonation, $this->donationSnapshot($currentDonation)), (string) $validated['import_token']),
                    403,
                );

                app(DonorProfileService::class)->import($user->refresh(), $this->donationSnapshot($currentDonation));
            }
        });

        return redirect()->route('login.show');
    }

    private function ensureActivatable(
        User $user,
        string $emailHash,
    ): void {
        // Bind the activation link to the user's email address.
        // Changing the email invalidates existing activation links.
        $expectedHash = GuestActivationService::emailHash($user);
        $token = request()->query('token');
        $storedHash = $user->guest_activation_token_hash;

        // Only inactive, non-deleted guest accounts without
        // authentication credentials are eligible for activation.
        abort_unless(
            $user->is_guest
            && $user->password === null
            && $user->getAttribute('deleted_at') === null
            && ($storedHash === null
                ? $token === null
                : is_string($token) && hash_equals($storedHash, hash('sha256', $token)))
            && hash_equals($expectedHash, $emailHash),
            403,
        );
    }

    private function eligibleDonation(User $user, ?int $id = null, bool $lock = false): ?Donation
    {
        $query = Donation::query()
            ->whereBelongsTo($user)
            ->where('type', 'one_time')
            ->whereNotNull('stripe_checkout_session_id')
            ->whereNotNull('stripe_payment_intent_id')
            ->whereRaw('LOWER(donor_email) = ?', [Str::lower($user->email)])
            ->when($id !== null, fn (Builder $query) => $query->whereKey($id))
            ->latest('id');

        if ($lock) {
            $query->lockForUpdate();
        }

        return $query->first();
    }

    /** @return array<string, string|null> */
    private function donationSnapshot(Donation $donation): array
    {
        return Arr::only($donation->getAttributes(), [
            'donor_first_name', 'donor_last_name', 'donor_email', 'donor_place_of_residence',
            'donor_address', 'donor_postal_code', 'donor_country', 'donor_type',
            'donor_company_name', 'billing_address', 'billing_postal_code', 'billing_city',
        ]);
    }

    /** @param array<string, string|null> $snapshot */
    private function snapshotToken(Donation $donation, array $snapshot): string
    {
        return hash_hmac(
            'sha256',
            $donation->getKey().'|'.json_encode($snapshot, JSON_THROW_ON_ERROR),
            (string) config('app.key'),
        );
    }
}
