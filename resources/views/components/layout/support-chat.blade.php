<div
    class="support-chat"
    x-on:support-chat-reload.window="window.location.reload()"
    x-init="$nextTick(() => ($refs.messages.scrollTop = $refs.messages.scrollHeight))"
    x-on:support-chat-message-received.window="
        $nextTick(() => ($refs.messages.scrollTop = $refs.messages.scrollHeight))
    "
>
    <button
        id="open-support-chat-button"
        command="show-support-chat"
        popovertarget="support-chat-dialog"
        commandfor="support-chat-dialog"
        class="support-chat__launch"
        aria-label="Open support chat"
        title="Open support chat"
    >
        <x-svg.support />
    </button>

    <dialog
        popover
        id="support-chat-dialog"
        closedby="any"
        x-on:toggle="$nextTick(() => ($refs.messages.scrollTop = $refs.messages.scrollHeight))"
        class="popup support-chat__dialog"
        aria-labelledby="support-chat-title"
    >
        <div class="support-chat__layout">
            <div class="support-chat__header">
                <button
                    class="support-chat__button"
                    wire:click="newChat"
                    type="button"
                    aria-label="Make new support chat"
                >
                    New
                </button>
                <h3 id="support-chat-title" class="support-chat__title">Support</h3>
                <button
                    class="support-chat__button support-chat__close"
                    type="button"
                    popovertarget="support-chat-dialog"
                    popovertargetaction="hide"
                    aria-label="Close support chat"
                >
                    Close
                </button>
            </div>
            <div class="support-chat__panel">
                <div x-ref="messages" class="support-chat__messages">
                    @foreach ($messages as $msg)
                        <div
                            class="support-chat__message {{ $msg['is_staff'] ? 'support-chat__message--staff' : 'support-chat__message--visitor' }}"
                        >
                            <span class="support-chat__sender">{{ $msg['sender_name'] }}</span>
                            <span
                                class="support-chat__bubble {{ $msg['is_staff'] ? 'support-chat__bubble--staff' : 'support-chat__bubble--visitor' }}"
                            >
                                {{ $msg['body'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
                <form wire:submit="sendMessage" class="support-chat__form">
                    <input
                        type="text"
                        wire:model="newMessage"
                        placeholder="Type a message..."
                        class="support-chat__input"
                        aria-label="Chat message"
                    />
                    <button type="submit" class="support-chat__send">Send</button>
                </form>
            </div>
        </div>
    </dialog>
</div>
