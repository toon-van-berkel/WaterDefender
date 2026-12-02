<?php

namespace App\Http\Livewire\Profile;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app'), Title('Register')]
class ShowCreate extends Component
{
    public function render()
    {
        return view('pages.user.⚡register');
    }
};

