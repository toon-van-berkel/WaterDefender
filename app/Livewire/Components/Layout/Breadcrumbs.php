<?php

namespace App\Livewire\Components\Layout;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class Breadcrumbs extends Component
{
    /** @var list<string> */
    public array $paths;

    public function boot(): void
    {
        $this->paths = explode('/', request()->path());
    }

    public function render(): View
    {
        return view('components.layout.breadcrumbs');
    }
}
