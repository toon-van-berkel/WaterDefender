<?php

namespace App\Livewire\Components\Layout;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class FancySection extends Component
{
    public $imageUrl = "";
    public $topBgColorClass = "";
    public $bottomBgColorClass = "";

    public function render(): View
    {
        return view('components.layout.fancy-section');
    }
}
