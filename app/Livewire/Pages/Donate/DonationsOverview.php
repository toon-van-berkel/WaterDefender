<?php

namespace App\Livewire\Pages\Donate;

use App\Models\Donation;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.dashboard'), Title('My Donations')]
class DonationsOverview extends Component
{
    public float $monthlyAmount = 0;

    /**
     * @var array<int, array{
     *     id: int,
     *     date: string,
     *     amount: float|string,
     *     type: string
     * }>
     */
    public array $donations = [];

    public function mount(): void
    {
        $this->loadDonations();
    }

    public function loadDonations(): void
    {
        $user = auth()->user();

        if (! $user instanceof User) {
            abort(403);
        }

        $this->monthlyAmount = (float) $user->recurringDonations()
            ->where('status', 'active')
            ->sum('amount');

        $this->donations = $user->donations()
            ->latest('created_at')
            ->get()
            ->map(fn (Donation $donation) => [
                'id' => $donation->id,
                'date' => $donation->created_at->format('Y-m-d'),
                'amount' => $donation->amount,
                'type' => $donation->type,
            ])
            ->toArray();
    }

    public function render(): View
    {
        return view('pages.donations.show');
    }
}
