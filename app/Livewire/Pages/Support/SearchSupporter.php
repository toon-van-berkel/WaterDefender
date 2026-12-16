<?php

namespace App\Livewire\Pages\Support;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.dashboard'), Title('Search Supporters')]
class SearchSupporter extends Component
{
    public function render(): View
    {
        return view('pages.support.search');
    }
}
