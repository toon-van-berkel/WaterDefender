<?php

namespace App\Livewire\Pages\Donate;

use App\Livewire\Concerns\ProtectsAuthenticatedState;
use App\Models\Donation;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.dashboard'), Title('Donation details')]
class ShowDonation extends Component
{
    use ProtectsAuthenticatedState;

    #[Locked]
    public int $donationId;

    public function mount(int $donation): void
    {
        $this->donationId = $donation;
        $this->ownedDonation();
    }

    private function ownedDonation(): Donation
    {
        $donation = Donation::findOrFail($this->donationId);
        $this->authorize('view', $donation);

        return $donation;
    }

    public function render(): View
    {
        return view('livewire.pages.donate.show-donation', ['donation' => $this->ownedDonation()]);
    }
}
