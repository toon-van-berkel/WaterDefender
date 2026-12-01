<?php

namespace App\Livewire\About;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app'), Title('About Us')]
class ShowAbout extends Component
{
    public function render()
    {
        return view('about.show');
    }
}
