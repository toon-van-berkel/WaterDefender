<?php

namespace App\Livewire\Components\Layout;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class Breadcrumbs extends Component
{
    public array $paths;

    public function boot()
    {
        // $path = request()->path();
        $this->paths = explode("/", request()->path());
    }

    public function render(): View
    {
        return view('components.layout.breadcrumbs');
    }
}
