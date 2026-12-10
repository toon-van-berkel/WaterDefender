<div
    class="z-10"
    x-data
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
        class="fixed right-4 bottom-4 rounded-full bg-orange-300 p-2 shadow-2xl"
    >
        <x-svg.support class="h-8 w-8" />
    </button>

    <dialog
        popover
        id="support-chat-dialog"
        closedby="any"
        x-on:toggle="$nextTick(() => ($refs.messages.scrollTop = $refs.messages.scrollHeight))"
        class="fixed top-auto right-4 bottom-4 left-auto h-2/3 w-[calc(100%-2rem)] rounded-2xl bg-orange-300 p-2 shadow md:w-2/3 lg:w-lg"
    >
        <div class="flex size-full min-h-0 flex-col gap-2">
            <div class="grid grid-cols-[1fr_auto_1fr] justify-between rounded-md bg-orange-400 px-4 py-2">
                <div></div>
                <h3 class="font-bold">Support</h3>
                <button
                    class="flex items-center justify-end"
                    type="button"
                    popovertarget="support-chat-dialog"
                    popovertargetaction="hide"
                >
                    Close
                </button>
            </div>
            <div class="flex min-h-0 flex-1 flex-col rounded-md bg-white p-2">
                <div x-ref="messages" class="mb-4 h-full space-y-2 overflow-y-auto">
                    @foreach ($messages as $msg)
                        <div class="{{ $msg['is_staff'] ? 'text-left' : 'text-right' }}">
                            <span class="block text-xs text-gray-500">{{ $msg['sender_name'] }}</span>
                            <span
                                class="inline-block px-3 py-1 rounded-lg {{ $msg['is_staff'] ? 'bg-gray-200' : 'bg-blue-600 text-white' }}"
                            >
                                {{ $msg['body'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
                <form wire:submit="sendMessage" class="flex gap-2">
                    <input
                        type="text"
                        wire:model="newMessage"
                        placeholder="Type a message..."
                        class="flex-1 rounded border px-3 py-1"
                    />
                    <button type="submit" class="rounded bg-blue-600 px-4 py-1 text-white">Send</button>
                </form>
            </div>
        </div>
    </dialog>
</div>

<style>
    #support-chat-dialog {
        opacity: 0;
        transform: scale(0.85);
        transform-origin: bottom right;
        transition:
            opacity 180ms ease,
            transform 180ms cubic-bezier(0.16, 1, 0.3, 1),
            overlay 180ms allow-discrete,
            display 180ms allow-discrete;
    }

    #support-chat-dialog:popover-open {
        opacity: 1;
        transform: scale(1);
    }

    @starting-style {
        #support-chat-dialog:popover-open {
            opacity: 0;
            transform: scale(0.85);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        #support-chat-dialog {
            transition: none;
        }
    }
</style>
