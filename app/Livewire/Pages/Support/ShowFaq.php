<?php

namespace App\Livewire\Pages\Support;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app'), Title('FAQ')]
class ShowFaq extends Component
{
    public function render(): View
    {
        return view('pages.support.faq');
    }
}
