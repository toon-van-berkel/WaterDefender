<?php

namespace App\Livewire\Pages\Profile;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.dashboard'), Title('Profile')]
class ShowProfile extends Component
{
    public string $name = '';

    public string $email = '';

    public string $initials = '';

    public bool $isPublic = false;

    public function mount(): void
    {
        $user = auth()->user();

        if ($user === null) {
            return;
        }

        $this->name = trim((string) $user->name);
        $this->email = trim((string) $user->email);
        $this->initials = $this->makeInitials($this->name, $this->email);
    }

    protected function makeInitials(string $name, string $email): string
    {
        $parts = preg_split('/\s+/', trim($name), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        if (count($parts) >= 2) {
            return mb_strtoupper(mb_substr($parts[0], 0, 1).mb_substr($parts[array_key_last($parts)], 0, 1));
        }

        if (count($parts) === 1) {
            return mb_strtoupper(mb_substr($parts[0], 0, 1));
        }

        $email = trim($email);

        if ($email === '') {
            return '';
        }

        return mb_strtoupper(mb_substr($email, 0, 1).'@'.mb_substr($email, -1));
    }

    public function render(): View
    {
        return view('pages.profile.show');
    }
}
