<?php

namespace App\Livewire\Concerns;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;

trait ProtectsAuthenticatedState
{
    #[Locked]
    public ?int $componentOwnerId = null;

    #[Locked]
    public ?string $componentSession = null;

    public function bootProtectsAuthenticatedState(): void
    {
        abort_unless(auth()->check(), 403);

        if (($ability = $this->requiredAbility()) !== null) {
            Gate::authorize($ability);
        }
    }

    public function mountProtectsAuthenticatedState(): void
    {
        $this->componentOwnerId = (int) auth()->id();
        if (! session()->has('livewire_state_nonce')) {
            session()->put('livewire_state_nonce', Str::random(32));
        }
        $this->componentSession = $this->authenticatedSessionFingerprint();
    }

    public function hydrateProtectsAuthenticatedState(): void
    {
        abort_unless(
            $this->componentOwnerId !== null
                && $this->componentOwnerId === (int) auth()->id()
                && $this->componentSession !== null && session()->has('livewire_state_nonce')
                && hash_equals($this->componentSession, $this->authenticatedSessionFingerprint()),
            403,
        );
    }

    protected function requiredAbility(): ?string
    {
        return null;
    }

    private function authenticatedSessionFingerprint(): string
    {
        return hash_hmac('sha256', session('livewire_state_nonce').'|'.auth()->id(), (string) config('app.key'));
    }
}
