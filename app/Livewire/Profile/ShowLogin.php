<?php

namespace App\Livewire\Profile;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app'), Title('Login')]
class ShowLogin extends Component
{
    public function render()
    {
        return view('pages.user.login');
    }
};

