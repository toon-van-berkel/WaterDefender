<?php

namespace App\Support;

use App\Models\ActivityLog;
use App\Models\Donation;
use App\Models\User;

class ActivityPresenter
{
    /** @return array<string, string> */
    public function types(): array
    {
        return [
            'signed-in' => 'Signed in',
            'signed-out' => 'Signed out',
            'account-created' => 'Account created',
            'guest-account-created' => 'Guest account created',
            'account-activated' => 'Account activated',
            'personal-information-updated' => 'Personal information updated',
            'role-updated' => 'Role updated',
            'account-disabled' => 'Account disabled',
            'donation-received' => 'Donation received',
        ];
    }

    /** @return array<string, string> */
    public function events(): array
    {
        return [
            'signed-in' => 'auth.login',
            'signed-out' => 'auth.logout',
            'account-created' => 'user.created',
            'guest-account-created' => 'user.guest_created',
            'account-activated' => 'user.activated',
            'personal-information-updated' => 'user.profile_updated',
            'role-updated' => 'user.role_updated',
            'account-disabled' => 'user.disabled',
            'donation-received' => 'donation.received',
        ];
    }

    /** @return array{title: string, icon: string, description: string} */
    public function present(ActivityLog $activity): array
    {
        $type = $activity->event;
        $title = $this->types()[array_search($type, $this->events(), true) ?: ''] ?? 'Activity recorded';
        $person = $this->personName($activity->user);

        return [
            'title' => $title,
            'icon' => match ($type) {
                'auth.login', 'auth.logout' => 'logout',
                'user.created', 'user.guest_created' => 'user',
                'user.activated' => 'check',
                'user.profile_updated' => 'person',
                'user.role_updated', 'user.disabled' => 'person',
                'donation.received' => 'wallet',
                default => 'support',
            },
            'description' => match ($type) {
                'auth.login' => $this->accountAction($activity, $person, 'logged into their account'),
                'auth.logout' => $this->accountAction($activity, $person, 'logged out of their account'),
                'user.created' => $this->accountCreated($activity, false),
                'user.guest_created' => $this->accountCreated($activity, true),
                'user.activated' => $this->accountActivated($activity),
                'user.profile_updated' => $this->profileUpdated($person, $activity->user_id),
                'user.role_updated' => 'An administrator updated an account role.',
                'user.disabled' => 'An administrator disabled an account.',
                'donation.received' => $this->donationReceived($activity->subject),
                default => 'A change was recorded, but more details are unavailable.',
            },
        ];
    }

    private function accountAction(ActivityLog $activity, ?string $person, string $action): string
    {
        if ($person !== null) {
            return "{$person} {$action}.";
        }

        if ($activity->user_id !== null || $activity->subject_type === (new User)->getMorphClass()) {
            return "A deleted user {$action}.";
        }

        return str_starts_with($action, 'logged into')
            ? 'An anonymous visitor logged into an account.'
            : 'An anonymous visitor logged out of an account.';
    }

    private function accountCreated(ActivityLog $activity, bool $guest): string
    {
        $subject = $activity->subject;

        if (! $subject instanceof User) {
            if ($activity->subject_type === (new User)->getMorphClass()) {
                return $guest
                    ? 'A deleted guest user’s account was created.'
                    : 'An account was created for a user whose details are no longer available.';
            }

            return $guest
                ? 'A guest account was created, but the person’s details are unavailable.'
                : 'An account was created, but the person’s details are unavailable.';
        }

        $person = $this->personName($subject);

        if ($person === null) {
            return $guest ? 'An anonymous supporter created a guest account.' : 'An anonymous supporter created an account.';
        }

        return $guest ? "{$person}'s guest account was created." : "{$person} created an account.";
    }

    private function accountActivated(ActivityLog $activity): string
    {
        $person = $activity->subject instanceof User ? $this->personName($activity->subject) : null;

        if ($person !== null) {
            return "{$person} activated their account.";
        }

        return $activity->subject_type === (new User)->getMorphClass()
            ? 'A deleted user’s account was activated.'
            : 'An account was activated, but the person’s details are unavailable.';
    }

    private function profileUpdated(?string $person, ?int $userId): string
    {
        if ($person !== null) {
            return "{$person} updated their personal information.";
        }

        return $userId !== null
            ? 'A deleted user’s personal information was updated.'
            : 'A person’s information was updated, but their details are unavailable.';
    }

    private function donationReceived(mixed $subject): string
    {
        if (! $subject instanceof Donation) {
            return 'A donation was received, but its details are unavailable.';
        }

        $name = trim(($subject->donor_first_name ?? '').' '.($subject->donor_last_name ?? ''));
        $person = $name !== '' ? $name : $subject->donor_email;
        $paymentMethod = $subject->paymentMethodLabel();
        $amount = '€'.number_format((float) $subject->amount, 2);

        return $person !== null && $person !== ''
            ? "{$person} donated {$amount} using {$paymentMethod}."
            : "An anonymous supporter donated {$amount} using {$paymentMethod}.";
    }

    private function personName(?User $user): ?string
    {
        if ($user === null) {
            return null;
        }

        $name = trim($user->name);

        return $name !== '' ? $name : $user->email;
    }
}
