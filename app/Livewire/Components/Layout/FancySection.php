<?php

namespace App\Livewire\Components\Layout;

use Livewire\Component;

class FancySection extends Component
{
    public $imageUrl = "";
    public $topBgColorClass = "";
    public $bottomBgColorClass = "";

    public function render()
    {
        return view('components.layout.fancy-section');
    }
}
