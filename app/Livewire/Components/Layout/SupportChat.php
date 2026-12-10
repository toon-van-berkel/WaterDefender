<?php

namespace App\Livewire\Components\Layout;

use App\Events\ChatMessageSent;
use App\Models\Message;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Component;

class SupportChat extends Component
{
    public string $chatId;

    public int $targetRole = 1;

    public string $newMessage = '';

    public array $messages = [];

    public function mount(): void
    {
        $this->chatId = session()->remember('chat_uuid', fn () => (string) Str::uuid());

        // If a logged-in user previously chatted under their user_id, optionally resume that thread
        if (Auth::check()) {
            $existingUuid = Message::where('user_id', Auth::id())
                ->where('is_staff', false)
                ->latest()
                ->value('chat_uuid');

            if ($existingUuid) {
                $this->chatId = $existingUuid;
                session()->put('chat_uuid', $existingUuid);
            }
        }

        // Load full chat history from the database
        $this->messages = Message::where('chat_uuid', $this->chatId)
            ->orderBy('created_at')
            ->get()
            ->toArray();
    }

    public function sendMessage(): void
    {
        $this->validate([
            'newMessage' => 'required|string|max:1000',
        ]);

        $message = Message::create([
            'chat_uuid' => $this->chatId,
            'user_id' => Auth::id(), // null if anonymous guest
            'sender_name' => Auth::check() ? Auth::user()->name : 'Guest',
            'body' => $this->newMessage,
            'is_staff' => false,
        ]);

        ChatMessageSent::dispatch($message, $this->targetRole);

        $this->reset('newMessage');
    }

    public function getListeners(): array
    {
        return [
            "echo:chat.{$this->chatId},ChatMessageSent" => 'receiveMessage',
        ];
    }

    public function receiveMessage(array $event): void
    {
        $this->messages[] = $event['chatMessage'];
        $this->dispatch('support-chat-message-received');
    }

    public function render(): View
    {
        return view('components.layout.support-chat');
    }
}
