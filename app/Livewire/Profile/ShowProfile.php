<?php

namespace App\Livewire\Profile;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app'), Title('Profile')]
class ShowProfile extends Component
{
    public function render(): View
    {
        return view('profile.show');
    }
}
