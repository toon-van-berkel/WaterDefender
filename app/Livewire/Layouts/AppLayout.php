<?php

namespace App\Livewire\Layouts;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class AppLayout extends Component
{
    public function render(): View
    {
        return view('layouts.app');
    }
}
