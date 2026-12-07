<?php

namespace App\Livewire\Donate;

use App\Models\Donation;
use App\Models\recurring_donations;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app'), Title('My Donations')]
class DonationsOverview extends Component
{
    public float $monthlyAmount = 0;

    public array $donations = [];

    public function mount(): void
    {
        $this->loadDonations();
    }

    public function loadDonations(): void
    {
        // Temporary check until migrations are executed.
        if (!Schema::hasTable('donations') ||
            !Schema::hasTable('recurring_donations')) {
            return;
        }

        $this->monthlyAmount = (float) recurring_donations::query()
            ->whereNull('user_id')
            ->where('status', 'active')
            ->sum('amount');

        $this->donations = Donation::query()
            ->whereNull('user_id')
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
        return view('donations.show');
    }
}