<div class="support-inbox-page" x-data="{ mobileThreadOpen: false }">
    <header class="support-inbox-page__header">
        <div>
            <h1>Inbox</h1>
            <p>Manage conversations and get back to the people who need your help.</p>
        </div>
        {{-- <button type="button" class="support-inbox-page__new" wire:click="openNewConversation">
            <span aria-hidden="true">+</span>
            New conversation
        </button> --}}
    </header>

    <div class="support-inbox">
        <aside class="support-inbox__folders" aria-label="Inbox folders">
            <p class="support-inbox__folder-heading">Views</p>
            <nav class="support-inbox__filters" aria-label="Conversation status">
                @foreach ([
                        'open' => 'Open',
                        'pending' => 'Pending',
                        'resolved' => 'Resolved',
                        'closed' => 'Closed',
                        'spam' => 'Spam',
                        'all' => 'All conversations'
                    ]
                    as $status => $label)
                    <button
                        type="button"
                        wire:click="setStatusFilter('{{ $status }}')"
                        class="support-inbox__filter {{ $statusFilter === $status ? 'support-inbox__filter--active' : '' }}"
                    >
                        {{ $label }}
                    </button>
                @endforeach
            </nav>
        </aside>

        <aside class="support-inbox__list-panel" aria-label="Conversations">
            <header class="support-inbox__list-header">
                <div>
                    <p class="support-inbox__eyebrow">Conversations</p>
                    <h2>{{ ucfirst($statusFilter) }} conversations</h2>
                </div>
            </header>
            <label class="support-inbox__search">
                <span class="sr-only">Search conversations</span>
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search conversations" />
            </label>

            <div class="support-inbox__conversation-list">
                @forelse ($conversationMeta as $meta)
                    <button
                        type="button"
                        wire:click="selectChat('{{ $meta['chat_uuid'] }}')"
                        x-on:click="mobileThreadOpen = true"
                        class="support-inbox__conversation {{ $activeChatId === $meta['chat_uuid'] ? 'support-inbox__conversation--active' : '' }}"
                        aria-current="{{ $activeChatId === $meta['chat_uuid'] ? 'true' : 'false' }}"
                    >
                        <span class="support-inbox__avatar" aria-hidden="true">
                            {{ strtoupper(substr($meta['sender_name'], 0, 1)) }}
                        </span>
                        <span class="support-inbox__conversation-content">
                            <span class="support-inbox__conversation-top">
                                <span class="support-inbox__conversation-name">{{ $meta['sender_name'] }}</span>
                                <time>{{ $meta['last_message_at'] }}</time>
                            </span>
                            <span class="support-inbox__conversation-preview">
                                {{
                                    $conversations[$meta['chat_uuid']]['messages'][
                                        array_key_last($conversations[$meta['chat_uuid']]['messages'])
                                    ]['body'] ?? 'No messages yet'
                                }}
                            </span>
                            <span class="support-inbox__conversation-footer">
                                @if ($statusFilter === 'all')
                                    <span class="support-inbox__status support-inbox__status--{{ $meta['status'] }}">
                                        {{ ucfirst($meta['status']) }}
                                    </span>
                                @endif
                            </span>
                        </span>
                        @if ($meta['unread_count'] > 0)
                            <span class="support-inbox__unread" aria-label="{{ $meta['unread_count'] }} unread">
                                {{ $meta['unread_count'] }}
                            </span>
                        @endif
                    </button>
                @empty
                    <div class="support-inbox__empty">
                        <p>No conversations found</p>
                        <button type="button" wire:click="openNewConversation">Start a conversation</button>
                    </div>
                @endforelse
            </div>

            @if (count($conversationMeta) >= $conversationLimit)
                <button type="button" class="support-inbox__load-more" wire:click="loadMore">Load more</button>
            @endif
        </aside>

        <section
            class="support-inbox__thread"
            aria-label="Active conversation"
            x-bind:class="{ 'support-inbox__thread--mobile-open': mobileThreadOpen }"
        >
            @if ($activeChatId && isset($conversations[$activeChatId]))
                @php($chat = $conversations[$activeChatId])
                <header class="support-inbox__thread-header">
                    <button
                        type="button"
                        class="support-inbox__back"
                        x-on:click="mobileThreadOpen = false"
                        aria-label="Back to conversations"
                    >
                        Back
                    </button>
                    @if ($chat['user_id'])
                        <a
                            class="support-inbox__thread-person"
                            href="{{ route('supporter.profile', ['supporter' => $chat['user_id']]) }}"
                        >


                    @else
                        <div class="support-inbox__thread-person">
                    @endif
                    <span class="support-inbox__avatar support-inbox__avatar--large" aria-hidden="true">
                        {{ strtoupper(substr($chat['sender_name'], 0, 1)) }}
                    </span>
                    <div>
                        <h2>{{ $chat['sender_name'] }}</h2>
                        <p>{{
                            $chat['assignee_name']
                                ? 'Assigned to ' . $chat['assignee_name']
                                : 'Unassigned'
                        }}</p>
                    </div>
                    @if ($chat['user_id'])
                        </a>
                    @else
    </div>
    @endif
    <div class="support-inbox__thread-actions">
        @if ($chat['assigned_to'] === auth()->id())
            <button type="button" class="support-inbox__assigned" disabled>Assigned to you</button>
        @else
            <button type="button" wire:click="assignToMe('{{ $activeChatId }}')" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="assignToMe">Assign to me</span>
                <span wire:loading wire:target="assignToMe">Assigning...</span>
            </button>
        @endif
        <select
            wire:key="status-{{ $activeChatId }}"
            wire:change="setStatus('{{ $activeChatId }}', $event.target.value)"
            aria-label="Conversation status"
        >
            @foreach (['open', 'pending', 'resolved', 'closed', 'spam'] as $status)
                <option value="{{ $status }}" @selected($chat['status'] === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
    </div>
    </header>
    @if ($assignmentMessage !== '')
        <p class="support-inbox__assignment-message" role="status">{{ $assignmentMessage }}</p>
    @endif

    <div
        class="support-inbox__messages"
        x-init="
            $nextTick(() => {
                $el.scrollTop = $el.scrollHeight;
            })
        "
    >
        @foreach ($chat['messages'] as $message)
            <article
                class="support-inbox__message {{ $message['is_staff'] ? 'support-inbox__message--staff' : 'support-inbox__message--visitor' }}"
            >
                <span class="support-inbox__sender">{{ $message['sender_name'] }}</span>
                <span class="support-inbox__bubble">{{ $message['body'] }}</span>
                <time>{{
                    \Illuminate\Support\Carbon::parse($message['created_at'])->format(
                        'H:i',
                    )
                }}</time>
            </article>
        @endforeach
    </div>

    <form wire:submit="sendReply" class="support-inbox__form">
        <input type="text" wire:model="replyMessage" placeholder="Write a reply..." aria-label="Reply" rows="3" />
        <div class="support-inbox__form-actions">
            @error('replyMessage')
                <span class="support-inbox__error">{{ $message }}</span>
            @enderror
            <button type="submit" class="support-inbox__send">Send&nbsp;reply</button>
        </div>
    </form>
    @else

    @endif
    </section>

    @if ($showNewConversation)
        <div class="support-inbox__modal" role="dialog" aria-modal="true" aria-labelledby="new-conversation-title">
            <button
                type="button"
                class="support-inbox__modal-backdrop"
                wire:click="closeNewConversation"
                aria-label="Close new conversation"
            ></button>
            <form wire:submit="createConversation" class="support-inbox__modal-panel">
                <header>
                    <h2 id="new-conversation-title">New conversation</h2>
                    <button type="button" wire:click="closeNewConversation" aria-label="Close">x</button>
                </header>
                <label>
                    Recipient name
                    <input type="text" wire:model="newRecipient" placeholder="Name or email" />
                    @error('newRecipient')
                        <span class="support-inbox__error">{{ $message }}</span>
                    @enderror
                </label>
                <label>
                    Message
                    <textarea wire:model="newConversationMessage" rows="5" placeholder="Write a message..."></textarea>
                    @error('newConversationMessage')
                        <span class="support-inbox__error">{{ $message }}</span>
                    @enderror
                </label>
                <div class="support-inbox__modal-actions">
                    <button type="button" wire:click="closeNewConversation">Cancel</button>
                    <button type="submit" class="support-inbox__send">Start conversation</button>
                </div>
            </form>
        </div>
    @endif
</div>
</div>
