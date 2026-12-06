<?php

namespace App\Livewire\Pages\Profile;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app'), Title('Login')]
class ShowLogin extends Component
{
    public function render(): View
    {
        return view('pages.user.login');
    }
}
