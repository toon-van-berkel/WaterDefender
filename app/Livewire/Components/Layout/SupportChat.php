<?php

namespace App\Livewire\Components\Layout;

use App\Events\ChatMessageSent;
use App\Models\Message;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use Livewire\Component;

class SupportChat extends Component
{
    #[Locked]
    public string $chatId;

    #[Locked]
    public int $targetRole = 1;

    public string $newMessage = '';

    /** @var array<int, array<string, mixed>> */
    #[Locked]
    public array $messages = [];

    public function mount(): void
    {
        if (session('chat_owner_id') !== Auth::id()) {
            session()->forget('chat_uuid');
        }
        session()->put('chat_owner_id', Auth::id());
        $chatId = session()->get('chat_uuid');

        if (! $chatId && Auth::check()) {
            $existingUuid = Message::where('user_id', Auth::id())
                ->where('is_staff', false)
                ->latest()
                ->value('chat_uuid');

            if ($existingUuid) {
                $chatId = $existingUuid;
            }
        }

        $this->chatId = $chatId ?: (string) Str::uuid();
        session()->put('chat_uuid', $this->chatId);

        // Load full chat history from the database
        $this->messages = Message::where('chat_uuid', $this->chatId)
            ->orderBy('created_at')
            ->get()
            ->map(fn (Message $message): array => $message->toArray())
            ->all();
    }

    public function hydrate(): void
    {
        abort_unless(session('chat_uuid') === $this->chatId && session('chat_owner_id') === Auth::id(), 403);
    }

    public function newChat(): void
    {
        $this->chatId = (string) Str::uuid();
        session()->put('chat_uuid', $this->chatId);
        $this->reset(['messages', 'newMessage']);
        $this->dispatch('support-chat-reload');
    }

    public function sendMessage(): void
    {
        $this->validate([
            'newMessage' => 'required|string|max:1000',
        ]);

        $message = Message::create([
            'chat_uuid' => $this->chatId,
            'user_id' => Auth::id(), // null if anonymous guest
            'sender_name' => Auth::check() ? Auth::user()->name : 'Anonymous',
            'body' => $this->newMessage,
            'is_staff' => false,
        ]);

        ChatMessageSent::dispatch($message, $this->targetRole);

        $this->reset('newMessage');
    }

    /** @return array<string, string> */
    public function getListeners(): array
    {
        return [
            "echo:chat.{$this->chatId},ChatMessageSent" => 'receiveMessage',
        ];
    }

    /** @param array{chatMessage: array{id: int}} $event */
    public function receiveMessage(array $event): void
    {
        $message = Message::query()
            ->whereKey($event['chatMessage']['id'])
            ->where('chat_uuid', $this->chatId)
            ->firstOrFail();

        $this->messages[] = $message->toArray();
        $this->dispatch('support-chat-message-received');
    }

    public function render(): View
    {
        return view('components.layout.support-chat');
    }
}
