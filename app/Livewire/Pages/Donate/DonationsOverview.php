<?php

namespace App\Livewire\Pages\Donate;

use App\Models\Donation;
use App\Models\RecurringDonation;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app'), Title('My Donations')]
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
        // Temporary check until migrations are executed.
        if (! Schema::hasTable('donations') ||
            ! Schema::hasTable('recurring_donations')) {
            return;
        }

        $this->monthlyAmount = (float) RecurringDonation::query()
            ->where('user_id', auth()->id())
            ->where('status', 'active')
            ->sum('amount');

        $this->donations = Donation::query()
            ->where('user_id', auth()->id())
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
