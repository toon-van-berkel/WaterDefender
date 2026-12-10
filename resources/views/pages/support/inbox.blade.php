<div class="flex h-4/6 min-h-0 rounded-lg border bg-white shadow">
    <!-- Left Sidebar: Active Conversations -->
    <div class="h-full min-h-0 flex-1 overflow-y-auto border-r p-3">
        <h3 class="mb-2 text-sm font-bold text-gray-600">Active Chats</h3>
        @forelse ($conversations as $id => $chat)
            <button
                wire:click="selectChat('{{ $id }}')"
                class="w-full text-left p-2 rounded mb-1 {{ $activeChatId === $id ? 'bg-blue-100 font-semibold' : 'hover:bg-gray-100' }}"
            >
                <div class="truncate">{{ $chat['sender_name'] }}</div>
                <div class="truncate text-xs text-gray-500">{{ end($chat['messages'])['body'] ?? '' }}</div>
            </button>
        @empty
            <p class="text-xs text-gray-400">Waiting for visitors...</p>
        @endforelse
    </div>

    <!-- Right Panel: Active Chat Thread -->
    <div class="flex min-h-0 flex-2 flex-col p-4">
        @if ($activeChatId && isset($conversations[$activeChatId]))
            <div class="mb-3 flex flex-1 flex-col space-y-2 overflow-y-auto">
                @foreach ($conversations[$activeChatId]['messages'] as $msg)
                    <div class="{{ $msg['is_staff'] ? 'text-right' : 'text-left' }}">
                        <span class="block text-xs text-gray-500">{{ $msg['sender_name'] }}</span>
                        <span
                            class="inline-block px-3 py-1 rounded-lg {{ $msg['is_staff'] ? 'bg-blue-600 text-white' : 'bg-gray-200' }}"
                        >
                            {{ $msg['body'] }}
                        </span>
                    </div>
                @endforeach
            </div>

            <form wire:submit="sendReply" class="flex gap-2">
                <input
                    type="text"
                    wire:model="replyMessage"
                    placeholder="Reply to visitor..."
                    class="flex-1 rounded border px-3 py-1"
                />
                <button type="submit" class="rounded bg-blue-600 px-4 py-1 text-white">Reply</button>
            </form>
        @else
            <div class="m-auto text-sm text-gray-400">Select a conversation to reply</div>
        @endif
    </div>
</div>
