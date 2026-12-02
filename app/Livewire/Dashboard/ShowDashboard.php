<?php

namespace App\Livewire\Dashboard;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app'), Title('Dashboard')]
class ShowDashboard extends Component
{
    public function render(): View
    {
        return view('livewire.dashboard.show-dashboard');
    }
}
