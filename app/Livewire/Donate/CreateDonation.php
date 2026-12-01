<?php

namespace App\Livewire\Donate;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app'), Title('Donate')]
class CreateDonation extends Component
{
    public string $frequency = 'one_time';
    public string $country = '';
    public $amount = null;
    public string $paymentMethod = '';

    public function selectFrequency(string $frequency): void
    {
        if (in_array($frequency, ['one_time', 'monthly'], true)) {
            $this->frequency = $frequency;
        }
    }

    public function selectAmount(int $amount): void
    {
        if (in_array($amount, [10, 25, 50], true)) {
            $this->amount = $amount;
        }
    }

    public function render()
    {
        return view('donations.create');
    }
}