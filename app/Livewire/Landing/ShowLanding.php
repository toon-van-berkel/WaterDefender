<?php

namespace App\Livewire\Landing;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app'), Title('Home')]
class ShowLanding extends Component
{
    public function render()
    {
        return view('landing.show');
    }
}
