<?php

namespace App\Livewire\Pages\Support;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use App\Models\User;

#[Layout('layouts.dashboard'), Title('Search Supporters')]
class SearchSupporter extends Component
{
    public string $search = '';
    public function render(): View
    {
        $supporters = User::query()
            ->where(function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%');
            })
            ->orderBy('name')
            ->get();

        return view('pages.support.search', [
            'supporters' => $supporters,
        ]);
    }
}
