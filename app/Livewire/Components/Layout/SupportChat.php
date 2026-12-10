<?php

namespace App\Livewire\Components\Layout;

use App\Models\Message;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class SupportChat extends Component
{
    /** @var array<int, Message> */
    public array $messages;

    public function boot(): void
    {
        $this->messages = Message::with('user')
            ->latest()
            ->take(50)
            ->get()
            ->reverse()
            ->values()
            ->all();
    }

    public function render(): View
    {
        return view('components.layout.support-chat', ['messages' => $this->messages]);
    }
}
