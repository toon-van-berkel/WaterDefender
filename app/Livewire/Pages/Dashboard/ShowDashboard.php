<?php

namespace App\Livewire\Pages\Dashboard;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::dashboard'), Title('Dashboard')]
class ShowDashboard extends Component
{
    public string $path;

    public function boot(): void
    {
        $this->path = request()->path();
    }

    public function render(): View
    {
        return view('pages.dashboard.show');
    }
}
