<?php

namespace App\Livewire\Components\Layout;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class Navbar extends Component
{
    public bool $showWave = true;

    public function render(): View
    {
        return view('components.layout.navbar');
    }
}
