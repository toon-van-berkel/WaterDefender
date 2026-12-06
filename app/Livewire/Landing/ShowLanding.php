<?php

namespace App\Livewire\Landing;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app'), Title('Home')]
class ShowLanding extends Component
{
    public function render(): View
    {
        return view('pages.landing.show');
    }
}
