<?php

namespace App\Livewire\Pages\Admin;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.dashboard'), Title('Donation history')]
class ShowDonationHistory extends Component
{
    public User $supporter;

    public function mount(User $supporter): void
    {
        Gate::authorize('view-donation-history');

        $this->supporter = $supporter;
    }

    public function render(): View
    {
        $donations = $this->supporter->donations()
            ->latest()
            ->get();

        return view('pages.admin.donation-history', [
            'donations' => $donations,
        ]);
    }
}
