<?php

namespace App\Livewire\Donate;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app'), Title('My Donations')]
class donationsOverview extends Component
{
    public float $monthlyAmount = 20;

    public array $donations = [
        [
            'id' => 1,
            'date' => '2026-12-02',
            'amount' => 20,
            'type' => 'monthly',
        ],
        [
            'id' => 2,
            'date' => '2026-11-25',
            'amount' => 50,
            'type' => 'one_time',
        ],
        [
            'id' => 3,
            'date' => '2026-11-02',
            'amount' => 20,
            'type' => 'monthly',
        ],
    ];

    public function render(): View
    {
        return view('donations.show');
    }
}