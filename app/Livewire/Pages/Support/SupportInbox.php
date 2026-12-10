<?php

namespace App\Livewire\Pages\Support;

use App\Events\ChatMessageSent;
use App\Models\User;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.dashboard'), Title('Supporter Profile')]
class SupportInbox extends Component
{
    public int $role = 1; // Support role ID
    public ?string $activeChatId = null;
    public string $replyMessage = '';

    // ['chat_uuid' => ['sender_name' => '...', 'messages' => [...]]]
    public array $conversations = [];

    public function mount(): void
    {
        $user = Auth::user();
        abort_unless($user instanceof User && $user->hasRole($this->role), 403);

        // Load all existing conversations ordered chronologically
        $grouped = Message::orderBy('created_at')
            ->get()
            ->groupBy('chat_uuid');

        foreach ($grouped as $uuid => $msgs) {
            $visitorMsg = $msgs->firstWhere('is_staff', false);

            $this->conversations[$uuid] = [
                'sender_name' => $visitorMsg?->sender_name ?? 'Guest',
                'messages' => $msgs->toArray(),
            ];
        }

        // Open the first conversation automatically if one exists
        $this->activeChatId = array_key_first($this->conversations);
    }

    public function getListeners(): array
    {
        return [
            "echo-private:role.{$this->role},ChatMessageSent" => 'handleIncomingMessage',
        ];
    }

    public function handleIncomingMessage(array $event): void
    {
        $msg = $event['chatMessage'];
        $uuid = $msg['chat_uuid'];

        if (! isset($this->conversations[$uuid])) {
            $this->conversations[$uuid] = [
                'sender_name' => $msg['is_staff'] ? 'Guest' : $msg['sender_name'],
                'messages' => [],
            ];
        }

        // Update display name if the visitor sent a message (e.g., if they logged in)
        if (! $msg['is_staff']) {
            $this->conversations[$uuid]['sender_name'] = $msg['sender_name'];
        }

        $this->conversations[$uuid]['messages'][] = $msg;

        if (! $this->activeChatId) {
            $this->activeChatId = $uuid;
        }
    }

    public function selectChat(string $chatId): void
    {
        $this->activeChatId = $chatId;
    }

    public function sendReply(): void
    {
        if (! $this->activeChatId) {
            return;
        }

        $this->validate([
            'replyMessage' => 'required|string|max:1000',
        ]);

        $message = Message::create([
            'chat_uuid' => $this->activeChatId,
            'user_id' => Auth::id(),
            'sender_name' => Auth::user()->name,
            'body' => $this->replyMessage,
            'is_staff' => true,
        ]);

        ChatMessageSent::dispatch($message, $this->role);

        $this->reset('replyMessage');
    }

    public function render()
    {
        return view('pages.support.inbox');
    }
}
