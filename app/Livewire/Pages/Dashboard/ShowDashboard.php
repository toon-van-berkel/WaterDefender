<?php

namespace App\Livewire\Pages\Dashboard;

use App\Livewire\Concerns\ProtectsAuthenticatedState;
use App\Models\Donation;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::dashboard'), Title('Dashboard')]
class ShowDashboard extends Component
{
    use ProtectsAuthenticatedState;

    public string $path;

    public int $donationAmount = 0;

    public function boot(): void
    {
        $this->path = request()->path();
    }

    public function render(): View
    {
        $userId = auth()->user()->id;

        $temp = Donation::where('user_id', $userId)->sum('amount');

        if ($temp > 0) {
            $this->donationAmount = (int) $temp * 53;
        }

        return view('pages.dashboard.show');
    }
}
