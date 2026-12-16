<?php

namespace App\Livewire\Pages\Support;

use App\Events\ChatMessageSent;
use App\Livewire\Concerns\ProtectsAuthenticatedState;
use App\Models\Message;
use App\Models\SupportConversation;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * @phpstan-type ConversationMessage array<string, mixed>
 * @phpstan-type ConversationMeta array{chat_uuid: string, sender_name: string, status: string, assigned_to: int|null, assignee_name: string, unread_count: int, last_message_at: string|null}
 * @phpstan-type ConversationData array{sender_name: string, user_id: int|null, status: string, assigned_to: int|null, assignee_name: string, unread_count: int, messages: array<int, ConversationMessage>}
 */
#[Layout('layouts.dashboard'), Title('Support Inbox')]
class SupportInbox extends Component
{
    use ProtectsAuthenticatedState;

    protected function requiredAbility(): ?string
    {
        return 'access-support';
    }

    use WithPagination;

    #[Locked]
    public int $role = 1;

    public ?string $activeChatId = null;

    public string $replyMessage = '';

    public string $search = '';

    public string $statusFilter = 'open';

    public string $newRecipient = '';

    public string $newConversationMessage = '';

    public bool $showNewConversation = false;

    public string $assignmentMessage = '';

    /** @var array<string, ConversationData> */
    #[Locked]
    public array $conversations = [];

    /** @var array<int, ConversationMeta> */
    #[Locked]
    public array $conversationMeta = [];

    public int $conversationLimit = 20;

    public function mount(): void
    {
        $this->syncExistingConversations();
        $this->loadConversations();
    }

    /** @return array<string, string> */
    public function getListeners(): array
    {
        return [
            "echo-private:role.{$this->role},ChatMessageSent" => 'handleIncomingMessage',
        ];
    }

    /**
     * @param  array{chatMessage: array{chat_uuid: string, sender_name: string|null, is_staff: bool, user_id?: int|null}}  $event
     */
    public function handleIncomingMessage(array $event): void
    {
        $msg = $event['chatMessage'];
        $uuid = $msg['chat_uuid'];

        $conversation = SupportConversation::query()->firstOrNew(['chat_uuid' => $uuid]);
        $conversation->sender_name = ! $msg['is_staff']
            ? ($msg['sender_name'] ?: (isset($msg['user_id']) ? 'Logged in user' : 'Anonymous'))
            : ($conversation->sender_name ?: 'Anonymous');
        $conversation->status = 'open';
        $conversation->last_message_at = now();
        if (! $msg['is_staff'] && $this->activeChatId !== $uuid) {
            $conversation->unread_count = (int) $conversation->unread_count + 1;
        }
        $conversation->save();

        if (! $msg['is_staff']) {
            $this->loadConversations();

            return;
        }

        $this->loadConversations();
    }

    public function selectChat(string $chatId): void
    {
        $this->activeChatId = $chatId;
        SupportConversation::whereKey($chatId)->update(['unread_count' => 0]);
        $this->loadConversations();
    }

    public function updatedSearch(): void
    {
        $this->conversationLimit = 20;
        $this->loadConversations();
    }

    public function setStatusFilter(string $status): void
    {
        if (! in_array($status, ['all', 'open', 'pending', 'resolved', 'closed', 'spam'], true)) {
            return;
        }
        $this->statusFilter = $status;
        $this->conversationLimit = 20;
        $this->loadConversations();
    }

    public function setStatus(string $chatId, string $status): void
    {
        if (! in_array($status, ['open', 'pending', 'resolved', 'closed', 'spam'], true)) {
            return;
        }

        SupportConversation::whereKey($chatId)->update(['status' => $status]);
        $this->activeChatId = $chatId;
        $this->statusFilter = 'all';
        $this->assignmentMessage = 'Conversation moved to '.ucfirst($status).'.';
        $this->loadConversations();
    }

    public function assignToMe(string $chatId): void
    {
        SupportConversation::whereKey($chatId)->update([
            'assigned_to' => Auth::id(),
            'status' => 'open',
        ]);
        $this->activeChatId = $chatId;
        $this->statusFilter = 'open';
        $this->assignmentMessage = 'Assigned to you and moved to Open.';
        $this->loadConversations();
    }

    public function loadMore(): void
    {
        $this->conversationLimit += 20;
        $this->loadConversations();
    }

    public function openNewConversation(): void
    {
        $this->showNewConversation = true;
    }

    public function closeNewConversation(): void
    {
        $this->reset(['showNewConversation', 'newRecipient', 'newConversationMessage']);
    }

    public function createConversation(): void
    {
        $this->validate([
            'newRecipient' => 'required|string|max:255',
            'newConversationMessage' => 'required|string|max:1000',
        ]);

        $uuid = (string) Str::uuid();
        $conversation = SupportConversation::create([
            'chat_uuid' => $uuid,
            'sender_name' => $this->newRecipient,
            'status' => 'open',
            'assigned_to' => Auth::id(),
            'unread_count' => 0,
            'last_message_at' => now(),
        ]);

        $message = Message::create([
            'chat_uuid' => $uuid,
            'user_id' => Auth::id(),
            'sender_name' => Auth::user()->name,
            'body' => $this->newConversationMessage,
            'is_staff' => true,
        ]);

        ChatMessageSent::dispatch($message, $this->role);
        $this->activeChatId = $conversation->chat_uuid;
        $this->closeNewConversation();
        $this->loadConversations();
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

        SupportConversation::whereKey($this->activeChatId)->update([
            'status' => 'open',
            'assigned_to' => Auth::id(),
            'unread_count' => 0,
            'last_message_at' => now(),
        ]);

        ChatMessageSent::dispatch($message, $this->role);

        $this->reset('replyMessage');
        $this->loadConversations();
    }

    private function loadConversations(): void
    {
        $query = SupportConversation::query()
            ->with(['assignee:id,name'])
            ->when($this->statusFilter !== 'all', fn ($q) => $q->where('status', $this->statusFilter))
            ->when($this->search !== '', fn ($q) => $q->where('sender_name', 'like', '%'.$this->search.'%'))
            ->orderByRaw('COALESCE(last_message_at, created_at) desc');

        $rows = $query->limit($this->conversationLimit)->get();
        $this->conversations = [];

        $this->conversationMeta = [];

        foreach ($rows as $conversation) {
            $assigneeName = $conversation->assignee
                ? $conversation->assignee->name
                : 'Anonymous';
            $lastMessageAt = $conversation->getRawOriginal('last_message_at');

            $this->conversationMeta[] = [
                'chat_uuid' => $conversation->chat_uuid,
                'sender_name' => $conversation->sender_name,
                'status' => $conversation->status,
                'assigned_to' => $conversation->assigned_to,
                'assignee_name' => $assigneeName,
                'unread_count' => $conversation->unread_count,
                'last_message_at' => $lastMessageAt
                    ? Carbon::parse($lastMessageAt)->diffForHumans()
                    : null,
            ];
        }

        foreach ($rows as $conversation) {
            $messages = Message::where('chat_uuid', $conversation->chat_uuid)
                ->orderBy('created_at')
                ->get();
            $userId = $messages->first(
                fn (Message $message): bool => ! $message->is_staff && $message->user_id !== null,
            )?->user_id;
            $assigneeName = $conversation->assignee
                ? $conversation->assignee->name
                : 'Anonymous';

            $this->conversations[$conversation->chat_uuid] = [
                'sender_name' => $conversation->sender_name,
                'user_id' => $userId,
                'status' => $conversation->status,
                'assigned_to' => $conversation->assigned_to,
                'assignee_name' => $assigneeName,
                'unread_count' => $conversation->unread_count,
                'messages' => $messages->toArray(),
            ];
        }

        if ($this->activeChatId && isset($this->conversations[$this->activeChatId])) {
            return;
        }

        $this->activeChatId = array_key_first($this->conversations);
    }

    private function syncExistingConversations(): void
    {
        Message::query()
            ->with('user')
            ->orderBy('created_at')
            ->get()
            ->groupBy('chat_uuid')
            ->each(
                /** @param Collection<int, Message> $messages */
                function (Collection $messages, mixed $uuid) {
                    $uuid = (string) $uuid;
                    $latest = $messages->last();
                    if (! $latest instanceof Message) {
                        return;
                    }
                    $visitorMessage = $messages->firstWhere('is_staff', false);
                    $authenticatedMessage = $messages->first(
                        fn (Message $message): bool => ! $message->is_staff && $message->user_id !== null,
                    );
                    $userName = $authenticatedMessage?->user?->name;
                    $senderName = $authenticatedMessage
                        ? (filled($userName) ? $userName : 'Logged in user')
                        : (($visitorMessage instanceof Message
                            ? $visitorMessage->sender_name
                            : $latest->sender_name));

                    SupportConversation::query()->updateOrCreate(
                        ['chat_uuid' => $uuid],
                        [
                            'sender_name' => $senderName,
                            'last_message_at' => $latest->created_at,
                        ],
                    );
                },
            );
    }

    public function render(): View
    {
        return view('pages.support.inbox');
    }
}
