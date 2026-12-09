<?php

namespace App\Livewire\Pages\Support;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use App\Models\User;

#[Layout('layouts.dashboard'), Title('Supporter Profile')]
class ShowSupporterProfile extends Component
{
    public User $supporter;

    public function mount(User $supporter): void
    {
        $this->supporter = $supporter;
    }

    public function render(): View
    {
        return view('pages.support.profile', [
            'supporter' => $this->supporter,
        ]);
    }
}
