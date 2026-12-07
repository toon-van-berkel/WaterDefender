<?php

namespace App\Livewire\Pages\About;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app'), Title('About Us')]
class ShowAbout extends Component
{
    public function render(): View
    {
        return view('pages.about.show');
    }
}
