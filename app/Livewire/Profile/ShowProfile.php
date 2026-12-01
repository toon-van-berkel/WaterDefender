<?php

namespace App\Livewire\Profile;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app'), Title('Profile')]
class ShowProfile extends Component
{
    public function render()
    {
        return view('profile.show');
    }
}
